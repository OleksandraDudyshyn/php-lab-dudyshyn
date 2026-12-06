@extends('layouts.app')
@section('title', 'Виробники')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Виробники препаратів</h1>
    <a href="{{ route('manufacturers.create') }}" class="btn btn-primary">Додати виробника</a>
</div>
<table class="table table-bordered table-striped bg-white">
    <thead class="table-dark"><tr><th>ID</th><th>Назва</th><th>Країна</th><th>Ліцензія</th><th>Дії</th></tr></thead>
    <tbody>
        @forelse ($manufacturers as $manufacturer)
            <tr>
                <td>{{ $manufacturer->id }}</td>
                <td>{{ $manufacturer->name }}</td>
                <td>{{ $manufacturer->country }}</td>
                <td><code>{{ $manufacturer->license_code }}</code></td>
                <td>
                    <a href="{{ route('manufacturers.edit', $manufacturer) }}" class="btn btn-sm btn-warning">Редаг.</a>
                    <form action="{{ route('manufacturers.destroy', $manufacturer) }}" method="POST" class="d-inline" onsubmit="return confirm('Видалити виробника?');">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger">Видалити</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-center">Виробників немає.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection