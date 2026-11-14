<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class LoginController extends Controller
{
    public function index()
    {
        return view('formlogin');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'tipe_login' => 'required|in:kasir,manager',
        ]);

        if (Auth::attempt([
            'email' => $request->email,
            'password' => $request->password,
            'role' => $request->tipe_login,
        ])){
            $request->session()->regenerate();

            if ($request->tipe_login === 'kasir') {
                return redirect('kasir/dashboard');
            }
            return redirect('manager/dashboard');
        }

        return back()->withErrors([
            'email' => 'Email atau Password salah! Silahkan coba lagi.',
        ])->onlyInput('email');
    }

    public function showKasirLoginForm()
    {
        return view('auth.login-kasir');
    }

    public function showManagerLoginForm()
    {
        return view('auth.login-manager');
    }
}
