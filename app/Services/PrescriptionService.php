<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Medicine;
use App\Models\Prescription;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

class PrescriptionService
{
    public function getAll(): Collection
    {
        return Prescription::with(['user:id,name', 'medicine:id,name,dosage'])
            ->orderByDesc('id')
            ->get();
    }

    /**
     * @return array{users: mixed, medicines: mixed}
     */
    public function getFormOptions(): array
    {
        return [
            'users' => User::orderBy('name')->get(),
            'medicines' => Medicine::orderBy('name')->get(),
        ];
    }

    public function createPrescription(array $data): Prescription
    {
        $prescription = Prescription::create($data);

        return $prescription->load(['user:id,name', 'medicine:id,name,dosage']);
    }

    public function deletePrescription(Prescription $prescription): void
    {
        $prescription->delete();
    }
}
