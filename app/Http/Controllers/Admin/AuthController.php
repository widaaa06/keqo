<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function show()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $cred = $request->validate(
            ['email' => ['required', 'email'], 'password' => ['required']],
            ['email.required' => 'Isi email dan kata sandi terlebih dahulu.',
             'email.email' => 'Format email belum benar.',
             'password.required' => 'Isi email dan kata sandi terlebih dahulu.']
        );

        if (Auth::attempt($cred)) {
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
