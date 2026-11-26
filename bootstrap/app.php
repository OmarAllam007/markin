<?php

use App\Helpers\ApiResponse;
use App\Http\Middleware\EnsureApiEmployeeIsActive;
use App\Http\Middleware\EnsureApiEmployeeTenantHasModule;
use App\Http\Middleware\EnsureTenantHasModule;
use App\Http\Middleware\HandleInertiaRequests;
use App\Http\Middleware\ResolveTenant;
use App\Http\Middleware\SetApiLocale;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Middleware\AddLinkHeadersForPreloadedAssets;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function (): void {
            Route::middleware(['web', 'tenant.module:ticketing'])
                ->group(base_path('routes/tickets.php'));
        },
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->redirectGuestsTo(fn () => route('login'));
        $middleware->redirectUsersTo(fn () => route('users.index'));
        $middleware->web(append: [
            HandleInertiaRequests::class,
            AddLinkHeadersForPreloadedAssets::class,
            ResolveTenant::class,
        ]);
        $middleware->api(prepend: [
            SetApiLocale::class,
        ]);
        $middleware->alias([
            'tenant.module' => EnsureTenantHasModule::class,
            'api.employee.module' => EnsureApiEmployeeTenantHasModule::class,
            'api.employee.active' => EnsureApiEmployeeIsActive::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->render(function (AuthenticationException $e, $request) {
            if ($request->expectsJson()) {
                return ApiResponse::error(
                    'Unauthenticated.',
                    $e->getMessage(),
                    401
                );
            }

            return redirect()->guest(route('login'));
        });
        $exceptions->render(function (ValidationException $e, $request) {
            if ($request->expectsJson()) {
                return ApiResponse::error(
                    __('Validation errors'),
                    $e->errors(),
                    422
                );
            }
        });

        $exceptions->renderable(function (Throwable $e, $request) {
            // 4xx exceptions (throttle, 404, 403) keep their own status instead of becoming 500.
            if ($e instanceof HttpExceptionInterface || $e instanceof ModelNotFoundException || $e instanceof AuthorizationException) {
                return null;
            }

            if ($request->is('api/*')) {

                Log::error($e);

                return response()->json([
                    'status' => false,
                    'message' => __('Something went wrong. Please try again later.'),
                    'data' => null,
                    'errors' => null,
                ], 500);
            }
        });

    })->create();
