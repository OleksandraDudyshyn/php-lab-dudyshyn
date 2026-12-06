<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Medicine\StoreMedicineRequest;
use App\Http\Requests\Medicine\UpdateMedicineRequest;
use App\Models\ActiveSubstance;
use App\Models\Category;
use App\Models\Manufacturer;
use App\Models\Medicine;
use App\Services\MedicineService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class MedicineController extends Controller
{
    public function __construct(
        private readonly MedicineService $medicineService
    ) {}

    public function index(Request $request): View|JsonResponse
    {
        $medicines =$this->medicineService->getPaginatedList(10);

        if ($request->wantsJson()) {
            return response()->json(['status' => 'success', 'data' => $medicines], 200);
        }

        return view('medicines.index', compact('medicines'));
    }

    public function create(): View
    {
        $categories = Category::orderBy('name')->get();
        $manufacturers = Manufacturer::orderBy('name')->get();$activeSubstances = ActiveSubstance::orderBy('name')->get();

        return view('medicines.create', compact('categories', 'manufacturers', 'activeSubstances'));
    }

    public function store(StoreMedicineRequest $request): RedirectResponse|JsonResponse
    {
        $this->authorize('create', Medicine::class);

        $medicine =$this->medicineService->createMedicine(
            $request->validated(),$request->user()
        );

        if ($request->wantsJson()) {
            return response()->json(['status' => 'created', 'data' => $medicine], 201);
        }

        return redirect()->route('medicines.index')
            ->with('success', 'Лікарський засіб успішно створено!');
    }

    public function show(Request $request, Medicine$medicine): View|JsonResponse
    {
        $medicine->load(['category', 'manufacturer', 'activeSubstances']);

        if ($request->wantsJson()) {
            return response()->json(['status' => 'success', 'data' => $medicine], 200);
        }

        return view('medicines.show', compact('medicine'));
    }

    public function edit(Medicine $medicine): View
    {
        $this->authorize('update',$medicine);

        $categories = Category::orderBy('name')->get();$manufacturers = Manufacturer::orderBy('name')->get();
        $activeSubstances = ActiveSubstance::orderBy('name')->get();$medicine->load('activeSubstances');

        return view('medicines.edit', compact('medicine', 'categories', 'manufacturers', 'activeSubstances'));
    }

    public function update(UpdateMedicineRequest $request, Medicine$medicine): RedirectResponse|JsonResponse
    {
        $this->authorize('update',$medicine);

        $updated =$this->medicineService->updateMedicine($medicine,$request->validated());

        if ($request->wantsJson()) {
            return response()->json(['status' => 'updated', 'data' => $updated], 200);
        }

        return redirect()->route('medicines.index')
            ->with('success', 'Лікарський засіб успішно оновлено!');
    }

    public function destroy(Request $request, Medicine$medicine): RedirectResponse|JsonResponse
    {
        $this->authorize('delete',$medicine);

        $this->medicineService->deleteMedicine($medicine);

        if ($request->wantsJson()) {
            return response()->json(['status' => 'deleted'], 200);
        }

        return redirect()->route('medicines.index')
            ->with('success', 'Лікарський засіб успішно видалено!');
    }
}