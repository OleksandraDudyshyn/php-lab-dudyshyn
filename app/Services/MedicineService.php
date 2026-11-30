<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Medicine;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class MedicineService
{
    public function getPaginatedCatalog(int $perPage = 15): LengthAwarePaginator
    {
        return Medicine::query()
            ->with([
                'category:id,name',
                'manufacturer:id,name,country',
                'activeSubstances:id,name,atc_code',
            ])
            ->paginate($perPage);
    }

    public function createMedicine(array $validated): Medicine
    {
        return DB::transaction(function () use ($validated): Medicine {
            $medicine = Medicine::create([
                'category_id' => $validated['category_id'],
                'manufacturer_id' => $validated['manufacturer_id'],
                'name' => $validated['name'],
                'dosage' => $validated['dosage'],
                'price' => (float) $validated['price'],
                'stock_quantity' => (int) ($validated['stock_quantity'] ?? 0),
                'is_prescription' => (bool) $validated['is_prescription'],
            ]);

            if (! empty($validated['active_substances'])) {
                $medicine->activeSubstances()->sync($validated['active_substances']);
            }

            return $medicine->load([
                'category:id,name',
                'manufacturer:id,name,country',
                'activeSubstances:id,name,atc_code',
            ]);
        });
    }

    public function updateMedicine(Medicine $medicine, array $validated): Medicine
    {
        return DB::transaction(function () use ($medicine, $validated): Medicine {
            $medicine->update([
                'category_id' => $validated['category_id'],
                'manufacturer_id' => $validated['manufacturer_id'],
                'name' => $validated['name'],
                'dosage' => $validated['dosage'],
                'price' => (float) $validated['price'],
                'stock_quantity' => (int) ($validated['stock_quantity'] ?? $medicine->stock_quantity),
                'is_prescription' => (bool) $validated['is_prescription'],
            ]);

            if (array_key_exists('active_substances', $validated)) {
                $medicine->activeSubstances()->sync($validated['active_substances'] ?? []);
            }

            return $medicine->load([
                'category:id,name',
                'manufacturer:id,name,country',
                'activeSubstances:id,name,atc_code',
            ]);
        });
    }

    public function deleteMedicine(Medicine $medicine): void
    {
        DB::transaction(function () use ($medicine): void {
            $medicine->activeSubstances()->detach();
            $medicine->delete();
        });
    }
}
