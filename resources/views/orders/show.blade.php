@extends('layouts.app')
@section('title', $order->order_number)
@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between">
        <h2 class="h4 mb-0">Замовлення {{ $order->order_number }}</h2>
        <a href="{{ route('orders.index') }}" class="btn btn-secondary btn-sm">Назад</a>
    </div>
    <div class="card-body">
        <p><strong>Покупець:</strong> {{ $order->user->name }} ({{ $order->user->email }})</p>
        <p><strong>Загальна сума:</strong> {{ number_format((float) $order->total_amount, 2) }} грн | <strong>Оплата (1:1):</strong> {{ $order->payment->transaction_status ?? 'Очікує оплати' }}</p>
        <ul>
            @foreach ($order->medicines as $med)
                <li>{{ $med->name }} — {{ $med->pivot->quantity }} шт. × {{ $med->pivot->unit_price }} грн</li>
            @endforeach
        </ul>
    </div>
</div>
@endsection