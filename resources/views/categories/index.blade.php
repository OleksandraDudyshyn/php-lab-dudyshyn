@extends('layouts.app')
@section('title', 'Категорії')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Категорії лікарських засобів</h1>
    <a href="{{ route('categories.create') }}" class="btn btn-primary">Додати категорію</a>
</div>
<table class="table table-bordered table-striped bg-white">
    <thead class="table-dark"><tr><th>ID</th><th>Назва</th><th>Slug</th><th>Препаратів</th><th>Дії</th></tr></thead>
    <tbody>
        @forelse ($categories as $category)
            <tr>
                <td>{{ $category->id }}</td>
                <td>{{ $category->name }}</td>
                <td><code>{{ $category->slug }}</code></td>
                <td>{{ $category->medicines_count }}</td>
                <td>
                    <a href="{{ route('categories.edit', $category) }}" class="btn btn-sm btn-warning">Редаг.</a>
                    <form action="{{ route('categories.destroy', $category) }}" method="POST" class="d-inline" onsubmit="return confirm('Видалити категорію?');">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger">Видалити</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-center">Категорій немає.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection