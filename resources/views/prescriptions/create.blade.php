@extends('layouts.app')
@section('title', 'Новий рецепт')
@section('content')
<div class="card shadow-sm mx-auto" style="max-width: 640px;">
    <div class="card-header bg-white"><h2 class="h4 mb-0">Реєстрація електронного рецепта</h2></div>
    <div class="card-body">
        <form action="{{ route('prescriptions.store') }}" method="POST" novalidate>
            @csrf
            <div class="mb-3">
                <label for="user_id" class="form-label">Пацієнт</label>
                <select name="user_id" id="user_id" class="form-select @error('user_id') is-invalid @enderror">
                    <option value="">-- Оберіть пацієнта --</option>
                    @foreach ($users as $user)
                        <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                    @endforeach
                </select>
                @error('user_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label for="medicine_id" class="form-label">Препарат</label>
                <select name="medicine_id" id="medicine_id" class="form-select @error('medicine_id') is-invalid @enderror">
                    <option value="">-- Оберіть препарат --</option>
                    @foreach ($medicines as $med)
                        <option value="{{ $med->id }}" {{ old('medicine_id') == $med->id ? 'selected' : '' }}>{{ $med->name }} ({{ $med->dosage }})</option>
                    @endforeach
                </select>
                @error('medicine_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <x-form.input name="prescription_code" label="Код рецепта (напр. RX-2026-0001)" />
            <x-form.input name="doctor_name" label="ПІБ лікаря" />
            <div class="row">
                <div class="col-md-6"><x-form.input name="issue_date" label="Дата видачі" type="date" /></div>
                <div class="col-md-6"><x-form.input name="expiry_date" label="Дійсний до" type="date" /></div>
            </div>
            <button type="submit" class="btn btn-success">Зберегти</button>
            <a href="{{ route('prescriptions.index') }}" class="btn btn-secondary">Скасувати</a>
        </form>
    </div>
</div>
@endsection