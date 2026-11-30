<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMedicineRequest;
use App\Http\Resources\MedicineResource;
use App\Models\Medicine;
use App\Services\MedicineService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Gate;

class MedicineApiController extends Controller
{
    public function __construct(
        private readonly MedicineService $medicineService
    ) {}

    public function index(): JsonResponse
    {
        $medicines = $this->medicineService->getPaginatedCatalog(15);

        return MedicineResource::collection($medicines)->response();
    }

    public function store(StoreMedicineRequest $request): JsonResponse
    {
        $medicine = $this->medicineService->createMedicine($request->validated());

        return (new MedicineResource($medicine))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Medicine $medicine): MedicineResource
    {
        $medicine->load(['category:id,name', 'manufacturer:id,name,country', 'activeSubstances:id,name,atc_code']);

        return new MedicineResource($medicine);
    }

    public function update(StoreMedicineRequest $request, Medicine $medicine): MedicineResource
    {
        Gate::authorize('update', $medicine);

        $updated = $this->medicineService->updateMedicine($medicine, $request->validated());

        return new MedicineResource($updated);
    }

    public function destroy(Medicine $medicine): JsonResponse
    {
        Gate::authorize('delete', $medicine);

        $this->medicineService->deleteMedicine($medicine);

        return response()->json(['status' => 'deleted'], 200);
    }
}
