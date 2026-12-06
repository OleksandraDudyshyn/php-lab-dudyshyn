<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Order\StoreOrderRequest;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class OrderController extends Controller
{
    public function __construct(
        private readonly OrderService $orderService
    ) {}

    public function index(): View
    {
        $orders = $this->orderService->getPaginatedList();

        return view('orders.index', compact('orders'));
    }

    public function create(): View
    {
        return view('orders.create', $this->orderService->getFormOptions());
    }

    public function store(StoreOrderRequest $request): RedirectResponse
    {
        $customerId = (int) ($request->validated('user_id') ?? $request->user()->id);

        $this->orderService->createOrder($customerId, $request->orderItems());

        return redirect()->route('orders.index')->with('success', 'Замовлення успішно оформлено!');
    }

    public function show(Order $order): View
    {
        $order = $this->orderService->loadDetails($order);

        return view('orders.show', compact('order'));
    }

    public function destroy(Order $order): RedirectResponse
    {
        $this->orderService->deleteOrder($order);

        return redirect()->route('orders.index')->with('success', 'Замовлення видалено!');
    }
}
