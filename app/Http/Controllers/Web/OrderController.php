<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Order\StoreOrderRequest;
use App\Models\Medicine;
use App\Models\Order;
use App\Models\User;
use App\Services\OrderService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function __construct(
        private readonly OrderService $orderService
    ) {}

    public function index(Request $request): View|JsonResponse
    {
        $orders = $this->orderService->getPaginatedList(10);

        if ($request->wantsJson()) {
            return response()->json(['status' => 'success', 'data' => $orders], 200);
        }

        return view('orders.index', compact('orders'));
    }

    public function create(): View
    {
        $users = User::orderBy('name')->get();$medicines = Medicine::orderBy('name')->get();

        return view('orders.create', compact('users', 'medicines'));
    }

    public function store(StoreOrderRequest $request): RedirectResponse|JsonResponse
    {
        $order = $this->orderService->createOrder($request->validated());

        if ($request->wantsJson()) {
            return response()->json(['status' => 'created', 'data' => $order], 201);
        }

        return redirect()->route('orders.index')->with('success', 'Замовлення успішно оформлено!');
    }

    public function show(Request $request, Order$order): View|JsonResponse
    {
        $order->load(['user:id,name,email', 'medicines', 'payment']);

        if ($request->wantsJson()) {
            return response()->json(['status' => 'success', 'data' => $order], 200);
        }

        return view('orders.show', compact('order'));
    }

    public function destroy(Order $order): RedirectResponse
    {
        $this->orderService->deleteOrder($order);

        return redirect()->route('orders.index')->with('success', 'Замовлення видалено!');
    }
}