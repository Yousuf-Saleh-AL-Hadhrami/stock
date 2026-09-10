<?php

use App\Http\Middleware\EnsureSubscribed;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\Middleware\Authenticate;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Symfony\Component\Routing\Alias;

return Application::configure(basePath: dirname(__DIR__))
    ->withProviders()
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {

    //  $middleware->validateCsrfTokens([
    //     '/no-csrf',
    //    ]);

    //    $middleware->trimStrings([
    //     'password',
    //    ]);

    $middleware->web(
         // هذا المدل وير سوف يتم تطبيقه على جميع الراوتس الموجودة في ملف web.php

        prepend: [EnsureSubscribed::class],
        append: [],
        // replace: [ Authenticate::class => CustomAuth::class,]
        
    );

    // $middleware->use([
       
    // ]);

    // $middleware->api([]);

    // $middleware->group('admin', 
    // [
    //     EnsureSubscribed::class,
    // ]
    //   );


    })
    ->withExceptions(function (Exceptions $exceptions) {

    $exceptions->render(function (
            AuthorizationException $e
        ) {
            return response()->view(
                'errors.403',
                status: 403
            );
        });
   

    })
    ->create();
