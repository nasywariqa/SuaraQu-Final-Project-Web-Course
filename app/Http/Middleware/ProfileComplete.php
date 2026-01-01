<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ProfileComplete
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if (! $user) {
            return redirect()->route('login');
        }
        $profile = $user->profile;

        $complete = $profile
            && filled($profile->nik)
            && filled($profile->alamat)
            && filled($profile->no_hp);

        if (! $complete) {
            return redirect()
                ->route('profile.edit')
                ->with('warning', 'Lengkapi NIK, Alamat, dan No HP sebelum membuat pengaduan.');
        }

        return $next($request);
    }
}
