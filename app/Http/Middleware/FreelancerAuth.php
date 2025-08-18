<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class FreelancerAuth
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        if (!session('freelancer_user')) {
            return redirect()->route('freelancer.login')
                             ->with('error', 'Please login to access your freelancer dashboard.');
        }

        // Check if freelancer is still active
        $freelancer = session('freelancer_user');
        if (!$freelancer->is_active) {
            session()->forget('freelancer_user');
            return redirect()->route('freelancer.login')
                             ->with('error', 'Your account has been suspended.');
        }

        return $next($request);
    }
}
