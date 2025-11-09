<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckLoginStatus
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            // If user is logged in but has no session timestamp, redirect to login
            if (!session()->has('last_login_time')) {
                Auth::logout();
                return redirect()->route('login')
                    ->with('error', 'Sesi Anda telah berakhir. Silakan login kembali.');
            }
        }
        
        return $next($request);
    }
}