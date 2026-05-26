<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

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
        view()->composer('layouts.app', function ($view) {
            if (auth()->check()) {
                $lowStockSizes = \App\Models\ProductSize::with('product')
                    ->where('stock', '<=', 5)
                    ->get();
                $view->with('lowStockSizes', $lowStockSizes);
            }
        });
    }
}
