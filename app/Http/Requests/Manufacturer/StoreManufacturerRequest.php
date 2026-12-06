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

    public function rules(): array
    {
        if ($this->wantsJson()) {
            return [
                'user_id' => ['required', 'integer', 'exists:users,id'],
                'items' => ['required', 'array', 'min:1'],
                'items.*.medicine_id' => ['required', 'integer', 'exists:medicines,id'],
                'items.*.quantity' => ['required', 'integer', 'min:1'],
            ];
        }

        return [
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'medicine_ids' => ['required', 'array', 'min:1'],
            'medicine_ids.*' => ['integer', 'exists:medicines,id'],
        ];
    }
}