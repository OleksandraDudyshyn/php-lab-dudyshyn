<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Електронна Аптека — Laravel')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4 shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('home') }}">Електронна Аптека</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="{{ route('medicines.index') }}">Препарати</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('categories.index') }}">Категорії</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('manufacturers.index') }}">Виробники</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('orders.index') }}">Замовлення</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('prescriptions.index') }}">Рецепти</a></li>
                </ul>
                <ul class="navbar-nav ms-auto align-items-lg-center">
            @guest
                <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Увійти</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('register') }}">Реєстрація</a></li>
            @endguest

            @auth
                <li class="nav-item me-2">
                    <a class="btn btn-outline-light btn-sm" href="{{ route('medicines.create') }}">+ Додати препарат</a>
                </li>
                <li class="nav-item">
                    <span class="nav-link text-info fw-semibold">{{ Auth::user()->name }}</span>
                </li>
                <li class="nav-item">
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-link nav-link">Вийти</button>
                    </form>
                </li>
            @endauth
        </ul>
            </div>
        </div>
    </nav>

    <div class="container pb-5">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>