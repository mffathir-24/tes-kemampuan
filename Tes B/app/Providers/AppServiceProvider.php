<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;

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
     public function boot()
    {
        // Register custom blade directive for reading time calculation
        Blade::directive('readingtime', function ($expression) {
            return "<?php echo calculateReadingTime($expression); ?>";
        });
    }
}
