<?php

namespace App\Http\Controllers;

use App\Models\ParticipantProfile;
use App\Models\User;
use App\Notifications\PortalNotice;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login', ['pageTitle' => 'Masuk Akun']);
    }

    public function login(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:190'],
            'password' => ['required', 'string', 'max:72'],
        ], [
            'email.required' => 'Masukkan alamat email yang valid.',
            'email.email' => 'Masukkan alamat email yang valid.',
            'password.required' => 'Masukkan kata sandi Anda.',
        ]);

        $email = strtolower(trim($validated['email']));
        $this->ensureNotThrottled('login', $email, $request);

        $user = User::query()->where('email', $email)->where('is_active', true)->first();

        if (! $user || ! Hash::check($validated['password'], $user->password)) {
            $this->hitThrottle('login', $email, $request);

            return back()->withInput(['email' => $email])->withErrors([
                'email' => 'Email atau kata sandi tidak sesuai.',
            ]);
        }

        $this->clearThrottle('login', $email, $request);

        Auth::login($user);
        $request->session()->regenerate();
        $request->session()->put('session_version', $user->session_version);

        $fallbackRoute = $user->isAdmin()
            ? route('admin.dashboard')
            : route('portal.view', 'overview');

        return redirect()->intended($fallbackRoute);
    }

    public function showAdminLogin(): View
    {
        return view('admin.auth.login', ['pageTitle' => 'Masuk Panel Admin']);
    }

    public function adminLogin(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'password' => ['required', 'string', 'max:72'],
        ], [
            'password.required' => 'Masukkan kata sandi administrator.',
        ]);

        $throttleKey = 'console';
        $this->ensureNotThrottled('admin-login', $throttleKey, $request);

        $password = (string) $validated['password'];
        $admin = User::query()
            ->where('role', 'admin')
            ->where('is_active', true)
            ->orderBy('id')
            ->get()
            ->first(static fn (User $candidate): bool => Hash::check($password, $candidate->password));

        if (! $admin) {
            $this->hitThrottle('admin-login', $throttleKey, $request);

            return back()->withErrors([
                'password' => 'Kata sandi administrator tidak sesuai.',
            ]);
        }

        $this->clearThrottle('admin-login', $throttleKey, $request);

        Auth::login($admin);
        $request->session()->regenerate();
        $request->session()->put('session_version', $admin->session_version);

        return redirect()->intended(route('admin.dashboard'));
    }

    public function showRegister(): View
    {
        return view('auth.register', ['pageTitle' => 'Daftar Akun Peserta']);
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'min:2', 'max:160'],
            'email' => ['required', 'email', 'max:190'],
            'password' => ['required', 'string', 'min:12', 'max:72', 'confirmed'],
            'consent' => ['accepted'],
        ], [
            'full_name.required' => 'Lengkapi nama lengkap Anda.',
            'full_name.min' => 'Nama minimal 2 karakter.',
            'email.required' => 'Masukkan alamat email yang valid.',
            'email.email' => 'Masukkan alamat email yang valid.',
            'password.min' => 'Kata sandi harus sepanjang 12–72 karakter.',
            'password.max' => 'Kata sandi harus sepanjang 12–72 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak sama.',
            'consent.accepted' => 'Persetujuan penggunaan data akun wajib dicentang.',
        ]);

        $email = strtolower(trim($validated['email']));
        $this->ensureNotThrottled('register', $email, $request);
        $this->hitThrottle('register', $email, $request);

        if (User::query()->where('email', $email)->exists()) {
            return back()->withInput(['full_name' => $validated['full_name'], 'email' => $email])->withErrors([
                'email' => 'Email tidak dapat digunakan. Coba masuk atau pulihkan kata sandi.',
            ]);
        }

        $user = DB::transaction(function () use ($validated, $email) {
            $user = User::create([
                'name' => trim($validated['full_name']),
                'email' => $email,
                'password' => $validated['password'],
                'role' => 'participant',
                'session_version' => 1,
                'is_active' => true,
            ]);

            ParticipantProfile::create(['user_id' => $user->id]);

            $user->notify(new PortalNotice(
                'Akun Anda siap',
                'Pilih program dan jadwal resmi untuk mulai mendaftar.',
                'registrations',
            ));

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();
        $request->session()->put('session_version', $user->session_version);

        return redirect()
            ->intended(route('portal.view', 'overview'))
            ->with('portal_flash', 'Akun berhasil dibuat.');
    }

    public function showForgot(): View
    {
        return view('auth.forgot-password', ['pageTitle' => 'Lupa Kata Sandi']);
    }

    public function sendResetLink(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:190'],
        ], [
            'email.required' => 'Masukkan alamat email yang valid.',
            'email.email' => 'Masukkan alamat email yang valid.',
        ]);

        $email = strtolower(trim($validated['email']));
        $this->ensureNotThrottled('forgot', $email, $request);
        $this->hitThrottle('forgot', $email, $request);

        $mailer = config('mail.default');
        $smtpHost = config('mail.mailers.smtp.host');
        if ($mailer === 'log' || ($mailer === 'smtp' && blank($smtpHost))) {
            return back()->withInput(['email' => $email])->withErrors([
                'email' => 'Pemulihan melalui email belum diaktifkan. Hubungi tim melalui halaman Kontak.',
            ]);
        }

        Password::sendResetLink(['email' => $email]);

        return back()->with('status', 'Jika email terdaftar, tautan pemulihan akan dikirim. Periksa juga folder spam.');
    }

    public function showReset(Request $request, string $token): View
    {
        return view('auth.reset-password', [
            'pageTitle' => 'Atur Ulang Kata Sandi',
            'token' => $token,
            'email' => (string) $request->query('email', ''),
        ]);
    }

    public function resetPassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'email', 'max:190'],
            'password' => ['required', 'string', 'min:12', 'max:72', 'confirmed'],
        ], [
            'password.min' => 'Kata sandi harus sepanjang 12–72 karakter.',
            'password.max' => 'Kata sandi harus sepanjang 12–72 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak sama.',
        ]);

        $status = Password::reset(
            [
                'email' => strtolower(trim($validated['email'])),
                'password' => $validated['password'],
                'password_confirmation' => $request->input('password_confirmation'),
                'token' => $validated['token'],
            ],
            function (User $user, string $password) {
                $user->forceFill([
                    'password' => $password,
                    'session_version' => $user->session_version + 1,
                    'remember_token' => Str::random(60),
                ])->save();
            }
        );

        if ($status !== Password::PASSWORD_RESET) {
            return back()->withInput($request->only('email'))->withErrors([
                'email' => 'Tautan sudah kedaluwarsa atau sudah digunakan. Ajukan pemulihan kembali.',
            ]);
        }

        return redirect()->route('login')->with('status', 'Kata sandi diperbarui. Silakan masuk kembali.');
    }

    public function logout(Request $request): RedirectResponse
    {
        $redirectToAdminLogin = $request->boolean('admin_logout');

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route($redirectToAdminLogin ? 'admin.login' : 'login')
            ->with('status', 'Anda sudah keluar.');
    }

    private function ensureNotThrottled(string $action, string $email, Request $request): void
    {
        foreach ([$action.'|ip|'.$request->ip(), $action.'|email|'.$email] as $key) {
            if (RateLimiter::tooManyAttempts($key, 10)) {
                abort(429, 'Terlalu banyak percobaan. Coba kembali dalam 15 menit.');
            }
        }
    }

    private function hitThrottle(string $action, string $email, Request $request): void
    {
        foreach ([$action.'|ip|'.$request->ip(), $action.'|email|'.$email] as $key) {
            RateLimiter::hit($key, 900);
        }
    }

    private function clearThrottle(string $action, string $email, Request $request): void
    {
        foreach ([$action.'|ip|'.$request->ip(), $action.'|email|'.$email] as $key) {
            RateLimiter::clear($key);
        }
    }
}
