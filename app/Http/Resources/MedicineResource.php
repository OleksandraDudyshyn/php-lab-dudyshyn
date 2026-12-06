<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MedicineResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'dosage' => $this->dosage,
            'price' => (float) $this->price,
            'stock_quantity' => (int) $this->stock_quantity,
            'is_prescription' => (bool) $this->is_prescription,
            'owner_id' => $this->user_id,
            'category' => $this->whenLoaded('category', fn () => [
                'id' => $this->category->id,
                'name' => $this->category->name,
            ]),
            'manufacturer' => $this->whenLoaded('manufacturer', fn () => [
                'id' => $this->manufacturer->id,
                'name' => $this->manufacturer->name,
                'country' => $this->manufacturer->country,
            ]),
            'active_substances' => $this->whenLoaded('activeSubstances', fn () => $this->activeSubstances->map(fn ($sub) => [
                'id' => $sub->id,
                'name' => $sub->name,
                'atc_code' => $sub->atc_code,
            ])),
            'created_at' => $this->created_at?->toISOString(),
        ];
    }
}
