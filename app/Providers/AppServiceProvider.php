<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Menginstruksikan Laravel menggunakan styling Bootstrap 5 untuk links paginasi
        Paginator::useBootstrapFive();
    }
}