<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\ActiveSubstance;
use Illuminate\Database\Eloquent\Collection;

class ActiveSubstanceService
{
    public function getAllWithMedicineCount(): Collection
    {
        return ActiveSubstance::withCount('medicines')->orderBy('name')->get();
    }
}
