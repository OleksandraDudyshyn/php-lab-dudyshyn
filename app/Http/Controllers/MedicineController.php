<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StoreMedicineRequest;
use App\Models\Medicine;
use App\Services\MedicineService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class MedicineController extends Controller
{
    public function __construct(
        private readonly MedicineService $medicineService
    ) {}

    public function index(Request $request): JsonResponse|View
    {
        $medicines = $this->medicineService->getPaginatedCatalog(15);

        if ($request->wantsJson()) {
            return response()->json([
                'status' => 'success',
                'data' => $medicines,
            ], 200);
        }

        return view('medicines.index', compact('medicines'));
    }

    public function create(): JsonResponse
    {
        Gate::authorize('create', Medicine::class);

        return response()->json(['status' => 'authorized'], 200);
    }

    public function store(StoreMedicineRequest $request): JsonResponse
    {
        $medicine = $this->medicineService->createMedicine($request->validated());

        return response()->json([
            'status' => 'created',
            'data' => $medicine,
        ], 201);
    }

    public function show(Medicine $medicine): JsonResponse
    {
        $medicine->load(['category', 'manufacturer', 'activeSubstances']);

        return response()->json([
            'status' => 'success',
            'data' => $medicine,
        ], 200);
    }

    public function edit(Medicine $medicine): JsonResponse
    {
        Gate::authorize('update', $medicine);

        return response()->json(['status' => 'authorized', 'data' => $medicine], 200);
    }

    public function update(StoreMedicineRequest $request, Medicine $medicine): JsonResponse
    {
        Gate::authorize('update', $medicine);

        $updated = $this->medicineService->updateMedicine($medicine, $request->validated());

        return response()->json([
            'status' => 'updated',
            'data' => $updated,
        ], 200);
    }

    public function destroy(Medicine $medicine): JsonResponse
    {
        Gate::authorize('delete', $medicine);

        $this->medicineService->deleteMedicine($medicine);

        return response()->json([
            'status' => 'deleted',
        ], 200);
    }
}
