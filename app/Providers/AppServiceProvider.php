<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Setting;
use Illuminate\Support\Facades\View;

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
        View::composer('site.*', function ($view) {
            $settings = Setting::query()
                ->orderBy('sort_order')
                ->pluck('value', 'key')
                ->toArray();
    
            $view->with('siteSettings', $settings);
        });
    }
}
