<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Каталог лікарських засобів аптеки</title>
</head>
<body>
    <header>
        <h1>Каталог лікарських засобів аптеки</h1>
        @auth
            <span>Користувач: {{ auth()->user()->name }} ({{ auth()->user()->role }})</span>
        @endauth
        @guest
            <span>Гостьовий режим перегляду (для змін необхідна авторизація)</span>
        @endguest
    </header>

    @can('create', \App\Models\Medicine::class)
        <a href="{{ route('medicines.create') }}">Додати новий препарат</a>
    @endcan

    @foreach ($medicines as $medicine)
        <article>
            <h3>{{ $medicine->name }} ({{ $medicine->dosage }}) — {{ $medicine->price }} грн</h3>
            <p>Категорія: {{ $medicine->category->name }} | Виробник: {{ $medicine->manufacturer->name }}</p>

            @can('update', $medicine)
                <a href="{{ route('medicines.edit', $medicine) }}">Редагувати</a>
            @endcan

            @can('delete', $medicine)
                <form method="POST" action="{{ route('medicines.destroy', $medicine) }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Видалити</button>
                </form>
            @endcan
        </article>
    @endforeach
</body>
</html>