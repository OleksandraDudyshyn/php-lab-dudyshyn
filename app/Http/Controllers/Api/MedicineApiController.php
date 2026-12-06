<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\MedicineResource;
use App\Models\Medicine;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use OpenApi\Attributes as OA;

class MedicineApiController extends Controller
{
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
        $medicines = Medicine::with(['category', 'manufacturer', 'activeSubstances'])
            ->orderByDesc('id')
            ->paginate(10);

        return MedicineResource::collection($medicines);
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
        $medicine->load(['category', 'manufacturer', 'activeSubstances']);

        return new MedicineResource($medicine);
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
    public function store(Request $request): JsonResponse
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
            'user_id' => $request->user()->id,
            'category_id' => $validated['category_id'],
            'manufacturer_id' => $validated['manufacturer_id'],
            'name' => $validated['name'],
            'dosage' => $validated['dosage'],
            'price' => (float) $validated['price'],
            'stock_quantity' => (int) ($validated['stock_quantity'] ?? 0),
            'is_prescription' => (bool) $validated['is_prescription'],
        ]);

        if (! empty($validated['active_substances'])) {
            $medicine->activeSubstances()->sync($validated['active_substances']);
        }

        $medicine->load(['category', 'manufacturer', 'activeSubstances']);

        return (new MedicineResource($medicine))->response()->setStatusCode(201);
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
    public function update(Request $request, Medicine $medicine): MedicineResource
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
            'stock_quantity' => (int) ($validated['stock_quantity'] ?? $medicine->stock_quantity),
            'is_prescription' => (bool) $validated['is_prescription'],
        ]);

        if (array_key_exists('active_substances', $validated)) {
            $medicine->activeSubstances()->sync($validated['active_substances'] ?? []);
        }

        $medicine->load(['category', 'manufacturer', 'activeSubstances']);

        return new MedicineResource($medicine);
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

        $medicine->delete();

        return response()->json(['message' => 'Лікарський засіб успішно видалено.'], 200);
    }
}
