<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();

        // USER BELUM LOGIN
        if (!$user) {

            return redirect()
                ->route('login')
                ->with('error', 'Silakan login terlebih dahulu');

        }

        // BUKAN ADMIN
        if ($user->role !== 'admin') {

            return redirect('/')
                ->with('error', 'Anda tidak memiliki akses ke halaman dashboard');

        }

        return $next($request);
    }
}