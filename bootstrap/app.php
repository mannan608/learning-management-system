
    <?php

    use App\Http\Middleware\EnsureRolePrefixMatchesUser;
    use App\Http\Middleware\EnsureUserIsActive;
    use Illuminate\Foundation\Application;
    use Illuminate\Foundation\Configuration\Exceptions;
    use Illuminate\Foundation\Configuration\Middleware;
    use Spatie\Permission\Middleware\PermissionMiddleware;
    use Spatie\Permission\Middleware\RoleMiddleware;
    use Spatie\Permission\Middleware\RoleOrPermissionMiddleware;

    return Application::configure(basePath: dirname(__DIR__))
        ->withRouting(
            web: [
                __DIR__ . '/../routes/admin/web.php',
                __DIR__ . '/../routes/user/web.php',
                __DIR__ . '/../routes/student/web.php',
            ],

            commands: __DIR__ . '/../routes/console.php',
            health: '/up',
        )
        ->withMiddleware(function (Middleware $middleware): void {
            $middleware->redirectGuestsTo(fn() => route('login'));

            $middleware->alias([
                'active.user' => EnsureUserIsActive::class,
                'role.prefix' => EnsureRolePrefixMatchesUser::class,
                'role' => RoleMiddleware::class,
                'permission' => PermissionMiddleware::class,
                'role_or_permission' => RoleOrPermissionMiddleware::class,
            ]);
        })
          ->withMiddleware(function (Middleware $middleware) {
            $middleware->alias([
                'quiz.timer' => \App\Http\Middleware\CheckQuizTimer::class,
            ]);
        })
        ->withExceptions(function (Exceptions $exceptions): void {
            //
        })
      
        ->create();
