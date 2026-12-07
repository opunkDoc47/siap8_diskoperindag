<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class Siap_AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('siap_auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $login_type = filter_var($request->input('username'), FILTER_VALIDATE_EMAIL)
            ? 'email'
            : 'username';

        $credentials = [
            $login_type => $request->input('username'),
            'password' => $request->input('password')
        ];

        if (Auth::attempt($credentials, $request->boolean('remember-me'))) {
            $request->session()->regenerate();

            return redirect()->intended(route('dashboard', absolute: false)); // Default redirect
        }

        return back()->withErrors([
            'username' => 'Kredensial yang diberikan tidak cocok dengan data kami.',
        ])->onlyInput('username');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    public function index()
    {
        return view('siap_profil.index');
    }

    public function updatePhoto(Request $request)
    {
        $request->validate([
            'profile_photo' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ], [
            'profile_photo.required' => 'Foto profil wajib dipilih.',
            'profile_photo.image' => 'File harus berupa gambar.',
            'profile_photo.mimes' => 'Format foto harus jpeg, png, jpg, gif, atau webp.',
            'profile_photo.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        $user = auth()->user();

        if ($user->profile_photo) {
            Storage::disk('public')->delete($user->profile_photo);
        }

        $user->profile_photo = $request->file('profile_photo')->store('profil', 'public');
        $user->save();

        return back()->with('profile_success', 'Foto profil berhasil diubah.');
    }

    public function updateName(Request $request)
    {
        $request->validate([
            'name' => 'required|string|min:2|max:255',
        ], [
            'name.required' => 'Nama wajib diisi.',
            'name.min' => 'Nama minimal 2 karakter.',
            'name.max' => 'Nama maksimal 255 karakter.',
        ]);

        $user = auth()->user();
        $user->name = $request->name;
        $user->save();

        return back()->with('profile_success', 'Nama berhasil diubah.');
    }

    public function updateUsername(Request $request)
    {
        $request->validate([
            'username' => 'required|string|min:3|max:255|unique:users,username,' . auth()->id(),
        ], [
            'username.required' => 'Username wajib diisi.',
            'username.min' => 'Username minimal 3 karakter.',
            'username.max' => 'Username maksimal 255 karakter.',
            'username.unique' => 'Username sudah digunakan.',
        ]);

        $user = auth()->user();
        $user->username = $request->username;
        $user->save();

        return back()->with('profile_success', 'Username berhasil diubah.');
    }

    public function updateWhatsapp(Request $request)
    {
        $request->validate([
            'no_hp' => 'required|string|max:25',
        ], [
            'no_hp.required' => 'Nomor WhatsApp wajib diisi.',
            'no_hp.max' => 'Nomor WhatsApp maksimal 25 karakter.',
        ]);

        $user = auth()->user();
        $user->no_hp = $request->no_hp;
        $user->save();

        return back()->with('profile_success', 'Nomor WhatsApp berhasil diubah.');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'current_password.required' => 'Password saat ini wajib diisi.',
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $user = auth()->user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Password saat ini salah.'])->withInput();
        }

        $user->password = Hash::make($request->password);
        $user->save();

        return back()->with('profile_success', 'Password berhasil diubah.');
    }
}
