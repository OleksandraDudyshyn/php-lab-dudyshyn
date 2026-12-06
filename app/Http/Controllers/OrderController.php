<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Medicine;
use App\Models\Order;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $orders = Order::with(['user:id,name,email', 'medicines:id,name,price', 'payment'])
            ->orderByDesc('id')
            ->paginate(10);

        if ($request->wantsJson()) {
            return response()->json(['status' => 'success', 'data' => $orders], 200);
        }

        return view('orders.index', compact('orders'));
    }

    public function create(): View
    {
        $users = User::orderBy('name')->get();
        $medicines = Medicine::orderBy('name')->get();

        return view('orders.create', compact('users', 'medicines'));
    }

    public function store(Request $request): RedirectResponse|JsonResponse
    {
        if ($request->wantsJson()) {
            $validated = $request->validate([
                'user_id' => ['required', 'integer', 'exists:users,id'],
                'items' => ['required', 'array', 'min:1'],
                'items.*.medicine_id' => ['required', 'integer', 'exists:medicines,id'],
                'items.*.quantity' => ['required', 'integer', 'min:1'],
            ]);

            $order = Order::create([
                'user_id' => $validated['user_id'],
                'order_number' => 'ORD-'.now()->format('YmdHis'),
                'total_amount' => 0,
                'status' => 'pending',
            ]);

            $syncData = [];
            $total = 0.0;
            foreach ($validated['items'] as $item) {
                $medicine = Medicine::findOrFail((int) $item['medicine_id']);
                $qty = (int) $item['quantity'];
                $syncData[$medicine->id] = ['quantity' => $qty, 'unit_price' => $medicine->price];
                $total += $medicine->price * $qty;
            }
            $order->medicines()->sync($syncData);
            $order->update(['total_amount' => round($total, 2)]);

            return response()->json(['status' => 'created', 'data' => $order->load(['user', 'medicines', 'payment'])], 201);
        }

        $validated = $request->validate([
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'medicine_ids' => ['required', 'array', 'min:1'],
            'medicine_ids.*' => ['integer', 'exists:medicines,id'],
        ]);

        $order = Order::create([
            'user_id' => $validated['user_id'],
            'order_number' => 'ORD-'.now()->format('YmdHis'),
            'total_amount' => 0,
            'status' => 'pending',
        ]);

        $syncData = [];
        $total = 0.0;
        foreach ($validated['medicine_ids'] as $medId) {
            $medicine = Medicine::findOrFail((int) $medId);
            $syncData[$medicine->id] = ['quantity' => 1, 'unit_price' => $medicine->price];
            $total += $medicine->price;
        }
        $order->medicines()->sync($syncData);
        $order->update(['total_amount' => round($total, 2)]);

        return redirect()->route('orders.index')->with('success', 'Замовлення успішно оформлено!');
    }

    public function show(Request $request, Order $order): View|JsonResponse
    {
        $order->load(['user:id,name,email', 'medicines', 'payment']);

        if ($request->wantsJson()) {
            return response()->json(['status' => 'success', 'data' => $order], 200);
        }

        return view('orders.show', compact('order'));
    }

    public function destroy(Order $order): RedirectResponse
    {
        $order->delete();

        return redirect()->route('orders.index')->with('success', 'Замовлення видалено!');
    }
}
