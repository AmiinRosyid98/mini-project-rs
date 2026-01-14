<?php

namespace App\Policies;

use App\Models\Prescription;
use App\Models\User;

class PrescriptionPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isDoctor() || $user->isPharmacist();
    }

    public function view(User $user, Prescription $prescription): bool
    {
        if ($user->isDoctor()) {
            return $user->id === $prescription->examination->doctor_id;
        }

        if ($user->isPharmacist()) {
            return true;
        }

        return false;
    }

    public function create(User $user): bool
    {
        return $user->isDoctor();
    }

    public function update(User $user, Prescription $prescription): bool
    {
        return $user->isDoctor() &&
               $user->id === $prescription->examination->doctor_id &&
               $prescription->isDraft();
    }

    public function delete(User $user, Prescription $prescription): bool
    {
        return $user->isDoctor() &&
               $user->id === $prescription->examination->doctor_id &&
               $prescription->isDraft();
    }
}
