<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Session\TokenMismatchException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

class Handler extends ExceptionHandler
{
    /**
     * A list of the exception types that are not reported.
     *
     * @var array
     */
    protected $dontReport = [
        //
    ];

    /**
     * A list of the inputs that are never flashed for validation exceptions.
     *
     * @var array
     */
    protected $dontFlash = [
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     *
     * @return void
     */
    public function register()
    {
        $handleExpiredSession = function ($request) {
            if ($request->hasSession()) {
                $request->session()->regenerateToken();
            }
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Session expired. Please refresh and try again.'], 419);
            }
            return redirect()->route('login')->with('flash_danger', 'Your session expired. Please sign in again.');
        };

        $this->renderable(function (TokenMismatchException $e, $request) use ($handleExpiredSession) {
            return $handleExpiredSession($request);
        });

        $this->renderable(function (HttpExceptionInterface $e, $request) use ($handleExpiredSession) {
            if ($e->getStatusCode() === 419) {
                return $handleExpiredSession($request);
            }
        });
    }
}
