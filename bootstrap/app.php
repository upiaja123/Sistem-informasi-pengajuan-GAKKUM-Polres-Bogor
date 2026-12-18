<?php

use App\Http\Middleware\AdminIdleTimeout;
use App\Http\Middleware\EnsureTwoFactorVerified;
use App\Http\Middleware\EnsureUserIsActive;
use App\Http\Middleware\RoleMiddleware;
use App\Http\Middleware\SecurityHeadersMiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->trustProxies(at: '*');

        $middleware->web(append: [
            SecurityHeadersMiddleware::class,
        ]);

        $middleware->alias([
            'role' => RoleMiddleware::class,
            'active' => EnsureUserIsActive::class,
            'admin.idle' => AdminIdleTimeout::class,
            '2fa' => EnsureTwoFactorVerified::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // Copied/outdated links inside the admin or pemohon area should never dead-end
        // on a 404 page: send the visitor to login or to the account's own dashboard.
        $exceptions->render(function (NotFoundHttpException $e, Request $request) {
            if ($request->expectsJson()) {
                return null;
            }

            if (! $request->is('admin/*') && ! $request->is('admin') && ! $request->is('user/*') && ! $request->is('user')) {
                return null;
            }

            $user = $request->user();

            if (! $user) {
                return redirect()->route('login')
                    ->with('error', 'Silakan masuk terlebih dahulu untuk mengakses halaman tersebut.');
            }

            return redirect()
                ->route($user->isAdmin() ? 'admin.dashboard' : 'user.dashboard')
                ->with('error', 'Halaman yang Anda buka tidak tersedia. Anda diarahkan ke dashboard akun Anda.');
        });
    })->create();
