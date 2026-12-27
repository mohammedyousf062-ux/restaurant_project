<?php

use App\Http\Middleware\HandleInertiaRequests;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Middleware\AddLinkHeadersForPreloadedAssets;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->web(append: [
            HandleInertiaRequests::class,
            AddLinkHeadersForPreloadedAssets::class,
        ]);
        $middleware->redirectGuestsTo(fn (Request $request) => (
            $request->is(
                'employees',
                'employees/*',
                'menuitems/create',
                'menuitems/edit/*',
                'menuitems/*/edit',
                'sections/create',
                'sections/*/edit',
            ) || (
                in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE'], true)
                && $request->is('menuitems', 'menuitems/*', 'sections', 'sections/*')
            )
        ) ? route('employee.login') : route('customers.login'));
        $middleware->redirectUsersTo(fn (Request $request) => $request->is(
            'employee/login',
            'employee/login/*',
        ) ? (
            auth('employee')->user()?->role === 'admin'
                ? route('employees.index')
                : route('orders.employee.index')
        ) : route('customers.me'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
