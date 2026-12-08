<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class AuthController extends Controller
{
    // Menampilkan halaman Login
    public function showLogin()
    {
        return view('auth.login');
    }

    // Proses Login & Pengalihan Multi-Role (Maksimal 3x percobaan per 1 menit)
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $throttleKey = Str::transliterate(Str::lower($request->input('email')) . '|' . $request->ip());
        $maxAttempts = 3;
        $decaySeconds = 60;

        if (RateLimiter::tooManyAttempts($throttleKey, $maxAttempts)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            return back()
                ->withErrors(['email' => "Terlalu banyak percobaan login. Silakan coba lagi dalam {$seconds} detik."])
                ->with('login_lockout_seconds', $seconds)
                ->onlyInput('email');
        }

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            RateLimiter::clear($throttleKey);
            $request->session()->regenerate();

            // Cek role pengguna untuk diarahkan ke dashboard masing-masing
            if (Auth::user()->role === 'admin') {
                return redirect()->intended('/admin/dashboard');
            }

            return redirect()->intended(route('mahasiswa.dashboard'));
        }

        RateLimiter::hit($throttleKey, $decaySeconds);

        if (RateLimiter::tooManyAttempts($throttleKey, $maxAttempts)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            return back()
                ->withErrors(['email' => "Terlalu banyak percobaan login. Silakan coba lagi dalam {$seconds} detik."])
                ->with('login_lockout_seconds', $seconds)
                ->onlyInput('email');
        }

        $remaining = RateLimiter::remaining($throttleKey, $maxAttempts);

        return back()->withErrors([
            'email' => "Email atau password yang Anda masukkan salah. Sisa percobaan: {$remaining} kali.",
        ])->onlyInput('email');
    }

    // Redirect ke halaman login Google
    public function redirectToGoogle()
    {
        return Socialite::driver('google')
            ->with(['prompt' => 'select_account'])
            ->redirect();
    }

    // Callback setelah memilih akun Google
    public function handleGoogleCallback(Request $request)
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Exception $e) {
            return redirect()->route('login')->withErrors([
                'email' => 'Gagal masuk dengan Google. Silakan coba lagi.',
            ]);
        }

        $email = Str::lower((string) $googleUser->getEmail());
        $domain = Str::after($email, '@');

        // Wajib menggunakan email resmi kampus berdomain pcr.ac.id atau subdomainnya
        if ($domain !== 'pcr.ac.id' && !Str::endsWith($domain, '.pcr.ac.id')) {
            return redirect()->route('login')->withErrors([
                'email' => 'Akun wajib menggunakan email resmi kampus berdomain pcr.ac.id.',
            ]);
        }

        $user = User::where('google_id', $googleUser->getId())
            ->orWhere('email', $email)
            ->first();

        if (!$user) {
            $user = User::create([
                'google_id' => $googleUser->getId(),
                'name' => $googleUser->getName() ?: Str::before($email, '@'),
                'email' => $email,
                'password' => Hash::make(Str::random(24)),
                'no_whatsapp' => null,
                'role' => 'mahasiswa',
            ]);
        } elseif (empty($user->google_id)) {
            $user->update(['google_id' => $googleUser->getId()]);
        }

        Auth::login($user, true);
        $request->session()->regenerate();

        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        // Jika data belum lengkap (nomor WhatsApp kosong), arahkan ke halaman profil
        if (!$user->isProfileComplete()) {
            return redirect()
                ->route('mahasiswa.profile.index')
                ->with('warning', 'Akun Google berhasil terhubung! Silakan lengkapi Nomor WhatsApp Anda terlebih dahulu sebelum melihat katalog.');
        }

        return redirect()->route('mahasiswa.dashboard');
    }

    // Menampilkan halaman Registrasi
    public function showRegister()
    {
        return view('auth.register');
    }

    // Proses Registrasi Mahasiswa Baru
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'unique:users,email',
                'ends_with:pcr.ac.id', // Wajib menggunakan domain resmi pcr.ac.id
            ],
            'no_whatsapp' => 'required|numeric|digits_between:10,15',
            'password' => 'required|min:8|confirmed',
        ], [
            'email.ends_with' => 'Pendaftaran wajib menggunakan email resmi kampus dengan domain pcr.ac.id.',
            'email.unique' => 'Email ini sudah terdaftar. Silakan langsung login.',
            'no_whatsapp.numeric' => 'Nomor WhatsApp harus berupa angka (contoh: 6281234567890).',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'no_whatsapp' => $request->no_whatsapp,
            'password' => Hash::make($request->password),
            'role' => 'mahasiswa',
        ]);

        return redirect()->route('login')->with('success', 'Akun berhasil dibuat! Silakan masuk menggunakan akun Anda.');
    }

    // Proses Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}