<?php

namespace App\Exceptions;

use Throwable;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Validation\ValidationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class Handler extends ExceptionHandler
{
    /**
     * Custom JSON Exception Handler for API
     */
    public function render($request, Throwable $e)
    {
        if ($request->expectsJson()) {
            $status = 500;
            $message = 'Server error';

            if ($e instanceof AuthenticationException) {
                $status = 401;
                $message = 'Unauthenticated';
            } elseif ($e instanceof AuthorizationException) {
                $status = 403;
                $message = 'Forbidden';
            } elseif ($e instanceof ModelNotFoundException) {
                $status = 404;
                $message = 'Resource not found';
            } elseif ($e instanceof ValidationException) {
                return response()->json([
                    'message' => 'Validation error',
                    'errors'  => $e->errors(),
                ], 422);
            } else {
                // Only show real exception in debug mode
                if (config('app.debug')) {
                    $message = $e->getMessage();
                }
            }

            return response()->json([
                'message' => $message,
            ], $status);
        }

        return parent::render($request, $e);
    }
}
