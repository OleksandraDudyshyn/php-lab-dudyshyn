<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Prescription;
use Illuminate\Database\Eloquent\Collection;

class PrescriptionService
{
    public function getAll(): Collection
    {
        return Prescription::with(['user:id,name', 'medicine:id,name,dosage'])
            ->orderByDesc('id')
            ->get();
    }

    public function create(array $data): Prescription
    {
        return Prescription::create($data)->load(['user:id,name', 'medicine:id,name,dosage']);
    }

    public function delete(Prescription $prescription): void
    {
        $prescription->delete();
    }
}