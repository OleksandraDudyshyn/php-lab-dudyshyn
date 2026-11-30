<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Medicine;
use App\Models\User;

class MedicinePolicy
{
    public function viewAny(?User $user): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return in_array($user->role, ['admin', 'pharmacist'], true);
    }

    public function update(User $user, Medicine $medicine): bool
    {
        return in_array($user->role, ['admin', 'pharmacist'], true);
    }

    public function delete(User $user, Medicine $medicine): bool
    {
        return $user->role === 'admin';
    }
}
