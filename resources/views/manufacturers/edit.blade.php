@extends('layouts.app')
@section('title', 'Редагувати виробника')
@section('content')
<div class="card shadow-sm mx-auto" style="max-width: 600px;">
    <div class="card-header bg-white"><h2 class="h4 mb-0">Редагування виробника #{{ $manufacturer->id }}</h2></div>
    <div class="card-body">
        <form action="{{ route('manufacturers.update', $manufacturer) }}" method="POST" novalidate>
            @csrf @method('PUT')
            <x-form.input name="name" label="Назва компанії" :value="$manufacturer->name" />
            <x-form.input name="country" label="Країна" :value="$manufacturer->country" />
            <x-form.input name="license_code" label="Код ліцензії" :value="$manufacturer->license_code" />
            <button type="submit" class="btn btn-primary">Оновити</button>
            <a href="{{ route('manufacturers.index') }}" class="btn btn-secondary">Скасувати</a>
        </form>
    </div>
</div>
@endsection