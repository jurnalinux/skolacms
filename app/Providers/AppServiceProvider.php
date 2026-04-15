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
        // Tambahkan baris ini di dalam fungsi boot
    if (\Illuminate\Support\Facades\Schema::hasTable('settings')) {
        view()->share('school', \App\Models\Setting::pluck('value', 'key')->toArray());
    }
    }
}
