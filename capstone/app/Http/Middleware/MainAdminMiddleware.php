<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class MainAdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::guest() || Auth::user()->role !== 'main_admin') {
            return redirect()->route('home')->with('error', "Access Denied");
        }

        return $next($request);
    }
}
