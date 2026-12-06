@extends('layouts.app')
@section('title', 'Електронні рецепти')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Електронні рецепти</h1>
    <a href="{{ route('prescriptions.create') }}" class="btn btn-primary">Додати рецепт</a>
</div>
<table class="table table-bordered table-striped bg-white">
    <thead class="table-dark"><tr><th>Код рецепта</th><th>Пацієнт</th><th>Препарат</th><th>Лікар</th><th>Дійсний до</th><th>Дії</th></tr></thead>
    <tbody>
        @forelse ($prescriptions as $prescription)
            <tr>
                <td><code>{{ $prescription->prescription_code }}</code></td>
                <td>{{ $prescription->user->name ?? '—' }}</td>
                <td>{{ $prescription->medicine->name ?? '—' }}</td>
                <td>{{ $prescription->doctor_name }}</td>
                <td>{{ $prescription->expiry_date }}</td>
                <td>
                    <form action="{{ route('prescriptions.destroy', $prescription) }}" method="POST" class="d-inline" onsubmit="return confirm('Видалити рецепт?');">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger">Видалити</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-center">Рецептів немає.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection