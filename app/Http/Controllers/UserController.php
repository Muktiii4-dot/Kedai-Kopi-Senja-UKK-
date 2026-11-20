<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class UserController extends Controller
{
    public function showKasirLoginForm()
    {
        return view('auth.login-kasir');
    }

    public function showManagerLoginForm()
    {
        return view('auth.login-manager');
    }

    public function login(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
            'tipe_login' => ['required', 'in:manager,kasir'],
        ]);

        $role = $validated['tipe_login'] === 'manager'
            ? 'Manager'
            : 'Kasir';

        if (Auth::attempt([
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => $role,
        ])) {
            $request->session()->regenerate();

            if ($role === 'Manager') {
                return redirect()->route('manager.laporan');
            }

            return redirect()->route('kasir.input-pesanan');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah, atau akun tidak memiliki hak akses yang sesuai.',
        ])->onlyInput('email');
    }

    public function pengaturanManager()
    {
        return view('manager.pengaturan');
    }

    public function logout(Request $request)
    {
        $role = Auth::user()->role ?? null;

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($role === 'Manager') {
            return redirect()->route('login.manager');
        }

        return redirect()->route('login.kasir');
    }
}
