<?php

namespace App\Http\Controllers;

use App\Models\Siap_Umkm;
use App\Models\Siap_AkunUmkm;
use App\Http\Requests\StoreUmkmRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class Siap_RegistrasiController extends Controller
{
    public function create()
    {
        return view('siap_marketplace.daftar');
    }

    public function store(StoreUmkmRequest $request)
    {
        // Validasi akun login khusus untuk pendaftaran publik menggunakan email & username
        $request->validate([
            'email' => 'required|email|max:255|unique:akun_umkm,email',
            'username' => 'required|string|min:3|max:255|unique:akun_umkm,username',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah terdaftar. Silakan gunakan email lain atau login.',
            'username.required' => 'Username wajib diisi.',
            'username.min' => 'Username minimal 3 karakter.',
            'username.unique' => 'Username sudah digunakan oleh akun lain.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $data = $request->validated();

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('umkm', 'public');
        }

        // Pendaftaran publik selalu berstatus belum diverifikasi dan role UMKM
        $data['status_verifikasi'] = 'belum diverifikasi';
        $data['role'] = 'umkm';

        // Simpan data UMKM, lalu buat akun login di tabel terpisah (akun_umkm)
        $umkm = Siap_Umkm::create($data);

        Siap_AkunUmkm::create([
            'umkm_id' => $umkm->id,
            'email' => $request->email,
            'username' => $request->username,
            'password' => Hash::make($request->password),
        ]);

        // Masuk langsung ke dashboard (mode menunggu verifikasi)
        $request->session()->regenerate();
        $request->session()->put('umkm_id', $umkm->id);
        $request->session()->put('umkm_role', 'umkm');

        return redirect()->route('umkm.dashboard')
            ->with('success', 'Pendaftaran UMKM berhasil! Akun Anda telah aktif dalam masa peninjauan verifikasi admin DISKOPERINDAG.');
    }
}
