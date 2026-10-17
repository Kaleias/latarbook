<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class StaffVerifier
{
    public function handle(Request $request, Closure $next): Response
    {
        // Ensure the user is logged in AND is staff
        if (! auth()->check() || auth()->user()->role !== 'staff') {
            abort(403, 'Unauthorized action.');
        }

        return $next($request);
    }
}
