<?php

namespace App\Http\Middleware;

use Closure;

class MentorAuth
{
    public function handle($request, Closure $next)
    {
        if (!session('mentor_user')) {
            if ($request->expectsJson()) {
                return response()->json(['error' => 'Unauthorized'], 401);
            }
            
            return redirect()->route('mentor.login')->with('error', 'Please login to access mentor dashboard.');
        }

        return $next($request);
    }
}
