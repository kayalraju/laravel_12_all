<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AgeCheck
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        //echo "AgeCheck Middleware is executed before accessing the route.<br>";
        if($request->age < 18){
            die("You are not allowed to access this route below 18 years of age.");
        }
        return $next($request);
    }
}
