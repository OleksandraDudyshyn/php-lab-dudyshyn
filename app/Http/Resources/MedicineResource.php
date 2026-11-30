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
            'price' => $this->price,
            'stock_quantity' => $this->stock_quantity,
            'is_prescription' => $this->is_prescription,
            'category' => $this->whenLoaded('category'),
            'manufacturer' => $this->whenLoaded('manufacturer'),
            'active_substances' => $this->whenLoaded('activeSubstances'),
        ];
    }
}
