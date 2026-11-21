<?php

namespace App\Http\Middleware;

use App\Models\CustomerApiToken;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CustomerApiAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        $plainToken = $request->bearerToken();

        if (! $plainToken) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        $token = CustomerApiToken::with('user')
            ->where('token_hash', hash('sha256', $plainToken))
            ->first();

        if (! $token || $token->user->role !== 'Pelanggan') {
            return response()->json(['message' => 'Token tidak valid.'], 401);
        }

        $token->forceFill(['last_used_at' => now()])->save();
        $request->attributes->set('api_user', $token->user);
        $request->attributes->set('api_token', $token);

        if (
            $token->user->wajib_ganti_password
            && ! $request->is('api/customer/password') && ! $request->is('api/customer/logout')
        ) {
            return response()->json([
                'message' => 'Password sementara wajib diganti sebelum melanjutkan.',
                'must_change_password' => true,
            ], 423);
        }

        return $next($request);
    }
}
