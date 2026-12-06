<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\ActiveSubstance;
use App\Models\Category;
use App\Models\Manufacturer;
use App\Models\Medicine;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class MedicineController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $medicines = Medicine::query()
            ->with([
                'category:id,name',
                'manufacturer:id,name,country',
                'activeSubstances:id,name,atc_code',
            ])
            ->orderByDesc('id')
            ->paginate(10);

        if ($request->wantsJson()) {
            return response()->json(['status' => 'success', 'data' => $medicines], 200);
        }

        return view('medicines.index', compact('medicines'));
    }

    public function create(): View
    {
        $categories = Category::orderBy('name')->get();
        $manufacturers = Manufacturer::orderBy('name')->get();
        $activeSubstances = ActiveSubstance::orderBy('name')->get();

        return view('medicines.create', compact('categories', 'manufacturers', 'activeSubstances'));
    }

    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $this->authorize('create', Medicine::class);
        $validated = $request->validate([
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'manufacturer_id' => ['required', 'integer', 'exists:manufacturers,id'],
            'name' => ['required', 'string', 'min:2', 'max:255'],
            'dosage' => ['required', 'string', 'max:100'],
            'price' => ['required', 'numeric', 'min:0.01'],
            'stock_quantity' => ['nullable', 'integer', 'min:0'],
            'is_prescription' => ['required', 'boolean'],
            'active_substances' => ['nullable', 'array'],
            'active_substances.*' => ['integer', 'exists:active_substances,id'],
        ]);

        $medicine = Medicine::create([
            'category_id' => $validated['category_id'],
            'manufacturer_id' => $validated['manufacturer_id'],
            'name' => $validated['name'],
            'dosage' => $validated['dosage'],
            'price' => (float) $validated['price'],
            'stock_quantity' => (int) ($validated['stock_quantity'] ?? 0),
            'is_prescription' => (bool) $validated['is_prescription'],
            'user_id' => auth()->id(),
        ]);

        if (! empty($validated['active_substances'])) {
            $medicine->activeSubstances()->sync($validated['active_substances']);
        }

        if ($request->wantsJson()) {
            $medicine->load(['category:id,name', 'manufacturer:id,name,country', 'activeSubstances:id,name,atc_code']);

            return response()->json(['status' => 'created', 'data' => $medicine], 201);
        }

        return redirect()->route('medicines.index')
            ->with('success', 'Лікарський засіб успішно створено!');
    }

    public function show(Request $request, Medicine $medicine): View|JsonResponse
    {
        $medicine->load(['category', 'manufacturer', 'activeSubstances']);

        if ($request->wantsJson()) {
            return response()->json(['status' => 'success', 'data' => $medicine], 200);
        }

        return view('medicines.show', compact('medicine'));
    }

    public function edit(Medicine $medicine): View
    {
        $this->authorize('update', $medicine);
        $categories = Category::orderBy('name')->get();
        $manufacturers = Manufacturer::orderBy('name')->get();
        $activeSubstances = ActiveSubstance::orderBy('name')->get();
        $medicine->load('activeSubstances');

        return view('medicines.edit', compact('medicine', 'categories', 'manufacturers', 'activeSubstances'));
    }

    public function update(Request $request, Medicine $medicine): RedirectResponse|JsonResponse
    {
        $this->authorize('update', $medicine);
        $validated = $request->validate([
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'manufacturer_id' => ['required', 'integer', 'exists:manufacturers,id'],
            'name' => ['required', 'string', 'min:2', 'max:255'],
            'dosage' => ['required', 'string', 'max:100'],
            'price' => ['required', 'numeric', 'min:0.01'],
            'stock_quantity' => ['nullable', 'integer', 'min:0'],
            'is_prescription' => ['required', 'boolean'],
            'active_substances' => ['nullable', 'array'],
            'active_substances.*' => ['integer', 'exists:active_substances,id'],
        ]);

        $medicine->update([
            'category_id' => $validated['category_id'],
            'manufacturer_id' => $validated['manufacturer_id'],
            'name' => $validated['name'],
            'dosage' => $validated['dosage'],
            'price' => (float) $validated['price'],
            'stock_quantity' => (int) ($validated['stock_quantity'] ?? 0),
            'is_prescription' => (bool) $validated['is_prescription'],
        ]);

        $medicine->activeSubstances()->sync($validated['active_substances'] ?? []);

        if ($request->wantsJson()) {
            return response()->json(['status' => 'updated', 'data' => $medicine], 200);
        }

        return redirect()->route('medicines.index')
            ->with('success', 'Лікарський засіб успішно оновлено!');
    }

    public function destroy(Request $request, Medicine $medicine): RedirectResponse|JsonResponse
    {
        $this->authorize('delete', $medicine);
        $medicine->delete();

        if ($request->wantsJson()) {
            return response()->json(['status' => 'deleted'], 200);
        }

        return redirect()->route('medicines.index')
            ->with('success', 'Лікарський засіб успішно видалено!');
    }
}
