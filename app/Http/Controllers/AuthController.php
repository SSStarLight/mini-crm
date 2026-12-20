<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function show(): View
    {
        return view('auth.login');
    }

    public function showSales(): View
    {
        return view('auth.sales-login');
    }

    public function redirectHomeToLogin(Request $request): RedirectResponse
    {
        if (Auth::check()) {
            return $this->redirectToPortal();
        }

        return redirect()->route('login');
    }

    public function login(Request $request): RedirectResponse
    {
        return $this->authenticate($request, 'Admin');
    }

    public function loginSales(Request $request): RedirectResponse
    {
        return $this->authenticate($request, 'Sales');
    }

    private function authenticate(Request $request, string $role): RedirectResponse
    {
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        if (Auth::attempt([...$credentials, 'role' => $role, 'account_status' => true])) {
            $request->session()->regenerate();
            Auth::user()->forceFill(['last_login' => now()])->save();

            return $this->redirectToPortal();
        }

        return back()->withErrors([
            'username' => 'Akun atau password tidak sesuai dengan portal ini.',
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

    private function redirectToPortal(): RedirectResponse
    {
        return Auth::user()->role === 'Sales'
            ? redirect()->route('sales.dashboard')
            : redirect()->route('admin.dashboard');
    }
}
