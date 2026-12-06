<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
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
        $orders = $this->orderService->getUserOrders($request->user()->id, 10);

        return response()->json(['status' => 'success', 'data' => $orders], 200);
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
            new OA\Response(response: 204, description: 'Замовлення видалено'),
            new OA\Response(response: 403, description: 'Чуже замовлення'),
        ]
    )]
    public function destroy(Order $order): JsonResponse
    {
        $this->authorize('delete', $order);

        $this->orderService->deleteOrder($order);

        return response()->json(null, 204);
    }
}