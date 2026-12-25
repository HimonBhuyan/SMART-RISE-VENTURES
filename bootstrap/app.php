<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->trustProxies(at: '*');
        $middleware->alias([
            'admin.auth' => \App\Http\Middleware\EnsureAdminAuthenticated::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->report(function (Throwable $e): bool {
            if (app()->isProduction() || getenv('VERCEL') || isset($_SERVER['VERCEL'])) {
                $prev = $e->getPrevious();
                $detail = $e::class.' | '.$e->getMessage().' @ '.$e->getFile().':'.$e->getLine();

                if ($prev !== null) {
                    $detail .= ' || PREV: '.$prev::class.' | '.$prev->getMessage().' @ '.$prev->getFile().':'.$prev->getLine();
                }

                error_log('SRV_ERR: '.$detail);

                return false;
            }

            return true;
        });

        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
