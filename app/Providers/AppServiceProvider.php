<?php

namespace App\Providers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Blade;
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
        Blade::if('do', function ($expression) {
            $permissions =  Auth::user()->permissions->pluck('permission', 'id')->toArray();
            return in_array($expression, $permissions);
        });
        // View::composer('layouts.survey-nav-header', function ($view) {
        //     $notifications = Notification::latest()->take(10)->get();
        //     $view->with('notifications', $notifications);
        // });
    }
}
