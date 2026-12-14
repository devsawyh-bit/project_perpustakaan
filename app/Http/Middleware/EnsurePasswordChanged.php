<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsurePasswordChanged
{
    /**
     * Arahkan pengguna yang masih memakai kata sandi sementara ke halaman ganti kata sandi.
     *
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (
            $user
            && $user->must_change_password
            && ! $request->routeIs('password.force.*', 'logout')
        ) {
            return redirect()
                ->route('password.force.edit')
                ->with('status', 'Demi keamanan, silakan ganti kata sandi sementara Anda sebelum melanjutkan.');
        }

        return $next($request);
    }
}
