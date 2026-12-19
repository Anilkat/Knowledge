<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

$app = Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function () {
            \Illuminate\Support\Facades\Route::middleware(['web', 'auth', 'approved', 'staff'])
                ->prefix('staff')
                ->name('staff.')
                ->group(base_path('routes/staff.php'));

            \Illuminate\Support\Facades\Route::middleware(['web', 'auth', 'approved', 'student'])
                ->prefix('student')
                ->name('student.')
                ->group(base_path('routes/student.php'));
        },
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->append(\App\Http\Middleware\PreventSqlInjection::class);

        $middleware->alias([
            'admin' => \App\Http\Middleware\EnsureUserIsAdmin::class,
            'approved' => \App\Http\Middleware\EnsureUserIsApproved::class,
            'staff' => \App\Http\Middleware\EnsureUserIsStaffOrFaculty::class,
            'student' => \App\Http\Middleware\EnsureUserIsStudent::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();

if (PHP_VERSION_ID >= 80600) {
    $app->bind(\Illuminate\Foundation\Bootstrap\HandleExceptions::class, function () {
        return new class extends \Illuminate\Foundation\Bootstrap\HandleExceptions {
            public function handleError($level, $message, $file = '', $line = 0)
            {
                if (
                    str_contains($message, 'spl_object_hash() is deprecated since 8.6') ||
                    (
                        str_contains($message, 'implementing SessionHandlerInterface is missing the') &&
                        str_contains($message, 'which will be required in PHP 9.0')
                    )
                ) {
                    return true;
                }

                return parent::handleError($level, $message, $file, $line);
            }
        };
    });
}

return $app;
