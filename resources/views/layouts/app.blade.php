<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Campeonatos')</title>

    {{-- CSS --}}
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>

<body>
    <header class="app-header">
        <div class="container">
            <a class="logo" href="{{ route('home') }}">🏆 Campeonatos</a>
            <nav>
                <a href="{{ route('home') }}">🏠 Home</a>
                <a href="{{ route('home') }}">🏆 Campeonatos</a>
                <a href="{{ route('sobre') }}">ℹ️ Sobre</a>
            </nav>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer>
        <hr>
        <p>© {{ date('Y') }} - Campeonatos</p>
    </footer>
</body>

</html>