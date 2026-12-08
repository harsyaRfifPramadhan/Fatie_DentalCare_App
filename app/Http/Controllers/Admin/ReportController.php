<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

/** Use case admin: Mencetak Laporan Medis */
class ReportController extends Controller
{
    private function data(Request $request): array
    {
        $from = $request->query('from', now()->startOfMonth()->toDateString());
        $to = $request->query('to', now()->toDateString());
        $status = $request->query('status');

        $rows = Registration::with('patient', 'medicalRecord.doctor')
            ->whereBetween('visit_date', [$from, $to])
            ->whereNotNull('verified_at')
            ->when(in_array($status, ['menunggu', 'selesai'], true), fn ($q) => $q->where('status', $status))
            ->orderBy('visit_date')->orderBy('visit_time')
            ->get();

        $done = $rows->filter(fn ($r) => $r->medicalRecord);
        $match = $done->filter(fn ($r) => $r->predicted_diagnosis === $r->medicalRecord->final_action)->count();

        $perDiagnosis = collect(config('clinic.diagnoses'))->mapWithKeys(fn ($d) => [$d => [
            'predicted' => $rows->where('predicted_diagnosis', $d)->count(),
            'final' => $done->filter(fn ($r) => $r->medicalRecord->final_action === $d)->count(),
        ]]);

        return [
            'from' => $from, 'to' => $to, 'status' => $status, 'rows' => $rows,
            'total' => $rows->count(),
            'doneCount' => $done->count(),
            'waitingCount' => $rows->count() - $done->count(),
            'patientCount' => $rows->pluck('patient_id')->unique()->count(),
            'match' => $match,
            'accuracy' => $done->count() ? $match / $done->count() * 100 : null,
            'perDiagnosis' => $perDiagnosis,
        ];
    }

    public function index(Request $request): View
    {
        return view('admin.reports.index', $this->data($request));
    }

    public function print(Request $request): View
    {
        return view('admin.reports.print', $this->data($request) + ['printedBy' => $request->user()->name]);
    }

    public function export(Request $request): StreamedResponse
    {
        $d = $this->data($request);
        $name = "laporan-medis_{$d['from']}_sd_{$d['to']}.csv";

        return response()->streamDownload(function () use ($d) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // BOM agar Excel membaca UTF-8
            fputcsv($out, ['No', 'Tanggal', 'Jam', 'Nama Pasien', 'Telepon', 'Keluhan', 'Diagnosa Awal (NB)', 'Keyakinan (%)', 'Tindakan Final', 'Catatan Dokter', 'Dokter', 'Status'], ';');
            foreach ($d['rows'] as $i => $r) {
                fputcsv($out, [
                    $i + 1, $r->visit_date->format('d/m/Y'), $r->time_label, $r->patient->name, $r->patient->phone, $r->complaint,
                    $r->predicted_diagnosis, $r->confidence, $r->medicalRecord?->final_action, $r->medicalRecord?->doctor_notes,
                    $r->medicalRecord?->doctor?->name, $r->isDone() ? 'Selesai' : 'Menunggu',
                ], ';');
            }
            fclose($out);
        }, $name, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
