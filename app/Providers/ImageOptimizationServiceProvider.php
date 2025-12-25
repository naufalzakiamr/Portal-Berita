<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Helpers\ImageOptimization;

class ImageOptimizationServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->singleton('image-optimization', function ($app) {
            return new ImageOptimization();
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Register Blade directives for image optimization
        \Blade::directive('responsiveImage', function ($expression) {
            return "<?php echo ImageOptimization::createResponsivePicture({$expression}); ?>";
        });

        // Register view composers for image optimization
        view()->composer('*', function ($view) {
            $view->with('imageOptimization', app('image-optimization'));
        });
    }
}