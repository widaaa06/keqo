<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class AuthController extends Controller
{
    public function show()
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        if (blank(config('services.turnstile.site_key')) || blank(config('services.turnstile.secret_key'))) {
            return back()->withInput($request->only('email'))
                ->withErrors(['cf-turnstile-response' => 'CAPTCHA belum dikonfigurasi. Hubungi administrator.']);
        }

        $credentials = $request->validate(
            [
                'email' => ['required', 'email'],
                'password' => ['required'],
                'cf-turnstile-response' => ['required', 'string', 'max:2048'],
            ],
            ['email.required' => 'Isi email dan kata sandi terlebih dahulu.',
                'email.email' => 'Format email belum benar.',
                'password.required' => 'Isi email dan kata sandi terlebih dahulu.',
                'cf-turnstile-response.required' => 'Selesaikan CAPTCHA sebelum masuk.',
                'cf-turnstile-response.string' => 'CAPTCHA tidak valid. Silakan coba lagi.',
                'cf-turnstile-response.max' => 'CAPTCHA tidak valid. Silakan coba lagi.']
        );

        try {
            $captchaResponse = Http::asForm()
                ->connectTimeout(3)
                ->timeout(5)
                ->post('https://challenges.cloudflare.com/turnstile/v0/siteverify', [
                    'secret' => config('services.turnstile.secret_key'),
                    'response' => $credentials['cf-turnstile-response'],
                    'remoteip' => $request->ip(),
                ]);
        } catch (ConnectionException $exception) {
            report($exception);

            return back()->withInput($request->only('email'))
                ->withErrors(['cf-turnstile-response' => 'Layanan CAPTCHA tidak tersedia. Coba lagi sebentar lagi.']);
        }

        if (! $captchaResponse->successful()) {
            report(new RuntimeException('Cloudflare Turnstile verification returned HTTP '.$captchaResponse->status().'.'));

            return back()->withInput($request->only('email'))
                ->withErrors(['cf-turnstile-response' => 'Layanan CAPTCHA tidak tersedia. Coba lagi sebentar lagi.']);
        }

        if ($captchaResponse->json('success') !== true) {
            return back()->withInput($request->only('email'))
                ->withErrors(['cf-turnstile-response' => 'CAPTCHA gagal atau kedaluwarsa. Silakan coba lagi.']);
        }

        if (Auth::attempt([
            'email' => $credentials['email'],
            'password' => $credentials['password'],
        ])) {
            if (! $request->user()->isAdmin()) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()->withInput($request->only('email'))
                    ->withErrors(['email' => 'Akun ini bukan akun admin.']);
            }

            $request->session()->regenerate();
            $request->user()->forceFill(['last_active_at' => now()])->save();
            ActivityLog::record('Login', 'masuk ke dasbor admin');

            return redirect()->intended(route('admin.dashboard'))->with('success', 'Selamat datang kembali.');
        }

        return back()->withInput($request->only('email'))
            ->withErrors(['email' => 'Email atau kata sandi tidak cocok. Periksa lalu coba lagi.']);
    }

    public function logout(Request $request)
    {
        ActivityLog::record('Login', 'keluar dari dasbor admin');
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Sesi berakhir.');
    }
}
