@extends('layouts.app')

@section('title', 'Додати препарат')

@section('content')
<div class="card shadow-sm mx-auto" style="max-width: 720px;">
    <div class="card-header bg-white">
        <h2 class="h4 mb-0">Створення нового лікарського засобу</h2>
    </div>
    <div class="card-body">
        @if ($errors->any())
            <div class="alert alert-danger">Виправте помилки у формі нижче.</div>
        @endif

        <form action="{{ route('medicines.store') }}" method="POST" novalidate>
            @csrf

            <x-form.input name="name" label="Назва препарату" />
            <x-form.input name="dosage" label="Дозування (напр. 500 мг)" />

            <div class="row">
                <div class="col-md-6">
                    <x-form.input name="price" label="Ціна (грн)" type="number" step="0.01" />
                </div>
                <div class="col-md-6">
                    <x-form.input name="stock_quantity" label="Кількість на складі" type="number" value="10" />
                </div>
            </div>

            <div class="mb-3">
                <label for="category_id" class="form-label">Категорія (зв’язок 1:M)</label>
                <select name="category_id" id="category_id" class="form-select @error('category_id') is-invalid @enderror">
                    <option value="">-- Оберіть категорію --</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="manufacturer_id" class="form-label">Виробник (зв’язок 1:M)</label>
                <select name="manufacturer_id" id="manufacturer_id" class="form-select @error('manufacturer_id') is-invalid @enderror">
                    <option value="">-- Оберіть виробника --</option>
                    @foreach ($manufacturers as $manufacturer)
                        <option value="{{ $manufacturer->id }}" {{ old('manufacturer_id') == $manufacturer->id ? 'selected' : '' }}>
                            {{ $manufacturer->name }} ({{ $manufacturer->country }})
                        </option>
                    @endforeach
                </select>
                @error('manufacturer_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="is_prescription" class="form-label">Рецептурний відпуск</label>
                <select name="is_prescription" id="is_prescription" class="form-select @error('is_prescription') is-invalid @enderror">
                    <option value="0" {{ old('is_prescription', '0') == '0' ? 'selected' : '' }}>Ні (без рецепта)</option>
                    <option value="1" {{ old('is_prescription') == '1' ? 'selected' : '' }}>Так (за рецептом)</option>
                </select>
                @error('is_prescription')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <x-form.input name="doctor_license" label="Ліцензія лікаря (обов’язково для рецептурних препаратів)" placeholder="DOC-UA-2026-016" />

            <div class="mb-3">
                <label class="form-label d-block">Діючі речовини (зв’язок M:M)</label>
                @foreach ($activeSubstances as $substance)
                    <div class="form-check form-check-inline">
                        <input
                            class="form-check-input"
                            type="checkbox"
                            name="active_substances[]"
                            id="sub_{{ $substance->id }}"
                            value="{{ $substance->id }}"
                            {{ in_array($substance->id, old('active_substances', [])) ? 'checked' : '' }}
                        >
                        <label class="form-check-label" for="sub_{{ $substance->id }}">{{ $substance->name }}</label>
                    </div>
                @endforeach
                @error('active_substances')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-success mt-2">Зберегти</button>
            <a href="{{ route('medicines.index') }}" class="btn btn-secondary mt-2">Скасувати</a>
        </form>
    </div>
</div>
@endsection