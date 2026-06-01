<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class JobSeekerMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check() || !auth()->user()->isJobSeeker()) {
            abort(403, 'Unauthorized access. Job Seeker role required.');
        }

        return $next($request);
    }
}
