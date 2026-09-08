<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\CheckAgeMiddleware;
use App\Http\Middleware\CountryCheck;
use App\Http\Middleware\AgeCheck;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {

        //global middleware
        //$middleware->append(CheckAgeMiddleware::class);
        //$middleware->append(CountryCheck::class);


        //group middleware
        $middleware->appendToGroup('check1',[
            CountryCheck::class,
            AgeCheck::class,
        ]);

        

        //we can create same group middleware
        // $middleware->appendToGroup('check2',[
        //     CountryCheck::class,
        //     AgeCheck::class,
        // ]);

    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
