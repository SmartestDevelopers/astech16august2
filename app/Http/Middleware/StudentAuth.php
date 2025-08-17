<?php

namespace App\Http\Middleware;

use Closure;

class StudentAuth
{
    public function handle($request, Closure $next)
    {
        if (!session('student_user')) {
            if ($request->expectsJson()) {
                return response()->json(['error' => 'Unauthorized'], 401);
            }
            
            return redirect()->route('student.login')->with('error', 'Please login to access student dashboard.');
        }

        return $next($request);
    }
}
