<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class UserController extends Controller
{
    public function showKasirLoginForm(): View
    {
        return view('auth.login-kasir');
    }

    public function showManagerLoginForm(): View
    {
        return view('auth.login-manager');
    }

    public function showCustomerLoginForm(): View
    {
        return view('auth.login-pelanggan');
    }

    public function showCustomerRegisterForm(): View
    {
        return view('auth.register-pelanggan');
    }

    public function login(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
            'tipe_login' => ['required', 'in:manager,kasir'],
        ]);

        $role = $validated['tipe_login'] === 'manager'
            ? 'Manager'
            : 'Kasir';

        if (! Auth::attempt([
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => $role,
        ])) {
            return back()->withErrors([
                'email' => 'Email atau password salah, atau akun tidak memiliki hak akses yang sesuai.',
            ])->onlyInput('email');
        }

        $request->session()->regenerate();

        return $role === 'Manager'
            ? redirect()->route('manager.laporan')
            : redirect()->route('kasir.input-pesanan');
    }

    public function customerRegister(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['nullable', 'string', 'max:100'],
            'no_hp' => ['required', 'regex:/^[0-9]{10,20}$/', 'unique:users,no_hp'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $user = User::create([
            'name' => ($data['name'] ?? null) ?: 'Pelanggan '.$data['no_hp'],
            'no_hp' => $data['no_hp'],
            'email' => null,
            'password' => $data['password'],
            'role' => 'Pelanggan',
            'wajib_ganti_password' => false,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('customer.menu');
    }

    public function customerLogin(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'no_hp' => ['required', 'regex:/^[0-9]{10,20}$/'],
            'password' => ['required'],
        ]);

        if (! Auth::attempt([
            'no_hp' => $data['no_hp'],
            'password' => $data['password'],
            'role' => 'Pelanggan',
        ])) {
            return back()->withErrors([
                'no_hp' => 'Nomor telepon atau password salah.',
            ])->onlyInput('no_hp');
        }

        $request->session()->regenerate();

        return Auth::user()->wajib_ganti_password
            ? redirect()->route('customer.password.edit')
            : redirect()->route('customer.menu');
    }

    public function customerMenu(): View
    {
        $menus = \App\Models\Menu::with(['kategori', 'recipe.ingredients'])
            ->where('tersedia', true)
            ->whereHas('recipe.ingredients')
            ->orderBy('nama_menu')
            ->get();

        return view('pelanggan.menu', compact('menus'));
    }

    public function customerPasswordForm(): View
    {
        return view('auth.ganti-password-pelanggan');
    }

    public function pengaturanManager(): View
    {
        abort_unless(Auth::user()?->role === 'Manager', 403);

        return view('manager.ubah-password-manager');
    }

    public function pengaturanKasir(): View
    {
        abort_unless(Auth::user()?->role === 'Kasir', 403);

        return view('kasir.ubah-password-kasir');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $user = $request->user();

        abort_unless(
            $user && in_array($user->role, ['Manager', 'Kasir', 'Pelanggan']),
            403
        );

        $data = $request->validate([
            'password_lama' => ['required', 'string'],
            'password_baru' => [
                'required',
                'confirmed',
                Password::min(8),
            ],
        ], [
            'password_lama.required' => 'Password sekarang wajib diisi.',
            'password_baru.required' => 'Password baru wajib diisi.',
            'password_baru.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        // Memeriksa password lama
        if (! Hash::check($data['password_lama'], $user->password)) {
            return back()
                ->withErrors([
                    'password_lama' => 'Password sekarang tidak sesuai.',
                ]);
        }

        // Menyimpan password baru
        $user->update([
            'password' => $data['password_baru'],
            'wajib_ganti_password' => false,
        ]);

        // Menghapus token API pelanggan lama
        if ($user->role === 'Pelanggan') {
            $user->customerApiTokens()->delete();

            return redirect()
                ->route('customer.menu')
                ->with('success', 'Password berhasil diperbarui.');
        }

        // Kembali ke halaman pengaturan Manager/Kasir
        return back()->with(
            'success',
            'Password berhasil diperbarui.'
        );
    }

    public function resetPasswordKasir(): View
    {
        abort_unless(Auth::user()?->role === 'Kasir', 403);

        $customers = User::where('role', 'Pelanggan')
            ->orderBy('name')
            ->paginate(15);

        return view('kasir.reset-password', compact('customers'));
    }


    public function resetCustomerPassword(User $customer): RedirectResponse
    {
        abort_unless(Auth::user()?->role === 'Kasir', 403);

        abort_unless($customer->role === 'Pelanggan', 404);

        $temporaryPassword = Str::password(12);

        $customer->update([
            'password' => $temporaryPassword,
            'wajib_ganti_password' => true,
        ]);

        $customer->customerApiTokens()->delete();

        return back()
            ->with('success', "Password sementara untuk {$customer->name} berhasil dibuat.")
            ->with('temporary_password', $temporaryPassword);
    }

    public function logoutManager(Request $request): RedirectResponse
    {
        return $this->performLogout($request, 'login.manager');
    }

    public function logoutKasir(Request $request): RedirectResponse
    {
        return $this->performLogout($request, 'login.kasir');
    }

    private function performLogout(
        Request $request,
        string $loginRoute
    ): RedirectResponse {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route($loginRoute);
    }
}