@extends('layouts.app')

@section('title', 'Головна — Електронна Аптека')

@section('content')
<div class="p-5 mb-4 bg-white rounded-3 shadow-sm border">
    <h1 class="display-5 fw-bold">Електронна система продажу ліків в аптеці</h1>
    <p class="col-md-9 fs-5 text-muted">
        Лабораторна робота №7: побудова користувацького інтерфейсу за підходом Server-Side Rendering (Blade), успадкування макетів, компоненти та форми з CSRF-захистом (Варіант 16).
    </p>
    <div class="d-flex flex-wrap gap-2 mt-4">
        <a href="{{ route('medicines.index') }}" class="btn btn-primary btn-lg">Каталог препаратів</a>
        <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary btn-lg">Категорії</a>
        <a href="{{ route('manufacturers.index') }}" class="btn btn-outline-secondary btn-lg">Виробники</a>
        <a href="{{ route('orders.index') }}" class="btn btn-outline-success btn-lg">Замовлення</a>
        <a href="{{ route('prescriptions.index') }}" class="btn btn-outline-dark btn-lg">Рецепти</a>
    </div>
</div>
@endsection