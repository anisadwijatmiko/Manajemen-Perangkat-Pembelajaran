<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Blade;
use Illuminate\Pagination\Paginator;
use Carbon\Carbon;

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
        // SET LOCALE INDONESIA UNTUK TANGGAL
        config(['app.locale' => 'id']);
        Carbon::setLocale('id');
        setlocale(LC_TIME, 'id_ID');

        // Force HTTPS di production (opsional)
        if (env('APP_ENV') === 'production') {
            URL::forceScheme('https');
        }

        // Pake Bootstrap 5 untuk pagination (bisa diganti tailwind kalo mau)
        Paginator::useBootstrapFive();

        // Daftarin component layout biar bisa pake <x-app-layout>
        Blade::component('layouts.app', 'app-layout');
    }
}