<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Order\StoreOrderRequest;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class OrderApiController extends Controller
{
    public function __construct(
        private readonly OrderService $orderService
    ) {}

    #[OA\Get(
        path: '/orders',
        summary: 'Отримати замовлення поточного авторизованого користувача',
        security: [['bearerAuth' => []]],
        tags: ['Orders'],
        responses: [
            new OA\Response(response: 200, description: 'Список замовлень користувача'),
            new OA\Response(response: 401, description: 'Неавторизований доступ'),
        ]
    )]
    public function index(Request $request): JsonResponse
    {
        $orders = $this->orderService->getUserOrders($request->user());

        return response()->json(['status' => 'success', 'data' => $orders], 200);
    }

    #[OA\Post(
        path: '/orders',
        summary: 'Оформити нове замовлення від імені поточного користувача',
        security: [['bearerAuth' => []]],
        tags: ['Orders'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['items'],
                properties: [
                    new OA\Property(
                        property: 'items',
                        type: 'array',
                        items: new OA\Items(
                            properties: [
                                new OA\Property(property: 'medicine_id', type: 'integer', example: 1),
                                new OA\Property(property: 'quantity', type: 'integer', example: 2),
                            ]
                        )
                    ),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Замовлення оформлено'),
            new OA\Response(response: 401, description: 'Неавторизований доступ'),
            new OA\Response(response: 422, description: 'Помилка валідації'),
        ]
    )]
    public function store(StoreOrderRequest $request): JsonResponse
    {
        $this->authorize('create', Order::class);

        // В API замовлення завжди оформлюється від імені власника токена (захист від IDOR)
        $order = $this->orderService->createOrder($request->user()->id, $request->orderItems());

        return response()->json(['status' => 'created', 'data' => $order], 201);
    }

    #[OA\Get(
        path: '/orders/{id}',
        summary: 'Переглянути власне замовлення',
        security: [['bearerAuth' => []]],
        tags: ['Orders'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Деталі замовлення'),
            new OA\Response(response: 403, description: 'Чуже замовлення'),
        ]
    )]
    public function show(Order $order): JsonResponse
    {
        $this->authorize('view', $order);

        return response()->json(['status' => 'success', 'data' => $this->orderService->loadDetails($order)], 200);
    }

    #[OA\Delete(
        path: '/orders/{id}',
        summary: 'Видалити власне замовлення',
        security: [['bearerAuth' => []]],
        tags: ['Orders'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Замовлення видалено'),
            new OA\Response(response: 403, description: 'Чуже замовлення'),
        ]
    )]
    public function destroy(Order $order): JsonResponse
    {
        $this->authorize('delete', $order);

        $this->orderService->deleteOrder($order);

        return response()->json(['message' => 'Замовлення видалено.'], 200);
    }
}
