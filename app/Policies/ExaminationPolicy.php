<?php

namespace App\Policies;

use App\Models\Examination;
use App\Models\User;

class ExaminationPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isDoctor();
    }

    public function view(User $user, Examination $examination): bool
    {
        return $user->isDoctor() && $user->id === $examination->doctor_id;
    }

    public function create(User $user): bool
    {
        return $user->isDoctor();
    }

    public function update(User $user, Examination $examination): bool
    {
        return $user->isDoctor() && $user->id === $examination->doctor_id;
    }

    public function delete(User $user, Examination $examination): bool
    {
        return $user->isDoctor() && $user->id === $examination->doctor_id;
    }
}
