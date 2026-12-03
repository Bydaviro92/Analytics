<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use App\Models\ExceptionLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        $exceptions->report(function (\Throwable $exception): void {
            if (app()->runningInConsole() && ! app()->runningUnitTests()) {
                return;
            }

            if ($exception instanceof HttpExceptionInterface && $exception->getStatusCode() < 500) {
                return;
            }

            $request = request();

            ExceptionLog::create([
                'user_id' => Auth::id(),
                'exception_class' => $exception::class,
                'message' => Str::limit($exception->getMessage(), 5000),
                'file' => $exception->getFile(),
                'line' => $exception->getLine(),
                'route' => $request->route()?->getName(),
                'method' => $request->method(),
                'path' => $request->path(),
            ]);
        });
    })->create();
