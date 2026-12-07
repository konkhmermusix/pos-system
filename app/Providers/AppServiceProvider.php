<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Setting;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;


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
    // public function boot(): void
    // {
    //     if (Schema::hasTable('settings')) {
    //         $settings = Setting::pluck('value', 'key')->toArray();
    //         // បោះវាចូលទៅក្នុង config របស់ Laravel ស្វ័យប្រវត្តិ
    //         config(['settings' => $settings]);
    //     }
    // }

    public function boot(): void
    {
        URL::forceScheme('http');

        try {
            if (Schema::hasTable('settings')) {
                $settings = Setting::pluck('value', 'key')->toArray();
                config(['settings' => $settings]);
            }
        } catch (\Exception $e) {
            // Ignore database errors during build/deploy
        }
    }
}
