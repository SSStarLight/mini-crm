<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function show()
    {
        return view('auth.login');
    }

    public function redirectHomeToLogin(Request $request): RedirectResponse
    {
        if (Auth::check()) {
            $this->endSession($request);
        }

        return redirect()->route('login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials)) {

            $request->session()->regenerate();

            // Memeriksa status akun
            if (!Auth::user()->account_status) {
                Auth::logout();

                return back()->withErrors([
                    'username' => 'Akun tidak aktif.'
                ]);
            }

            // Memperbarui waktu login
            Auth::user()->forceFill([
                'last_login' => now()
            ])->save();

            return redirect()->intended('/dashboard');
        }

        return back()->withErrors([
            'username' => 'Username atau password salah.'
        ])->onlyInput('username');
    }

    public function logout(Request $request): RedirectResponse
    {
        $this->endSession($request);

        return redirect()->route('login');
    }

    private function endSession(Request $request): void
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();
    }
}
