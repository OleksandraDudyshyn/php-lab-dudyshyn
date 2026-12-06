<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\ActiveSubstanceService;
use App\Services\CategoryService;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

class CatalogApiController extends Controller
{
    public function __construct(
        private readonly CategoryService $categoryService,
        private readonly ActiveSubstanceService $activeSubstanceService
    ) {}

    #[OA\Get(
        path: '/categories',
        summary: 'Довідник категорій лікарських засобів',
        tags: ['Catalog'],
        responses: [new OA\Response(response: 200, description: 'Список категорій')]
    )]
    public function categories(): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'data' => $this->categoryService->getAllWithMedicineCount(),
        ], 200);
    }

    #[OA\Get(
        path: '/active-substances',
        summary: 'Довідник діючих речовин',
        tags: ['Catalog'],
        responses: [new OA\Response(response: 200, description: 'Список діючих речовин')]
    )]
    public function activeSubstances(): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'data' => $this->activeSubstanceService->getAllWithMedicineCount(),
        ], 200);
    }
}
