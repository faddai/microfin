<?php

use App\Entities\LoanRepayment;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withEvents(false)
    ->withRouting(
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function () {
            // Web routes use string-syntax controllers ('DashboardController@index'),
            // so they are loaded inside the controller namespace group that
            // the old RouteServiceProvider used to provide.
            Route::group([
                'middleware' => 'web',
                'namespace' => 'App\Http\Controllers',
            ], function () {
                require base_path('routes/web.php');
            });
        },
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->group('web', [
            \App\Http\Middleware\EncryptCookies::class,
            \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
            \Illuminate\Session\Middleware\StartSession::class,
            \Illuminate\View\Middleware\ShareErrorsFromSession::class,
            \App\Http\Middleware\VerifyCsrfToken::class,
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
        ]);

        $middleware->group('api', [
            'throttle:60,1',
            'bindings',
        ]);

        $middleware->alias([
            'auth' => \Illuminate\Auth\Middleware\Authenticate::class,
            'auth.basic' => \Illuminate\Auth\Middleware\AuthenticateWithBasicAuth::class,
            'bindings' => \Illuminate\Routing\Middleware\SubstituteBindings::class,
            'can' => \Illuminate\Auth\Middleware\Authorize::class,
            'guest' => \App\Http\Middleware\RedirectIfAuthenticated::class,
            'throttle' => \Illuminate\Routing\Middleware\ThrottleRequests::class,
            'role' => \Laratrust\Middleware\Role::class,
            'permission' => \Laratrust\Middleware\Permission::class,
            'ability' => \Laratrust\Middleware\Ability::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->dontReport([
            AuthenticationException::class,
            \Symfony\Component\HttpKernel\Exception\HttpException::class,
            \Illuminate\Validation\ValidationException::class,
        ]);

        $exceptions->report(function (Throwable $exception) {
            app('sentry')->captureException($exception);
        });

        $exceptions->render(function (\App\Exceptions\NoDataAvailableForExportException $exception, Request $request) {
            flash()->info($exception->getMessage());

            return back();
        });

        $exceptions->render(function (AuthenticationException $exception, Request $request) {
            if ($request->expectsJson()) {
                return response()->json(['error' => 'Unauthenticated.'], 401);
            }

            return redirect()->guest('login');
        });
    })
    ->withSchedule(function (\Illuminate\Console\Scheduling\Schedule $schedule) {
        $schedule
            ->command('microfin:post-receivables-to-loan-statement')
            ->weekdays()
            ->at('17:00');

        $schedule
            ->command('microfin:repay')
            ->weekdays()
            ->at('17:00');

        $schedule
            ->command('microfin:recalibrate-missed-deductions')
            ->weekdays()
            ->between('8:00', '17:00')
            ->when(function () {
                return LoanRepayment::due()->unpaid()->whereStatus(null)->count() > 0;
            })
            ->withoutOverlapping();

        $schedule
            ->command('microfin:accrue-daily-interest')
            ->weekdays()
            ->at('17:00');
    })
    ->withCommands([
        __DIR__.'/../app/Console/Commands',
    ])
    ->withProviders([
        \App\Providers\AppServiceProvider::class,
        \App\Providers\AuthServiceProvider::class,
        \App\Providers\EventServiceProvider::class,
        \App\Providers\LoanViewComposerServiceProvider::class,
    ])
    ->create();
