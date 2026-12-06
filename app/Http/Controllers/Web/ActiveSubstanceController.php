<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\ActiveSubstanceService;
use Illuminate\Http\JsonResponse;

class ActiveSubstanceController extends Controller
{
    public function __construct(
        private readonly ActiveSubstanceService $activeSubstanceService
    ) {}

    public function index(): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'data' => $this->activeSubstanceService->getAllWithMedicineCount(),
        ], 200);
    }
}
