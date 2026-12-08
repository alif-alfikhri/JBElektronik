<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureProfileComplete
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && !$user->isAdmin() && !$user->isProfileComplete()) {
            return redirect()
                ->route('mahasiswa.profile.index')
                ->with('warning', 'Data akun Anda belum lengkap. Silakan isi Nomor WhatsApp terlebih dahulu untuk dapat melihat katalog.');
        }

        return $next($request);
    }
}