<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TrainingData;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TrainingDataController extends Controller
{
    public function index(Request $request): View
    {
        $filter = $request->query('diagnosis');

        $items = TrainingData::query()
            ->when($filter, fn ($q) => $q->where('diagnosis', $filter))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $perClass = TrainingData::selectRaw('diagnosis, COUNT(*) as total')
            ->groupBy('diagnosis')
            ->pluck('total', 'diagnosis');

        return view('admin.training.index', [
            'items' => $items,
            'filter' => $filter,
            'perClass' => $perClass,
            'diagnoses' => config('clinic.diagnoses'),
            'total' => TrainingData::count(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'complaint' => ['required', 'string', 'min:5', 'max:1000'],
            'diagnosis' => ['required', Rule::in(config('clinic.diagnoses'))],
        ], [
            'complaint.required' => 'Contoh kalimat keluhan wajib diisi.',
            'diagnosis.required' => 'Pilih kategori diagnosa.',
        ]);

        TrainingData::create($data);

        return back()->with('success', 'Data Latih Berhasil Ditambahkan');
    }

    public function destroy(TrainingData $training): RedirectResponse
    {
        $training->delete();

        return back()->with('success', 'Data latih dihapus.');
    }
}
