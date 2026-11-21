<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$rooles): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login.kasir');
        }

        if ($roles !== [] && ! in_array($user->role, $roles, true)) {
            abort(403, 'Halaman Ini tidak dapat diakses!');
        }

        if ($user->role === 'Pelanggan' && $user->wajib_ganti_password && ! $request->routeIs('customer.password.*')) {
            return redirect()->route('customer.password.edit')
            ->with('warning', 'Harap ganti password sementara untuk melanjutkan!');
        }

        return $next($request);
    }
}
