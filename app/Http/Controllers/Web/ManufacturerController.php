<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Manufacturer\StoreManufacturerRequest;
use App\Http\Requests\Manufacturer\UpdateManufacturerRequest;
use App\Models\Manufacturer;
use App\Services\ManufacturerService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class ManufacturerController extends Controller
{
    public function __construct(
        private readonly ManufacturerService $manufacturerService
    ) {}

    public function index(): View
    {
        $manufacturers = $this->manufacturerService->getAll();

        return view('manufacturers.index', compact('manufacturers'));
    }

    public function create(): View
    {
        return view('manufacturers.create');
    }

    public function store(StoreManufacturerRequest $request): RedirectResponse
    {
        $this->manufacturerService->createManufacturer($request->validated());

        return redirect()->route('manufacturers.index')->with('success', 'Виробника успішно додано!');
    }

    public function edit(Manufacturer $manufacturer): View
    {
        return view('manufacturers.edit', compact('manufacturer'));
    }

    public function update(UpdateManufacturerRequest $request, Manufacturer $manufacturer): RedirectResponse
    {
        $this->manufacturerService->updateManufacturer($manufacturer, $request->validated());

        return redirect()->route('manufacturers.index')->with('success', 'Дані виробника оновлено!');
    }

    public function destroy(Manufacturer $manufacturer): RedirectResponse
    {
        $this->manufacturerService->deleteManufacturer($manufacturer);

        return redirect()->route('manufacturers.index')->with('success', 'Виробника видалено!');
    }
}
