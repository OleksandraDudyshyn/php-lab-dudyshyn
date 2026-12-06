<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Medicine\StoreMedicineRequest;
use App\Http\Requests\Medicine\UpdateMedicineRequest;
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
        $medicines = $this->medicineService->getPaginatedList();

        if ($request->wantsJson()) {
            return response()->json(['status' => 'success', 'data' => $medicines], 200);
        }

        return view('medicines.index', compact('medicines'));
    }

    public function create(): View
    {
        $this->authorize('create', Medicine::class);

        return view('medicines.create', $this->medicineService->getFormOptions());
    }

    public function store(StoreMedicineRequest $request): RedirectResponse|JsonResponse
    {
        $this->authorize('create', Medicine::class);

        $medicine = $this->medicineService->createMedicine($request->validated(), $request->user());

        if ($request->wantsJson()) {
            return response()->json(['status' => 'created', 'data' => $medicine], 201);
        }

        return redirect()->route('medicines.index')
            ->with('success', 'Лікарський засіб успішно створено!');
    }

    public function show(Request $request, Medicine $medicine): View|JsonResponse
    {
        $medicine = $this->medicineService->loadDetails($medicine);

        if ($request->wantsJson()) {
            return response()->json(['status' => 'success', 'data' => $medicine], 200);
        }

        return view('medicines.show', compact('medicine'));
    }

    public function edit(Medicine $medicine): View
    {
        $this->authorize('update', $medicine);

        $medicine->load('activeSubstances');

        return view('medicines.edit', [
            'medicine' => $medicine,
            ...$this->medicineService->getFormOptions(),
        ]);
    }

    public function update(UpdateMedicineRequest $request, Medicine $medicine): RedirectResponse
    {
        $this->authorize('update', $medicine);

        $this->medicineService->updateMedicine($medicine, $request->validated());

        return redirect()->route('medicines.index')
            ->with('success', 'Лікарський засіб успішно оновлено!');
    }

    public function destroy(Medicine $medicine): RedirectResponse
    {
        $this->authorize('delete', $medicine);

        $this->medicineService->deleteMedicine($medicine);

        return redirect()->route('medicines.index')
            ->with('success', 'Лікарський засіб успішно видалено!');
    }
}
