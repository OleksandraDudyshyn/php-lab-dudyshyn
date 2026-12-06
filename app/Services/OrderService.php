<?php

declare(strict_types=1);

namespace App\Services;

use App\Jobs\SendOrderCreatedNotificationJob;
use App\Models\Medicine;
use App\Models\Order;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use InvalidArgumentException;

class OrderService
{
    private const RELATIONS = ['user:id,name,email', 'medicines:id,name,price', 'payment'];

    public function getPaginatedList(int $perPage = 10): LengthAwarePaginator
    {
        return Order::with(self::RELATIONS)
            ->orderByDesc('id')
            ->paginate($perPage);
    }

    public function getUserOrders(User $user, int $perPage = 10): LengthAwarePaginator
    {
        return Order::with(['medicines:id,name,price', 'payment'])
            ->where('user_id', $user->id)
            ->orderByDesc('id')
            ->paginate($perPage);
    }

    public function loadDetails(Order $order): Order
    {
        return $order->load(['user:id,name,email', 'medicines', 'payment']);
    }

    /**
     * @return array{users: mixed, medicines: mixed}
     */
    public function getFormOptions(): array
    {
        return [
            'users' => User::orderBy('name')->get(),
            'medicines' => Medicine::orderBy('name')->get(),
        ];
    }

    /**
     * @param  array<int, int>  $items  [medicine_id => quantity]
     */
    public function createOrder(int $customerId, array $items): Order
    {
        $order = DB::transaction(function () use ($customerId, $items): Order {
            $medicines = Medicine::whereIn('id', array_keys($items))->get()->keyBy('id');

            $syncData = [];
            $lines = [];

            foreach ($items as $medicineId => $quantity) {
                $medicine = $medicines->get($medicineId);

                if ($medicine === null) {
                    throw (new ModelNotFoundException)->setModel(Medicine::class, [$medicineId]);
                }

                $syncData[$medicine->id] = ['quantity' => $quantity, 'unit_price' => $medicine->price];
                $lines[] = ['unit_price' => (float) $medicine->price, 'quantity' => $quantity];
            }

            $order = Order::create([
                'user_id' => $customerId,
                'order_number' => $this->generateOrderNumber(),
                'total_amount' => $this->calculateTotal($lines),
                'status' => 'pending',
            ]);

            $order->medicines()->sync($syncData);

            return $order->load(self::RELATIONS);
        });

        SendOrderCreatedNotificationJob::dispatch($order);

        return $order;
    }

    public function deleteOrder(Order $order): void
    {
        DB::transaction(function () use ($order): void {
            $order->medicines()->detach();
            $order->delete();
        });
    }

    /**
     * Чистий бізнес-метод розрахунку суми замовлення (тестується Unit-тестом).
     *
     * @param  array<int, array{unit_price: float, quantity: int}>  $lines
     */
    public function calculateTotal(array $lines): float
    {
        $total = 0.0;

        foreach ($lines as $line) {
            if ($line['quantity'] < 1) {
                throw new InvalidArgumentException('Кількість товару має бути не меншою за 1.');
            }

            if ($line['unit_price'] < 0) {
                throw new InvalidArgumentException('Ціна товару не може бути від’ємною.');
            }

            $total += $line['unit_price'] * $line['quantity'];
        }

        return round($total, 2);
    }

    private function generateOrderNumber(): string
    {
        return 'ORD-'.now()->format('YmdHis').'-'.Str::upper(Str::random(4));
    }
}
