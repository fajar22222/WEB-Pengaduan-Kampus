<?php

namespace App\Http\Controllers;

use App\Enums\Peran;
use App\Models\Pengguna;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(Request $request): RedirectResponse
    {
        $kredensial = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($kredensial, $request->boolean('remember'))) {
            throw ValidationException::withMessages([
                'email' => 'Email atau kata sandi tidak sesuai.',
            ]);
        }

        $pengguna = $request->user();
        if ($pengguna && $pengguna->adalahPelapor()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            throw ValidationException::withMessages([
                'email' => 'Login hanya untuk admin dan petugas. Pelapor silakan gunakan menu Lapor Kerusakan.',
            ]);
        }

        $request->session()->regenerate();

        return redirect()->route('dashboard');
    }

    public function createRegister(): View
    {
        return view('auth.register', [
            'peran' => Peran::pelapor(),
        ]);
    }

    public function storeRegister(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', 'unique:pengguna,email'],
            'nomor_induk' => ['nullable', 'string', 'max:30', 'unique:pengguna,nomor_induk'],
            'peran' => ['required', Rule::in(array_map(fn (Peran $p) => $p->value, Peran::pelapor()))],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        if (blank($data['nomor_induk'] ?? null)) {
            $data['nomor_induk'] = null;
        }

        $pengguna = Pengguna::create($data);

        Auth::login($pengguna);
        $request->session()->regenerate();

        return redirect()->route('dashboard');
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
