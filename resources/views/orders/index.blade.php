@extends('layouts.app')
@section('title', 'Замовлення')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Замовлення клієнтів</h1>
    <a href="{{ route('orders.create') }}" class="btn btn-primary">Оформити замовлення</a>
</div>
<table class="table table-bordered table-striped bg-white">
    <thead class="table-dark"><tr><th>Номер</th><th>Покупець</th><th>Препарати (M:M)</th><th>Сума</th><th>Статус</th><th>Дії</th></tr></thead>
    <tbody>
        @forelse ($orders as $order)
            <tr>
                <td>{{ $order->order_number }}</td>
                <td>{{ $order->user->name ?? '—' }}</td>
                <td>
                    @foreach ($order->medicines as $med)
                        <span class="badge bg-secondary">{{ $med->name }} ×{{ $med->pivot->quantity }}</span>
                    @endforeach
                </td>
                <td>{{ number_format((float) $order->total_amount, 2) }} грн</td>
                <td><span class="badge bg-info text-dark">{{ $order->status }}</span></td>
                <td>
                    <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-info text-white">Деталі</a>
                    <form action="{{ route('orders.destroy', $order) }}" method="POST" class="d-inline" onsubmit="return confirm('Видалити замовлення?');">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger">Видалити</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-center">Замовлень немає.</td></tr>
        @endforelse
    </tbody>
</table>
{{ $orders->links('pagination::bootstrap-5') }}
@endsection