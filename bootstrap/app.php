<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'admin.role' => \App\Http\Middleware\CheckAdminRole::class,
        ]);

        $middleware->redirectGuestsTo(function (Request $request) {
            if ($request->is('admin') || $request->is('admin/*')) {
                return route('admin.login');
            }
            return route('login');
        });
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->respond(function (Response $response, Throwable $e, Request $request) {
            if ($response->getStatusCode() === 419) {
                if ($request->expectsJson()) {
                    return response()->json(['message' => 'Sesi keamanan telah kedaluwarsa. Silakan refresh halaman.'], 419);
                }

                $targetUrl = $request->headers->get('referer') ?: url('/admin/login');
                return redirect()->to($targetUrl)
                    ->withInput($request->except(['password', '_token', 'password_confirmation']))
                    ->with('error', 'Sesi login telah kedaluwarsa karena tidak ada aktivitas. Silakan masukkan password kembali untuk masuk.');
            }
            return $response;
        });
    })->create();
