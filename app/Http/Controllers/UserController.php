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
            'email' => 'required|email',
            'password' => 'required',
        ], [
            'email.required' => 'Email Wajib Diisi',
            'email.email' => 'Email Tidak Valid',
            'password.required' => 'Password Wajib Diisi',
        ]);

        if (Auth::attempt([
            'email' => $request->email,
            'password' => $request->password,
            'role' => $request->tipe_login,
        ])) {
            $request->session()->regenerate();

            if ($request->tipe_login === 'kasir'){
                return redirect()->route('kasir.input-pesanan');
            } elseif ($request->tipe_login === 'manager') {
                return redirect()->route('manager.laporan');
            }
        }

        return back()->withErrors([
            'email' => 'Email atau Password salah',
        ])->onlyInput('email');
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

    public function logout(Request $request)
    {
        $role = Auth::user()->role;
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($role === 'Manager') {
            return redirect()->route('login.manager')->with('success', 'Manager telah berhasil logout');
        }

        return redirect()->route('login.kasir')->with('success', 'Kasir telah berhasil logout');
    }
}
