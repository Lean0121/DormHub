<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Force the HOME constant if it's being called by internal Laravel Fortify/Breeze
        if (!defined('HOME')) {
            define('HOME', '/dashboard');
        }
    }
}