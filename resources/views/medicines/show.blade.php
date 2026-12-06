@extends('layouts.app')

@section('title', $medicine->name)

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h2 class="h4 mb-0">{{ $medicine->name }} ({{ $medicine->dosage }})</h2>
        <a href="{{ route('medicines.index') }}" class="btn btn-secondary btn-sm">Назад до каталогу</a>
    </div>
    <div class="card-body">
        <dl class="row mb-0">
            <dt class="col-sm-3">ID</dt>
            <dd class="col-sm-9">{{ $medicine->id }}</dd>

            <dt class="col-sm-3">Категорія</dt>
            <dd class="col-sm-9">{{ $medicine->category->name ?? '—' }}</dd>

            <dt class="col-sm-3">Виробник</dt>
            <dd class="col-sm-9">{{ $medicine->manufacturer->name ?? '—' }} ({{ $medicine->manufacturer->country ?? '' }})</dd>

            <dt class="col-sm-3">Ціна</dt>
            <dd class="col-sm-9">{{ number_format((float) $medicine->price, 2, '.', ' ') }} грн</dd>

            <dt class="col-sm-3">Залишок на складі</dt>
            <dd class="col-sm-9">{{ $medicine->stock_quantity }} шт.</dd>

            <dt class="col-sm-3">Відпуск</dt>
            <dd class="col-sm-9">{{ $medicine->is_prescription ? 'Рецептурний препарат' : 'Безрецептурний препарат' }}</dd>

            <dt class="col-sm-3">Діючі речовини</dt>
            <dd class="col-sm-9">
                @forelse ($medicine->activeSubstances as $substance)
                    <span class="badge bg-primary">{{ $substance->name }} ({{ $substance->atc_code }})</span>
                @empty
                    <span class="text-muted">Не вказано</span>
                @endforelse
            </dd>
        </dl>
    </div>
    <div class="card-footer bg-white">
        <a href="{{ route('medicines.edit', $medicine) }}" class="btn btn-warning">Редагувати</a>
    </div>
</div>
@endsection