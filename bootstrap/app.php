    <?php

    use Illuminate\Foundation\Application;
    use Illuminate\Foundation\Configuration\Exceptions;
    use Illuminate\Foundation\Configuration\Middleware;

    return Application::configure(basePath: dirname(__DIR__))
        ->withRouting(
            web: __DIR__.'/../routes/web.php',
            commands: __DIR__.'/../routes/console.php',
            health: '/up',
        )
        ->withMiddleware(function (Middleware $middleware) {
            $middleware->alias([
                'admin' => \App\Http\Middleware\AdminMiddleware::class,
                'merchant' => \App\Http\Middleware\MerchantMiddleware::class,
                // 'vendor' => \App\Http\Middleware\VendorMiddleware::class,
                'role' => \Spatie\Permission\Middleware\RoleMiddleware::class,
                'permission' => \Spatie\Permission\Middleware\PermissionMiddleware::class,
                'role_or_permission' => \Spatie\Permission\Middleware\RoleOrPermissionMiddleware::class, 
                'verified.phone' => \App\Http\Middleware\EnsurePhoneIsVerified::class,
                'DNS1D' => Milon\Barcode\Facades\DNS1DFacade::class,
                'DNS2D' => Milon\Barcode\Facades\DNS2DFacade::class,   
                'merchant.approved' => \App\Http\Middleware\MerchantApproved::class,
            ]);
        })
        ->withExceptions(function (Exceptions $exceptions) {
            //
        })->create();
