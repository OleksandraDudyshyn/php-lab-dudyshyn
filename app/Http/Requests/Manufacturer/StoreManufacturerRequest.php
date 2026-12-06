<?php

declare(strict_types=1);

namespace App\Http\Requests\Manufacturer;

use Illuminate\Foundation\Http\FormRequest;

class StoreManufacturerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:255', 'unique:manufacturers,name'],
            'country' => ['required', 'string', 'max:150'],
            'license_code' => ['required', 'string', 'max:100', 'unique:manufacturers,license_code'],
        ];
    }
}
