<?php

namespace App\Providers;

use App\Contracts\EnrollmentPaymentGateway;
use App\Contracts\NotifiesFamily;
use App\Services\Notifications\LogFamilyNotifier;
use App\Services\Payments\FakeEnrollmentPaymentGateway;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(NotifiesFamily::class, LogFamilyNotifier::class);
        $this->app->bind(EnrollmentPaymentGateway::class, FakeEnrollmentPaymentGateway::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
