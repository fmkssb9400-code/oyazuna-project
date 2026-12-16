<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Support\RegionCounts;

class ViewComposerServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // ヘッダーの地域セレクターに都道府県ごとの会社数を渡すView Composer
        View::composer('layouts.app', function ($view) {
            $view->with('regionCounts', RegionCounts::all());
        });
    }
}
