<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Prescription;
use App\Models\User;

class PrescriptionPolicy
{
    public function delete(User $user, Prescription $prescription): bool
    {
        return $user->id === $prescription->user_id;
    }
}
