<?php

declare(strict_types=1);

namespace App\Http\Requests\Order;

use Illuminate\Foundation\Http\FormRequest;

class StoreOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Підтримуються два формати:
     *  - Web-форма: medicine_ids[] (кожен препарат у кількості 1);
     *  - REST API: items[] = [{medicine_id, quantity}].
     */
    public function rules(): array
    {
        return [
            'user_id' => ['nullable', 'integer', 'exists:users,id'],
            'items' => ['required_without:medicine_ids', 'array', 'min:1'],
            'items.*.medicine_id' => ['required_with:items', 'integer', 'exists:medicines,id'],
            'items.*.quantity' => ['required_with:items', 'integer', 'min:1'],
            'medicine_ids' => ['required_without:items', 'array', 'min:1'],
            'medicine_ids.*' => ['integer', 'exists:medicines,id'],
        ];
    }

    /**
     * Нормалізує обидва формати в єдиний масив [medicine_id => quantity].
     *
     * @return array<int, int>
     */
    public function orderItems(): array
    {
        $validated = $this->validated();

        if (! empty($validated['items'])) {
            $items = [];

            foreach ($validated['items'] as $item) {
                $medicineId = (int) $item['medicine_id'];
                $items[$medicineId] = ($items[$medicineId] ?? 0) + (int) $item['quantity'];
            }

            return $items;
        }

        return array_fill_keys(array_map('intval', $validated['medicine_ids']), 1);
    }
}
