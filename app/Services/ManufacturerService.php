<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Manufacturer;
use Illuminate\Database\Eloquent\Collection;

class ManufacturerService
{
    public function getAll(): Collection
    {
        return Manufacturer::orderByDesc('id')->get();
    }

    public function createManufacturer(array $data): Manufacturer
    {
        return Manufacturer::create($data);
    }

    public function updateManufacturer(Manufacturer $manufacturer, array $data): Manufacturer
    {
        $manufacturer->update($data);

        return $manufacturer;
    }

    public function deleteManufacturer(Manufacturer $manufacturer): void
    {
        $manufacturer->delete();
    }
}
