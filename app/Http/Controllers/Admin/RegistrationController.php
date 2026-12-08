<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use App\Models\Registration;
use App\Models\TrainingData;
use App\Services\NaiveBayesClassifier;
use App\Services\OnlineRegistrationGuard;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class RegistrationController extends Controller
{
    public function index(Request $request): View
    {
        $date = $request->query('date', now()->toDateString());
        $pending = $request->boolean('pending');

        // Pendaftaran online yang belum dikonfirmasi admin (semua tanggal mendatang)
        $pendingQuery = fn () => Registration::where('source', 'online')->whereNull('verified_at')
            ->where('status', 'menunggu')->whereDate('visit_date', '>=', now()->toDateString());

        $registrations = ($pending ? $pendingQuery()->orderBy('visit_date') : Registration::whereDate('visit_date', $date))
            ->with('patient', 'medicalRecord')
            ->orderBy('visit_time')
            ->get();

        return view('admin.registrations.index', [
            'registrations' => $registrations,
            'date' => $date,
            'pending' => $pending,
            'pendingCount' => $pendingQuery()->count(),
        ]);
    }

    public function create(): View
    {
        return view('admin.registrations.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:20', 'regex:/^[0-9+\-\s]{6,20}$/'],
            'visit_date' => ['required', 'date', 'after_or_equal:today'],
            'visit_time' => ['required', 'date_format:H:i'],
            'complaint' => ['required', 'string', 'min:5', 'max:1000'],
        ], [
            'phone.regex' => 'Nomor telepon hanya boleh berisi angka, +, - dan spasi.',
            'visit_date.after_or_equal' => 'Tanggal kedatangan tidak boleh sebelum hari ini.',
            'complaint.min' => 'Keluhan terlalu singkat, mohon ditulis lebih jelas.',
        ]);

        // 1) Preprocessing + 2) hitung probabilitas Naive Bayes + 3) ambil nilai tertinggi
        $classifier = (new NaiveBayesClassifier())->train(TrainingData::all());
        $result = $classifier->classify($data['complaint']);

        // 4) simpan ke database
        $adminId = $request->user()->id;

        DB::transaction(function () use ($data, $result, $adminId) {
            $patient = Patient::firstOrCreate(
                ['name' => $data['name'], 'phone' => $data['phone']]
            );

            Registration::create([
                'patient_id' => $patient->id,
                'admin_id' => $adminId,
                'source' => 'admin',
                'phone_normalized' => OnlineRegistrationGuard::normalizePhone($data['phone']),
                'verified_at' => now(),
                'verified_by' => $adminId,
                'visit_date' => $data['visit_date'],
                'visit_time' => $data['visit_time'],
                'complaint' => $data['complaint'],
                'complaint_clean' => $result['clean'],
                'predicted_diagnosis' => $result['diagnosis'],
                'confidence' => $result['confidence'],
                'status' => 'menunggu',
            ]);
        });

        return redirect()
            ->route('admin.registrations.index', ['date' => $data['visit_date']])
            ->with('success', 'Pendaftaran dan Klasifikasi Berhasil');
    }

    /** Konfirmasi pendaftaran online (setelah admin menghubungi pasien via WhatsApp/telepon) */
    public function confirm(Request $request, Registration $registration): RedirectResponse
    {
        $registration->update(['verified_at' => now(), 'verified_by' => $request->user()->id]);

        return back()->with('success', "Pendaftaran {$registration->booking_code} ({$registration->patient->name}) dikonfirmasi dan masuk antrean dokter.");
    }

    /** Batalkan pendaftaran yang belum diperiksa */
    public function destroy(Registration $registration): RedirectResponse
    {
        if ($registration->isDone()) {
            return back()->with('error', 'Pendaftaran yang sudah diperiksa tidak dapat dihapus.');
        }
        $registration->delete();

        return back()->with('success', 'Pendaftaran dibatalkan.');
    }
}
