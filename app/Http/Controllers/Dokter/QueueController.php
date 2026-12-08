<?php

namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Use case dokter: Melihat daftar antrean pasien + hasil prediksi diagnosa (Naive Bayes) */
class QueueController extends Controller
{
    public function index(Request $request): View
    {
        $date = $request->query('date', now()->toDateString());

        $queue = Registration::with('patient', 'medicalRecord')
            ->whereDate('visit_date', $date)
            ->whereNotNull('verified_at') // pendaftaran online wajib dikonfirmasi admin dulu
            ->orderBy('visit_time')
            ->get();

        $waiting = $queue->where('status', 'menunggu');

        return view('dokter.queue', [
            'date' => $date,
            'queue' => $queue,
            'waitingCount' => $waiting->count(),
            'doneCount' => $queue->where('status', 'selesai')->count(),
            'next' => $waiting->first(),
        ]);
    }
}
