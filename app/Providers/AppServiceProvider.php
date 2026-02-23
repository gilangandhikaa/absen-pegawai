<?php

namespace App\Providers;

use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\DB;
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
        // ✅ SET TIMEZONE CARBON
        Carbon::setLocale('id');
        
        // ✅ SET TIMEZONE DATABASE
        DB::statement("SET time_zone = '+07:00'");
    }
}