@extends('layouts.app')
@section('title', 'Новий виробник')
@section('content')
<div class="card shadow-sm mx-auto" style="max-width: 600px;">
    <div class="card-header bg-white"><h2 class="h4 mb-0">Додати виробника</h2></div>
    <div class="card-body">
        <form action="{{ route('manufacturers.store') }}" method="POST" novalidate>
            @csrf
            <x-form.input name="name" label="Назва компанії" />
            <x-form.input name="country" label="Країна" />
            <x-form.input name="license_code" label="Код ліцензії (напр. LIC-UA-2026)" />
            <button type="submit" class="btn btn-success">Зберегти</button>
            <a href="{{ route('manufacturers.index') }}" class="btn btn-secondary">Скасувати</a>
        </form>
    </div>
</div>
@endsection