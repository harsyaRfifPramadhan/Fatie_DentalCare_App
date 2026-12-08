<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PatientController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));

        $patients = Patient::withCount('registrations')
            ->when($q !== '', fn ($query) => $query
                ->where('name', 'like', "%{$q}%")
                ->orWhere('phone', 'like', "%{$q}%"))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.patients.index', compact('patients', 'q'));
    }

    public function edit(Patient $patient): View
    {
        return view('admin.patients.edit', compact('patient'));
    }

    public function update(Request $request, Patient $patient): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:20', 'regex:/^[0-9+\-\s]{6,20}$/'],
        ], [
            'phone.regex' => 'Nomor telepon hanya boleh berisi angka, +, - dan spasi.',
        ]);

        $patient->update($data);

        return redirect()->route('admin.patients.index')->with('success', 'Data pasien diperbarui.');
    }

    public function destroy(Patient $patient): RedirectResponse
    {
        $patient->delete(); // pendaftaran terkait ikut terhapus (cascade)

        return redirect()->route('admin.patients.index')->with('success', 'Data pasien dihapus.');
    }
}
