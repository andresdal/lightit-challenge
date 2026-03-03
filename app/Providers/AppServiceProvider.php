<?php

namespace App\Providers;

use App\Contracts\PatientNotificationSender;
use App\Services\Notifications\EmailPatientNotificationSender;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(PatientNotificationSender::class, EmailPatientNotificationSender::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
