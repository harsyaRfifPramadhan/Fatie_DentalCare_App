<?php

namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use App\Models\MedicalRecord;
use App\Models\Registration;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Activity diagram "Pemeriksaan Medis & Input Rekam Medis (Dokter)":
 * klik "Periksa" → baca keluhan & rekomendasi NB → input tindakan final → "Selesai Periksa"
 * → status antrean menjadi "Selesai" → daftar antrean diperbarui.
 */
class ExaminationController extends Controller
{
    public function show(Registration $registration): View
    {
        $registration->load('patient', 'medicalRecord');
        $patient = $registration->patient;

        $history = $patient->registrations()
            ->with('medicalRecord.doctor')
            ->whereKeyNot($registration->id)
            ->where('status', 'selesai')
            ->orderByDesc('visit_date')->orderByDesc('visit_time')
            ->get();

        return view('dokter.examine', [
            'reg' => $registration,
            'patient' => $patient,
            'history' => $history,
            'visitCount' => $patient->registrations()->count(),
            'firstVisit' => $patient->registrations()->min('visit_date') ?? $patient->created_at,
            'diagnoses' => config('clinic.diagnoses'),
        ]);
    }

    public function store(Request $request, Registration $registration): RedirectResponse
    {
        $data = $request->validate([
            'final_action' => ['required', Rule::in(config('clinic.diagnoses'))],
            'doctor_notes' => ['nullable', 'string', 'max:2000'],
        ], [
            'final_action.required' => 'Pilih tindakan final yang dilakukan.',
        ]);

        DB::transaction(function () use ($registration, $data, $request) {
            // simpanRekamMedis()
            MedicalRecord::updateOrCreate(
                ['registration_id' => $registration->id],
                $data + ['doctor_id' => $request->user()->id]
            );
            // updateStatus()
            $registration->update(['status' => 'selesai']);
        });

        return redirect()
            ->route('dokter.index', ['date' => $registration->visit_date->toDateString()])
            ->with('success', "Pemeriksaan {$registration->patient->name} selesai. Rekam medis tersimpan.");
    }
}
