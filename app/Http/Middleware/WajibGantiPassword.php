<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class WajibGantiPassword
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (
            $user
            && $user->wajib_ganti_password
            && ! $request->routeIs('profil.index', 'logout')
            && ! $request->is('livewire*', 'up')
        ) {
            return redirect()->route('profil.index');
        }

        return $next($request);
    }
}
