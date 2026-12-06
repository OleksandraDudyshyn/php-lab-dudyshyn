<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Medicine\StoreMedicineRequest;
use App\Http\Requests\Medicine\UpdateMedicineRequest;
use App\Http\Resources\MedicineResource;
use App\Models\Medicine;
use App\Services\MedicineService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use OpenApi\Attributes as OA;

class MedicineApiController extends Controller
{
    public function __construct(
        private readonly MedicineService $medicineService
    ) {}

    #[OA\Get(
        path: '/medicines',
        summary: 'Отримати список лікарських засобів із пагінацією',
        tags: ['Medicines'],
        responses: [
            new OA\Response(response: 200, description: 'Успішне отримання каталогу'),
        ]
    )]
    public function index(): AnonymousResourceCollection
    {
        $medicines = $this->medicineService->getPaginatedList();

        return MedicineResource::collection($medicines);
    }

    #[OA\Post(
        path: '/medicines',
        summary: 'Створити новий лікарський засіб',
        security: [['bearerAuth' => []]],
        tags: ['Medicines'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['category_id', 'manufacturer_id', 'name', 'dosage', 'price', 'is_prescription'],
                properties: [
                    new OA\Property(property: 'category_id', type: 'integer', example: 1),
                    new OA\Property(property: 'manufacturer_id', type: 'integer', example: 1),
                    new OA\Property(property: 'name', type: 'string', example: 'Нурофєн Експрес'),
                    new OA\Property(property: 'dosage', type: 'string', example: '400 мг'),
                    new OA\Property(property: 'price', type: 'number', format: 'float', example: 175.50),
                    new OA\Property(property: 'stock_quantity', type: 'integer', example: 35),
                    new OA\Property(property: 'is_prescription', type: 'boolean', example: false),
                    new OA\Property(property: 'active_substances', type: 'array', items: new OA\Items(type: 'integer'), example: [1, 2]),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Препарат успішно створено'),
            new OA\Response(response: 401, description: 'Неавторизований доступ (відсутній Bearer-токен)'),
            new OA\Response(response: 422, description: 'Помилка валідації вхідних даних'),
        ]
    )]
    public function store(StoreMedicineRequest $request): JsonResponse
    {
        $this->authorize('create', Medicine::class);

        $medicine = $this->medicineService->createMedicine(
            $request->validated(),
            $request->user()
        );

        return (new MedicineResource($medicine))
            ->response()
            ->setStatusCode(201);
    }

    #[OA\Get(
        path: '/medicines/{id}',
        summary: 'Отримати детальну інформацію про препарат за ID',
        tags: ['Medicines'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Успішне отримання препарату'),
            new OA\Response(response: 404, description: 'Препарат не знайдено'),
        ]
    )]
    public function show(Medicine $medicine): MedicineResource
    {
        return new MedicineResource($this->medicineService->loadDetails($medicine));
    }

    #[OA\Put(
        path: '/medicines/{id}',
        summary: 'Оновити препарат (лише для власника запису)',
        security: [['bearerAuth' => []]],
        tags: ['Medicines'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['category_id', 'manufacturer_id', 'name', 'dosage', 'price', 'is_prescription'],
                properties: [
                    new OA\Property(property: 'category_id', type: 'integer', example: 1),
                    new OA\Property(property: 'manufacturer_id', type: 'integer', example: 1),
                    new OA\Property(property: 'name', type: 'string', example: 'Нурофєн Форте'),
                    new OA\Property(property: 'dosage', type: 'string', example: '400 мг'),
                    new OA\Property(property: 'price', type: 'number', format: 'float', example: 190.00),
                    new OA\Property(property: 'stock_quantity', type: 'integer', example: 20),
                    new OA\Property(property: 'is_prescription', type: 'boolean', example: false),
                    new OA\Property(property: 'active_substances', type: 'array', items: new OA\Items(type: 'integer'), example: [1]),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Препарат успішно оновлено'),
            new OA\Response(response: 401, description: 'Неавторизований доступ'),
            new OA\Response(response: 403, description: 'Доступ заборонено (не власник запису)'),
            new OA\Response(response: 404, description: 'Препарат не знайдено'),
        ]
    )]
    public function update(UpdateMedicineRequest $request, Medicine $medicine): MedicineResource
    {
        $this->authorize('update', $medicine);

        $updatedMedicine = $this->medicineService->updateMedicine($medicine, $request->validated());

        return new MedicineResource($updatedMedicine);
    }

    #[OA\Delete(
        path: '/medicines/{id}',
        summary: 'Видалити препарат (лише для власника запису)',
        security: [['bearerAuth' => []]],
        tags: ['Medicines'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Препарат успішно видалено'),
            new OA\Response(response: 401, description: 'Неавторизований доступ'),
            new OA\Response(response: 403, description: 'Доступ заборонено (не власник запису)'),
            new OA\Response(response: 404, description: 'Препарат не знайдено'),
        ]
    )]
    public function destroy(Medicine $medicine): JsonResponse
    {
        $this->authorize('delete', $medicine);

        $this->medicineService->deleteMedicine($medicine);

        return response()->json(['message' => 'Лікарський засіб успішно видалено.'], 200);
    }
}
