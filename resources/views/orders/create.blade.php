@extends('layouts.app')
@section('title', 'Оформити замовлення')
@section('content')
<div class="card shadow-sm mx-auto" style="max-width: 680px;">
    <div class="card-header bg-white"><h2 class="h4 mb-0">Нове замовлення</h2></div>
    <div class="card-body">
        <form action="{{ route('orders.store') }}" method="POST" novalidate>
            @csrf
            <div class="mb-3">
                <label for="user_id" class="form-label">Покупець (1:M)</label>
                <select name="user_id" id="user_id" class="form-select @error('user_id') is-invalid @enderror">
                    <option value="">-- Оберіть покупця --</option>
                    @foreach ($users as $user)
                        <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>{{ $user->name }} ({{ $user->email }})</option>
                    @endforeach
                </select>
                @error('user_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label d-block">Препарати до замовлення (M:M)</label>
                @foreach ($medicines as $med)
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="medicine_ids[]" id="med_{{ $med->id }}" value="{{ $med->id }}">
                        <label class="form-check-label" for="med_{{ $med->id }}">{{ $med->name }} ({{ $med->dosage }}) — {{ $med->price }} грн</label>
                    </div>
                @endforeach
                @error('medicine_ids')<div class="text-danger small">{{ $message }}</div>@enderror
            </div>
            <button type="submit" class="btn btn-success">Створити замовлення</button>
            <a href="{{ route('orders.index') }}" class="btn btn-secondary">Скасувати</a>
        </form>
    </div>
</div>
@endsection