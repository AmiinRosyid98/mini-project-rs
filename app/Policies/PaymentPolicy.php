<?php

namespace App\Policies;

use App\Models\Payment;
use App\Models\User;

class PaymentPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isPharmacist();
    }

    public function view(User $user, Payment $payment): bool
    {
        return $user->isPharmacist() && $user->id === $payment->pharmacist_id;
    }

    public function create(User $user): bool
    {
        return $user->isPharmacist();
    }
}
