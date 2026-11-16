<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use illuminate\Support\Facades\Auth;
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

        $user = User::create([
            'email' => $validated['email'],
            'password' => bcrypt($validated['password']),
        ]);

        return redirect()->route('login');
    }
}
