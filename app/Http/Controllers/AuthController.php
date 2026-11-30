<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Menampilkan halaman login portal koStay.
     */
    public function showLoginForm(): View|RedirectResponse
    {
        if (Auth::check()) {
            if (Auth::user()->isAdmin() && Route::has('admin.dashboard')) {
                return redirect()->route('admin.dashboard');
            }

            return Auth::user()->isTenant() && Route::has('tenant.dashboard')
                ? redirect()->route('tenant.dashboard')
                : redirect()->route('home');
        }

        return view('auth.login');
    }

    /**
     * Memproses autentikasi pengguna (Admin & Penghuni).
     */
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            $user = Auth::user();

            if ($user && $user->isAdmin() && Route::has('admin.dashboard')) {
                return redirect()->intended(route('admin.dashboard'));
            }

            if ($user && $user->isTenant() && Route::has('tenant.dashboard')) {
                return redirect()->intended(route('tenant.dashboard'));
            }

            return redirect()->intended(route('home'))
                ->with('status', 'Berhasil masuk sebagai ' . ($user?->name ?? 'Pengguna') . '.');
        }

        return back()
            ->withErrors([
                'email' => 'Email atau kata sandi yang Anda masukkan salah.',
            ])
            ->onlyInput('email');
    }

    /**
     * Mengakhiri sesi autentikasi pengguna.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('status', 'Anda telah berhasil keluar dari portal.');
    }
}
