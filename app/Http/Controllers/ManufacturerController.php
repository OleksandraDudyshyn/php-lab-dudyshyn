<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Manufacturer;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ManufacturerController extends Controller
{
    public function index(): View
    {
        $manufacturers = Manufacturer::orderByDesc('id')->get();

        return view('manufacturers.index', compact('manufacturers'));
    }

    public function create(): View
    {
        return view('manufacturers.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:255', 'unique:manufacturers,name'],
            'country' => ['required', 'string', 'max:150'],
            'license_code' => ['required', 'string', 'max:100', 'unique:manufacturers,license_code'],
        ]);

        Manufacturer::create($validated);

        return redirect()->route('manufacturers.index')->with('success', 'Виробника успішно додано!');
    }

    public function edit(Manufacturer $manufacturer): View
    {
        return view('manufacturers.edit', compact('manufacturer'));
    }

    public function update(Request $request, Manufacturer $manufacturer): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:255', Rule::unique('manufacturers', 'name')->ignore($manufacturer->id)],
            'country' => ['required', 'string', 'max:150'],
            'license_code' => ['required', 'string', 'max:100', Rule::unique('manufacturers', 'license_code')->ignore($manufacturer->id)],
        ]);

        $manufacturer->update($validated);

        return redirect()->route('manufacturers.index')->with('success', 'Дані виробника оновлено!');
    }

    public function destroy(Manufacturer $manufacturer): RedirectResponse
    {
        $manufacturer->delete();

        return redirect()->route('manufacturers.index')->with('success', 'Виробника видалено!');
    }
}
