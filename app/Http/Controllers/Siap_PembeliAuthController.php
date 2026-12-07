<?php

namespace App\Http\Controllers;

use App\Models\Siap_Pembeli;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * Autentikasi & Registrasi mandiri untuk Pembeli / Pelaku Usaha (Hotel, Restoran, Villa, dll.).
 */
class Siap_PembeliAuthController extends Controller
{
    public function showLoginForm()
    {
        if (session()->has('pembeli_id')) {
            return redirect()->route('pembeli.dashboard');
        }

        return view('siap_pembeli.auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'login' => 'required|string',
            'password' => 'required|string',
        ], [
            'login.required' => 'Email atau nomor WhatsApp wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $input = trim($request->login);

        $pembeli = Siap_Pembeli::where('email', $input)
            ->orWhere('no_hp', $input)
            ->first();

        if (!$pembeli) {
            return back()->withErrors([
                'login' => 'Email/No. WhatsApp atau password salah.',
            ])->onlyInput('login');
        }

        if (empty($pembeli->password)) {
            return back()->withErrors([
                'login' => 'Akun ini terdaftar menggunakan Google. Silakan klik tombol "Masuk dengan Google".',
            ])->onlyInput('login');
        }

        if (!Hash::check($request->password, $pembeli->password)) {
            return back()->withErrors([
                'login' => 'Email/No. WhatsApp atau password salah.',
            ])->onlyInput('login');
        }

        if ($pembeli->status !== 'aktif') {
            return back()->withErrors([
                'login' => 'Akun pembeli Anda sedang dinonaktifkan. Hubungi admin Diskoperindag.',
            ])->onlyInput('login');
        }

        $request->session()->regenerate();
        $request->session()->put('pembeli_id', $pembeli->id);

        return redirect()->intended(route('pembeli.dashboard'))
            ->with('success', 'Selamat datang kembali, ' . $pembeli->nama_usaha . '!');
    }

    public function showRegisterForm()
    {
        if (session()->has('pembeli_id')) {
            return redirect()->route('pembeli.dashboard');
        }

        return view('siap_pembeli.auth.daftar');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'nama_usaha' => 'required|string|max:255',
            'jenis_usaha' => 'required|in:Restoran,Hotel,Villa / Resort,Kafe,Catering,Toko / Retail,Lainnya',
            'nama_pic' => 'required|string|max:255',
            'no_hp' => 'required|string|max:25',
            'email' => 'required|email|max:255|unique:pembelis,email',
            'kecamatan' => 'required|string|max:100',
            'alamat' => 'required|string|max:1000',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'nama_usaha.required' => 'Nama restoran/hotel/usaha wajib diisi.',
            'nama_pic.required' => 'Nama penanggung jawab wajib diisi.',
            'no_hp.required' => 'Nomor WhatsApp aktif wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email ini sudah terdaftar. Silakan login.',
            'alamat.required' => 'Alamat lengkap pengantaran wajib diisi.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $pembeli = Siap_Pembeli::create([
            'nama_usaha' => $validated['nama_usaha'],
            'jenis_usaha' => $validated['jenis_usaha'],
            'nama_pic' => $validated['nama_pic'],
            'no_hp' => $validated['no_hp'],
            'email' => $validated['email'],
            'kecamatan' => $validated['kecamatan'],
            'alamat' => $validated['alamat'],
            'password' => Hash::make($validated['password']),
            'status' => 'aktif',
        ]);

        $request->session()->regenerate();
        $request->session()->put('pembeli_id', $pembeli->id);

