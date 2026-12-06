<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class OrderApiController extends Controller
{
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
        $orders = Order::with(['medicines:id,name,price', 'payment'])
            ->where('user_id', $request->user()->id)
            ->orderByDesc('id')
            ->paginate(10);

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
            new OA\Response(response: 200, description: 'Замовлення видалено'),
            new OA\Response(response: 403, description: 'Чуже замовлення'),
        ]
    )]
    public function destroy(Order $order): JsonResponse
    {
        $this->authorize('delete', $order);

        $order->delete();

        return response()->json(['message' => 'Замовлення видалено.'], 200);
    }
}
