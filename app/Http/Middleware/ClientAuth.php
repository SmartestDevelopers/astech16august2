<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class ClientAuth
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
        if (!session('client_user')) {
            return redirect()->route('client.login')
                             ->with('error', 'Please login to access your client dashboard.');
        }

        // Check if client is still active/approved
        $client = session('client_user');
        if ($client->status !== 'approved') {
            session()->forget('client_user');
            return redirect()->route('client.login')
                             ->with('error', 'Your account is not approved or has been suspended.');
        }

        return $next($request);
    }
}
