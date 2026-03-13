<?php

use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Tymon\JWTAuth\Exceptions\JWTException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'api.token' => \App\Http\Middleware\EnsureApiToken::class,
            'guest' => \App\Http\Middleware\RedirectIfApiToken::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (Throwable $e, Request $request) {
            if (!$request->expectsJson() && !$request->is('api/*')) {
                return null;
            }

            if ($e instanceof AuthenticationException) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }
            if ($e instanceof JWTException) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }
            if ($e instanceof ValidationException) {
                return response()->json([
                    'status' => false,
                    'message' => 'Validation failed',
                    'errors' => $e->errors(),
                ], 422);
            }
            if ($e instanceof NotFoundHttpException) {
                return response()->json(['status' => false, 'message' => 'Resource not found'], 404);
            }
            if ($e instanceof HttpException) {
                return response()->json(['status' => false, 'message' => $e->getMessage()], $e->getStatusCode());
            }

            $code = method_exists($e, 'getStatusCode') ? $e->getStatusCode() : 500;
            return response()->json([
                'status' => false,
                'message' => config('app.debug') ? $e->getMessage() : 'Internal Server Error',
            ], $code);
        });
    })->create();
