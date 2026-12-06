<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Medicine;
use App\Models\Order;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class OrderService
{
    public function getPaginatedList(int $perPage = 10): LengthAwarePaginator
    {
        return Order::with(['user:id,name,email', 'medicines:id,name,price', 'payment'])
            ->orderByDesc('id')
            ->paginate($perPage);
    }

    public function getUserOrders(int $userId, int$perPage = 10): LengthAwarePaginator
    {
        return Order::with(['medicines:id,name,price', 'payment'])
            ->where('user_id', $userId)
            ->orderByDesc('id')
            ->paginate($perPage);
    }

    public function createOrder(array $data): Order
    {
        return DB::transaction(function () use ($data): Order {$order = Order::create([
                'user_id' => $data['user_id'],
                'order_number' => 'ORD-'.now()->format('YmdHis').'-'.random_int(10, 99),
                'total_amount' => 0,
                'status' => 'pending',
            ]);

            $syncData = [];$total = 0.0;

            if (! empty($data['items'])) {
                foreach ($data['items'] as $item) {$medicine = Medicine::findOrFail((int) $item['medicine_id']);$qty = (int) $item['quantity'];$syncData[$medicine->id] = ['quantity' =>$qty, 'unit_price' => $medicine->price];$total += $medicine->price * $qty;
                }
            } elseif (! empty($data['medicine_ids'])) {
                foreach ($data['medicine_ids'] as $medId) {$medicine = Medicine::findOrFail((int) $medId);$syncData[$medicine->id] = ['quantity' => 1, 'unit_price' =>$medicine->price];
                    $total +=$medicine->price;
                }
            }

            $order->medicines()->sync($syncData);
            $order->update(['total_amount' => round($total, 2)]);

            return $order->load(['user:id,name,email', 'medicines:id,name,price', 'payment']);
        });
    }

    public function deleteOrder(Order $order): void
    {
        DB::transaction(function () use ($order): void {
            $order->medicines()->detach();$order->delete();
        });
    }
}