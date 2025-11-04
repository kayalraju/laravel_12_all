<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CountryCheck
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
       // echo "CountryCheck Middleware is executed before accessing the route.<br>";
       if($request->country != 'India'){
        die("You are not allowed to access this route outside of India.");
       }
        return $next($request);
    }
}
