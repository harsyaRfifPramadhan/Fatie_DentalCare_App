<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect($this->home(Auth::user()->role));
        }

        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
            'role' => ['required', 'in:admin,dokter'],
        ], [
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $ok = Auth::attempt([
            'username' => $data['username'],
            'password' => $data['password'],
            'role' => $data['role'], // peran yang dipilih harus cocok dengan akun
        ]);

        if (! $ok) {
            return back()
                ->withInput($request->only('username', 'role'))
                ->withErrors(['username' => 'Username, password, atau peran tidak sesuai.']);
        }

        $request->session()->regenerate();

        return redirect()->intended($this->home($data['role']));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('landing');
    }

    private function home(string $role): string
    {
        return $role === 'dokter' ? route('dokter.index') : route('admin.dashboard');
    }
}
