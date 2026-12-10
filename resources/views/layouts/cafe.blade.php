<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Guatemalan Coffee</title>

    <link rel="stylesheet" href="{{ asset('A.css') }}">
</head>

<body>

    <header style="display: flex; justify-content: space-between; align-items: center;">
        <div>
        <h2>Guatemalan Coffee</h2>
        <p>Variedades de café de Guatemala</p>
        </div>
        <div>
            @auth
            <span>Bienvenido, {{ Auth::user()->name }}</span>
            <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                @csrf
                <button type="submit" style="background: #dc2626; color: white; border: none; padding: 10px 20px; cursor: pointer;">Cerrar sesión</button>
            </form>
            @endauth
        </div>
    </header>

    <main class="container">
        @yield('content')
    </main>

</body>

</html>