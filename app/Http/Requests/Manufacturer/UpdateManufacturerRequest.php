<?php

declare(strict_types=1);

namespace App\Http\Requests\Manufacturer;

use App\Models\Manufacturer;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateManufacturerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        /** @var Manufacturer $manufacturer */
        $manufacturer = $this->route('manufacturer');

        return [
            'name' => ['required', 'string', 'min:2', 'max:255', Rule::unique('manufacturers', 'name')->ignore($manufacturer->id)],
            'country' => ['required', 'string', 'max:150'],
            'license_code' => ['required', 'string', 'max:100', Rule::unique('manufacturers', 'license_code')->ignore($manufacturer->id)],
        ];
    }
}
