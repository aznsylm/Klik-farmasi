<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureProfileCompleted
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        if ($user && $user->isPasien() && !$user->hasCompletedProfile()) {
            if (!$request->routeIs('onboarding.*') && !$request->routeIs('logout')) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Silakan lengkapi profil Anda terlebih dahulu.',
                        'redirect' => route('onboarding.show'),
                    ], 403);
                }

                return redirect()->route('onboarding.show')
                    ->with('info', 'Silakan lengkapi data diri Anda terlebih dahulu sebelum mengakses fitur Klik Farmasi.');
            }
        }

        return $next($request);
    }
}
