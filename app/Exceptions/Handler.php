<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Throwable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Illuminate\Auth\AuthenticationException;

class Handler extends ExceptionHandler
{
    /**
     * A list of exception types with their corresponding custom log levels.
     *
     * @var array<class-string<\Throwable>, \Psr\Log\LogLevel::*>
     */
    protected $levels = [
        //
    ];

    /**
     * A list of the exception types that are not reported.
     *
     * @var array<int, class-string<\Throwable>>
     */
    protected $dontReport = [
        //
    ];

    /**
     * A list of the inputs that are never flashed to the session on validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     */
    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            //
        });
    }

    public function render($request, Throwable $e)
    {
        // Tangani AuthenticationException untuk logout paksa
        if ($e instanceof AuthenticationException) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'error' => 'Unauthenticated.',
                    'code' => 401,
                ], 401);
            }
            // Redirect ke login untuk web (default Laravel)
            return redirect()->guest(route('login'));
        }

        // API/Ajax response
        if ($request->expectsJson() || $request->is('api/*')) {
            $statusCode = $e instanceof HttpException ? $e->getStatusCode() : 500;
            $message = $e->getMessage() ?: 'Kesalahan Server Internal';

            return response()->json([
                'success' => false,
                'error' => $message,
                'code' => $statusCode,
            ], $statusCode);
        }

        // Web response menggunakan default Laravel
        return parent::render($request, $e);
    }
}
