<?php

namespace App\Providers;

use App\Models\Category;
use Illuminate\Support\Facades\View;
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
        // View Composer: setiap kali layout "layouts.front" ditampilkan,
        // kirimkan data kategori untuk menu navigasi.
        View::composer('layouts.front', function ($view) {
            $view->with('navCategories', Category::orderBy('name')->get());
        });
    }
}
