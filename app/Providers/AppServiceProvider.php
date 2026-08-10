<?php

namespace App\Providers;

use App\Contracts\NotifiesFamily;
use App\Services\Notifications\LogFamilyNotifier;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(NotifiesFamily::class, LogFamilyNotifier::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
