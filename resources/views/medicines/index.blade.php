@extends('layouts.app')

@section('title', 'Каталог препаратів')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Каталог лікарських засобів</h1>
    <a href="{{ route('medicines.create') }}" class="btn btn-primary">Додати препарат</a>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover mb-0 align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Назва та дозування</th>
                    <th>Категорія (1:M)</th>
                    <th>Виробник (1:M)</th>
                    <th>Діючі речовини (M:M)</th>
                    <th>Ціна</th>
                    <th>Рецепт</th>
                    <th>Дії</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($medicines as $medicine)
                    <tr>
                        <td>{{ $medicine->id }}</td>
                        <td>
                            <strong>{{ $medicine->name }}</strong>
                            <div class="text-muted small">{{ $medicine->dosage }} • залишок: {{ $medicine->stock_quantity }} шт.</div>
                        </td>
                        <td>{{ $medicine->category->name ?? 'Немає' }}</td>
                        <td>{{ $medicine->manufacturer->name ?? 'Немає' }}</td>
                        <td>
                            @forelse ($medicine->activeSubstances as $substance)
                                <span class="badge bg-secondary">{{ $substance->name }}</span>
                            @empty
                                <span class="text-muted small">—</span>
                            @endforelse
                        </td>
                        <td>{{ number_format((float) $medicine->price, 2, '.', ' ') }} грн</td>
                        <td>
                            @if ($medicine->is_prescription)
                                <span class="badge bg-danger">За рецептом</span>
                            @else
                                <span class="badge bg-success">Без рецепта</span>
                            @endif
                        </td>
                        <td class="text-nowrap">
                            <a href="{{ route('medicines.show', $medicine) }}" class="btn btn-sm btn-info text-white">Перегляд</a>
                            @can('update', $medicine)
                                <a href="{{ route('medicines.edit', $medicine) }}" class="btn btn-sm btn-warning">Редаг.</a>
                            @endcan
                            @can('delete', $medicine)
                                <form action="{{ route('medicines.destroy', $medicine) }}" method="POST" class="d-inline" onsubmit="return confirm('Дійсно видалити препарат?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Видалити</button>
                                </form>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-4 text-muted">Записів не знайдено.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $medicines->links('pagination::bootstrap-5') }}
</div>
@endsection