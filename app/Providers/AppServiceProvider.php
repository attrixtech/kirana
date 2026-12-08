<?php

namespace App\Providers;

use App\Models\Setting;
use App\Support\CountryProfile;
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
        View::composer('*', function ($view): void {
            if (! array_key_exists('currency', $view->getData())) {
                $view->with('currency', Setting::currencySymbol());
            }
            if (! array_key_exists('taxLabel', $view->getData())) {
                $view->with('taxLabel', CountryProfile::taxLabel());
            }
            if (! array_key_exists('taxIdLabel', $view->getData())) {
                $view->with('taxIdLabel', CountryProfile::taxIdLabel());
            }
        });
    }
}
