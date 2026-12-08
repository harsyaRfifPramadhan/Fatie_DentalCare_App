<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use App\Models\Registration;
use App\Models\TrainingData;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $today = now()->toDateString();

        $queue = Registration::with('patient')
            ->whereDate('visit_date', $today)
            ->orderBy('visit_time')
            ->get();

        return view('admin.dashboard', [
            'totalPatients' => Patient::count(),
            'queue' => $queue,
            'queueDone' => $queue->where('status', 'selesai')->count(),
            'trainingCount' => TrainingData::count(),
            'pendingOnline' => Registration::where('source', 'online')->whereNull('verified_at')
                ->where('status', 'menunggu')->whereDate('visit_date', '>=', $today)->count(),
        ]);
    }
}
