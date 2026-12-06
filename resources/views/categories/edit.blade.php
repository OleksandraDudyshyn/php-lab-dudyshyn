@extends('layouts.app')
@section('title', 'Редагувати категорію')
@section('content')
<div class="card shadow-sm mx-auto" style="max-width: 600px;">
    <div class="card-header bg-white"><h2 class="h4 mb-0">Редагування категорії #{{ $category->id }}</h2></div>
    <div class="card-body">
        <form action="{{ route('categories.update', $category) }}" method="POST" novalidate>
            @csrf @method('PUT')
            <x-form.input name="name" label="Назва категорії" :value="$category->name" />
            <x-form.input name="slug" label="Slug" :value="$category->slug" />
            <x-form.input name="description" label="Опис" :value="$category->description" />
            <button type="submit" class="btn btn-primary">Оновити</button>
            <a href="{{ route('categories.index') }}" class="btn btn-secondary">Скасувати</a>
        </form>
    </div>
</div>
@endsection