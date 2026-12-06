<?php

declare(strict_types=1);

namespace App\Http\Requests\Medicine;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMedicineRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Перевірка власника виконується MedicinePolicy::update у контролері
    }

    public function rules(): array
    {
        return [
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'manufacturer_id' => ['required', 'integer', 'exists:manufacturers,id'],
            'name' => ['required', 'string', 'min:2', 'max:255'],
            'dosage' => ['required', 'string', 'max:100'],
            'price' => ['required', 'numeric', 'min:0.01'],
            'stock_quantity' => ['nullable', 'integer', 'min:0'],
            'is_prescription' => ['required', 'boolean'],
            'active_substances' => ['nullable', 'array'],
            'active_substances.*' => ['integer', 'exists:active_substances,id'],
        ];
    }
}
