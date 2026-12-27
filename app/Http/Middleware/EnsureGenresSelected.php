<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureGenresSelected
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return $next($request);
        }

        if (
            ! $request->routeIs('preferences.genres', 'preferences.genres.save', 'logout')
            && ! $user->administrateur()->exists()
            && $user->genresChoisis()->count() === 0
        ) {
            return redirect()->route('preferences.genres');
        }

        return $next($request);
    }
}