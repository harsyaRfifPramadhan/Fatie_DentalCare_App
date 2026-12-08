<?php

namespace App\Http\Controllers;

use App\Models\MedicalRecord;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Rekam medis & riwayat pasien — dipakai Admin dan Dokter */
class MedicalRecordController extends Controller
{
    public function index(Request $request): View
    {
        $from = $request->query('from', now()->startOfMonth()->toDateString());
        $to = $request->query('to', now()->toDateString());
        $q = trim((string) $request->query('q', ''));

        $records = MedicalRecord::with('registration.patient', 'doctor')
            ->whereHas('registration', function ($r) use ($from, $to, $q) {
                $r->whereBetween('visit_date', [$from, $to])
                    ->when($q !== '', fn ($w) => $w->whereHas('patient', fn ($p) => $p->where('name', 'like', "%{$q}%")->orWhere('phone', 'like', "%{$q}%")));
            })
            ->join('registrations', 'registrations.id', '=', 'medical_records.registration_id')
            ->orderByDesc('registrations.visit_date')->orderByDesc('registrations.visit_time')
            ->select('medical_records.*')
            ->paginate(15)->withQueryString();

        return view('records.index', compact('records', 'from', 'to', 'q'));
    }

    public function patients(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));

        $patients = Patient::withCount('registrations')
            ->withMax('registrations', 'visit_date')
            ->when($q !== '', fn ($w) => $w->where(fn ($x) => $x->where('name', 'like', "%{$q}%")->orWhere('phone', 'like', "%{$q}%")))
            ->orderBy('name')
            ->paginate(15)->withQueryString();

        return view('records.patients', compact('patients', 'q'));
    }

    public function history(Patient $patient): View
    {
        return view('records.history', $this->historyData($patient));
    }

    /** cetakRiwayat() */
    public function printHistory(Patient $patient): View
    {
        return view('records.history-print', $this->historyData($patient));
    }

    private function historyData(Patient $patient): array
    {
        $visits = $patient->registrations()
            ->with('medicalRecord.doctor', 'admin')
            ->orderByDesc('visit_date')->orderByDesc('visit_time')
            ->get();

        return [
            'patient' => $patient,
            'visits' => $visits,
            'firstVisit' => $visits->min('visit_date') ?? $patient->created_at,
            'doneCount' => $visits->where('status', 'selesai')->count(),
        ];
    }
}
