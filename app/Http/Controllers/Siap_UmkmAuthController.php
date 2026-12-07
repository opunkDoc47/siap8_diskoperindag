<?php

namespace App\Http\Controllers;

use App\Models\Siap_AkunUmkm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class Siap_UmkmAuthController extends Controller
{
    public function showLoginForm()
    {
        return view('siap_umkm_auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|string',
            'password' => 'required|string',
        ], [
            'email.required' => 'Email atau username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $loginInput = $request->email;

        $akun = Siap_AkunUmkm::with('umkm')
            ->where(function ($query) use ($loginInput) {
                $query->where('email', $loginInput)
                      ->orWhere('username', $loginInput);
            })
            ->first();

        if (!$akun || !Hash::check($request->password, $akun->password)) {
            return back()->withErrors([
                'email' => 'Email/username atau password salah.',
            ])->onlyInput('email');
        }

        if ($akun->umkm && $akun->umkm->isOffTaker()) {
            return back()->withErrors([
                'email' => 'Akun ini terdaftar sebagai Off-taker. Silakan login melalui halaman Login Off-taker.',
            ])->onlyInput('email');
        }

        $request->session()->regenerate();
        $request->session()->put('umkm_id', $akun->umkm_id);
        $request->session()->put('umkm_role', 'umkm');

        if ($akun->umkm && $akun->umkm->status_verifikasi !== 'terverifikasi') {
            return redirect()->route('umkm.dashboard')
                ->with('info', 'Selamat datang! Akun Anda sedang dalam status menunggu verifikasi oleh Admin DISKOPERINDAG.');
        }

        return redirect()->route('umkm.dashboard');
    }

    public function showOffTakerLoginForm()
    {
        return view('siap_offtaker.auth.login');
    }

    public function loginOffTaker(Request $request)
    {
        $request->validate([
            'email' => 'required|string',
            'password' => 'required|string',
        ], [
            'email.required' => 'Email atau username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $loginInput = $request->email;

        $akun = Siap_AkunUmkm::with('umkm')
            ->where(function ($query) use ($loginInput) {
                $query->where('email', $loginInput)
                      ->orWhere('username', $loginInput);
            })
            ->first();

        if (!$akun || !Hash::check($request->password, $akun->password)) {
            return back()->withErrors([
                'email' => 'Email/username atau password salah.',
            ])->onlyInput('email');
        }

        if (!$akun->umkm || !$akun->umkm->isOffTaker()) {
            return back()->withErrors([
                'email' => 'Akun ini bukan akun Off-taker. Silakan login melalui halaman Login UMKM.',
            ])->onlyInput('email');
        }

        $request->session()->regenerate();
        $request->session()->put('umkm_id', $akun->umkm_id);
        $request->session()->put('umkm_role', 'off-taker');

        if ($akun->umkm->status_verifikasi !== 'terverifikasi') {
            return redirect()->route('offtaker.dashboard')
                ->with('info', 'Selamat datang! Akun Off-taker Anda sedang dalam status menunggu verifikasi oleh Admin DISKOPERINDAG.');
        }

        return redirect()->route('offtaker.dashboard');
    }

    public function logout(Request $request)
    {
        $request->session()->forget(['umkm_id', 'umkm_role']);
        $request->session()->regenerate();

        return redirect()->route('marketplace.index');
    }
}
