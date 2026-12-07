<?php

namespace App\Providers;

use App\Models\FollowUp;
use App\Observers\FollowUpObserver;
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
        // Load Lead helper explicitly (FIX for shared hosting)
        require_once app_path('Helpers/LeadHelper.php');

        // Existing observer
        FollowUp::observe(FollowUpObserver::class);
    }
}
