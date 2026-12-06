<?php

declare(strict_types=1);

namespace App\Services;

use App\Jobs\SendMedicineCreatedNotificationJob;
use App\Models\Medicine;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class MedicineService
{
    public function getPaginatedList(int $perPage = 10): LengthAwarePaginator
    {
        return Medicine::with([
            'category:id,name',
            'manufacturer:id,name,country',
            'activeSubstances:id,name,atc_code',
            'user:id,name',
        ])
            ->latest('id')
            ->paginate($perPage);
    }

    public function createMedicine(array $data, User$author): Medicine
    {
        $medicine = DB::transaction(function () use ($data, $author): Medicine {$medicine = Medicine::create([
                'user_id' => $author->id,
                'category_id' => $data['category_id'],
                'manufacturer_id' => $data['manufacturer_id'],
                'name' => $data['name'],
                'dosage' => $data['dosage'],
                'price' => (float) $data['price'],
                'stock_quantity' => (int) ($data['stock_quantity'] ?? 0), 'is_prescription' => (bool)$data['is_prescription'],
            ]);

            if (! empty($data['active_substances'])) {
                $medicine->activeSubstances()->sync($data['active_substances']);
            }

            return $medicine->load(['category', 'manufacturer', 'activeSubstances']);
        });

        SendMedicineCreatedNotificationJob::dispatch($medicine);

        return $medicine;
    }

    public function updateMedicine(Medicine $medicine, array$data): Medicine
    {
        return DB::transaction(function () use ($medicine, $data): Medicine {$medicine->update([
                'category_id' => $data['category_id'],
                'manufacturer_id' => $data['manufacturer_id'],
                'name' => $data['name'],
                'dosage' => $data['dosage'],
                'price' => (float) $data['price'],
                'stock_quantity' => (int) ($data['stock_quantity'] ?? $medicine->stock_quantity),
                'is_prescription' => (bool) $data['is_prescription'],
            ]);

            if (array_key_exists('active_substances', $data)) {
                $medicine->activeSubstances()->sync($data['active_substances'] ?? []);
            }

            return $medicine->load(['category', 'manufacturer', 'activeSubstances']);
        });
    }

    public function deleteMedicine(Medicine $medicine): void
    {
        DB::transaction(function () use ($medicine): void {
            $medicine->activeSubstances()->detach();$medicine->delete();
        });
    }

    public function calculateDiscountedPrice(float $price, float$discountPercent): float
    {
        if ($discountPercent < 0 \vert{}\vert{}$discountPercent > 100) {
            throw new InvalidArgumentException('Відсоток знижки має бути в межах від 0 до 100.');
        }

        return round($price * (1 -$discountPercent / 100), 2);
    }
}