        return redirect()->route('marketplace.index')
            ->with('success', 'Pendaftaran berhasil! Anda sudah masuk sebagai ' . $pembeli->nama_usaha . ' dan siap memesan bahan baku.');
    }

    public function logout(Request $request)
    {
        $request->session()->forget('pembeli_id');
        $request->session()->regenerate();

        return redirect()->route('marketplace.index')
            ->with('success', 'Anda telah keluar dari akun pembeli.');
    }

    /**
     * Arahkan pembeli ke halaman login Google OAuth2.
     */
    public function redirectToGoogle(Request $request)
    {
        $clientId = config('services.google.client_id');
        if (empty($clientId)) {
            return redirect()->route('pembeli.login')
                ->withErrors(['login' => 'Login Google belum dikonfigurasi. Tambahkan GOOGLE_CLIENT_ID dan GOOGLE_CLIENT_SECRET di file .env.']);
        }

        if ($request->filled('redirect')) {
            session()->put('pembeli_intended_url', $request->query('redirect'));
        } elseif (url()->previous() && !str_contains(url()->previous(), '/pembeli/')) {
            session()->put('pembeli_intended_url', url()->previous());
        }

        $state = Str::random(40);
        session()->put('google_oauth_state', $state);

        $redirectUri = config('services.google.redirect') ?: route('pembeli.google.callback');

        $query = http_build_query([
            'client_id' => $clientId,
            'redirect_uri' => $redirectUri,
            'response_type' => 'code',
            'scope' => 'openid email profile',
            'state' => $state,
            'prompt' => 'select_account',
        ]);

        return redirect('https://accounts.google.com/o/oauth2/v2/auth?' . $query);
    }

    /**
     * Callback dari Google OAuth2: buat/temukan akun Pembeli lalu langsung login.
     */
    public function handleGoogleCallback(Request $request)
    {
        $expectedState = session()->pull('google_oauth_state');
        if (!$expectedState || $request->query('state') !== $expectedState) {
            return redirect()->route('pembeli.login')
                ->withErrors(['login' => 'Sesi login Google tidak valid atau kedaluwarsa. Silakan coba lagi.']);
        }

        if ($request->filled('error') || !$request->filled('code')) {
            return redirect()->route('pembeli.login')
                ->withErrors(['login' => 'Login dengan Google dibatalkan.']);
        }

        $redirectUri = config('services.google.redirect') ?: route('pembeli.google.callback');

        $tokenData = $this->httpRequestJson('https://oauth2.googleapis.com/token', 'POST', [
            'code' => $request->query('code'),
            'client_id' => config('services.google.client_id'),
            'client_secret' => config('services.google.client_secret'),
            'redirect_uri' => $redirectUri,
            'grant_type' => 'authorization_code',
        ]);

        if (empty($tokenData['access_token'])) {
            return redirect()->route('pembeli.login')
                ->withErrors(['login' => 'Gagal memverifikasi akun Google. Silakan coba lagi.']);
        }

        $googleUser = $this->httpRequestJson(
            'https://www.googleapis.com/oauth2/v3/userinfo',
            'GET',
            [],
            ['Authorization: Bearer ' . $tokenData['access_token']]
        );

        if (empty($googleUser['email'])) {
            return redirect()->route('pembeli.login')
                ->withErrors(['login' => 'Gagal mengambil data email dari akun Google Anda.']);
        }
        $email = $googleUser['email'];
        $googleId = $googleUser['sub'] ?? null;
        $name = $googleUser['name'] ?? explode('@', $email)[0];

        $pembeli = Siap_Pembeli::where('google_id', $googleId)
            ->orWhere('email', $email)
            ->first();

        if (!$pembeli) {
            $pembeli = Siap_Pembeli::create([
                'google_id' => $googleId,
                'email' => $email,
                'nama_pic' => $name,
                'jenis_usaha' => 'Restoran',
                'kecamatan' => 'Pemenang',
                'status' => 'aktif',
            ]);
        } else {
            if (empty($pembeli->google_id) && $googleId) {
                $pembeli->update(['google_id' => $googleId]);
            }
        }

        if ($pembeli->status !== 'aktif') {
            return redirect()->route('pembeli.login')
                ->withErrors(['login' => 'Akun pembeli Anda sedang dinonaktifkan. Hubungi admin Diskoperindag.']);
        }

        $request->session()->regenerate();
        $request->session()->put('pembeli_id', $pembeli->id);

        $intended = session()->pull('pembeli_intended_url');
        $target = $intended ?: route('pembeli.dashboard');

        $msg = $pembeli->isProfileComplete()
            ? 'Selamat datang kembali, ' . $pembeli->nama_usaha . '!'
            : 'Berhasil masuk dengan Google! Silakan lengkapi data usaha & pengiriman saat memesan.';

        return redirect($target)->with('success', $msg);
    }

    /**
     * Helper HTTP JSON menggunakan cURL bawaan PHP (tanpa butuh Guzzle).
     */
    private function httpRequestJson(string $url, string $method = 'GET', array $postData = [], array $headers = []): array
    {
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 15);

        if ($method === 'POST') {
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($postData));
            $headers[] = 'Content-Type: application/x-www-form-urlencoded';
        }

        if (!empty($headers)) {
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        }

        $body = curl_exec($ch);
        curl_close($ch);

        if (!is_string($body) || $body === '') {
            return [];
        }

        $decoded = json_decode($body, true);
        return is_array($decoded) ? $decoded : [];
    }
}
