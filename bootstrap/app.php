<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Validation\ValidationException;
use Illuminate\Auth\AuthenticationException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function(ValidationException $e){
              return response()->json([
                    'success' => false,
                    'message' => 'Erreur de  validation',
                    'errors' =>  $e->errors(),
                ], 422);
        });
        $exceptions->render(function (NotFoundHttpException  $e, $request) {
        return response()->json([
            'success' => false,
            'message' => 'Wallet introuvable'
        ], 404);
    });
        
    })->create();
