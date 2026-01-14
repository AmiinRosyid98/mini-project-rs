<?php

namespace App\Providers;

use App\Models\Examination;
use App\Models\Payment;
use App\Models\Prescription;
use App\Policies\ExaminationPolicy;
use App\Policies\PaymentPolicy;
use App\Policies\PrescriptionPolicy;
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
        $this->registerPolicies();
    }

    /**
     * Register authorization policies.
     */
    protected function registerPolicies(): void
    {
        \Gate::policy(Examination::class, ExaminationPolicy::class);
        \Gate::policy(Prescription::class, PrescriptionPolicy::class);
        \Gate::policy(Payment::class, PaymentPolicy::class);
    }
}
