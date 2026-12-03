<?php

use App\Http\Middleware\SecurityHeaders;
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

        $middleware->trustHosts(at: function (): array {
            $hosts = [];

            if ($appHost = parse_url((string) config('app.url'), PHP_URL_HOST)) {
                $hosts[] = '^'.preg_quote($appHost, '/').'$';
            }

            foreach (array_filter(array_map('trim', explode(',', (string) env('TRUSTED_HOSTS', '')))) as $extraHost) {
                $hosts[] = '^'.preg_quote($extraHost, '/').'$';
            }

            if (app()->isLocal() || app()->runningUnitTests()) {
                $hosts[] = '^localhost$';
                $hosts[] = '^127\.0\.0\.1$';
            }

            return array_values(array_unique($hosts));
        }, subdomains: false);

        $middleware->append(SecurityHeaders::class);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
