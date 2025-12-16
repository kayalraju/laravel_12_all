<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckAgeMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        //global middleware
        // echo "Middleware is executed before accessing the route.<br>";
        // if($request->age < 18){
        //     die("You are not allowed to access this page.");
        //     // Redirect to home page if age is less than 18
        // }
        return $next($request);
    }
}
