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

        // Check if freelancer is still active/approved
        $freelancer = session('freelancer_user');
        if ($freelancer->status !== 'approved') {
            session()->forget('freelancer_user');
            return redirect()->route('freelancer.login')
                             ->with('error', 'Your account is not approved or has been suspended.');
        }

        return $next($request);
    }
}
