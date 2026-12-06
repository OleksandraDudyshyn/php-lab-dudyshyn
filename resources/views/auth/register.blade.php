@extends('layouts.app')

@section('title', 'Реєстрація')

@section('content')
<div class="card mx-auto shadow-sm" style="max-width: 450px;">
    <div class="card-header bg-white">
        <h3 class="h4 mb-0">Реєстрація користувача</h3>
    </div>
    <div class="card-body">
        <form action="{{ route('register') }}" method="POST">
            @csrf
            <x-form.input name="name" label="Ім’я та прізвище" required autofocus />
            <x-form.input name="email" label="Електронна пошта" type="email" required />
            <x-form.input name="password" label="Пароль (мін. 8 символів)" type="password" required />
            <x-form.input name="password_confirmation" label="Підтвердження пароля" type="password" required />
            <button type="submit" class="btn btn-success w-100">Зареєструватися</button>
        </form>
    </div>
</div>
@endsection