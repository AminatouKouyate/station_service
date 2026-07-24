<?php

namespace App\Providers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;
use RuntimeException;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $compiledViewsPath = config('view.compiled') ?: storage_path('framework/views');

        if (! is_dir($compiledViewsPath) && ! @mkdir($compiledViewsPath, 0775, true) && ! is_dir($compiledViewsPath)) {
            throw new RuntimeException("Unable to create the compiled views directory: {$compiledViewsPath}");
        }

        if (! is_writable($compiledViewsPath)) {
            throw new RuntimeException("The compiled views directory is not writable: {$compiledViewsPath}");
        }

        config(['view.compiled' => $compiledViewsPath]);

        Vite::prefetch(concurrency: 3);
        Model::preventLazyLoading(! app()->isProduction());
        Paginator::useBootstrapFour();
    }
}
