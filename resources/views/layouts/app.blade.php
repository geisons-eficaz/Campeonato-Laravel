<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Campeonatos')</title>

    {{-- CSS --}}
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>

<body>
    <header>
        <nav>
            <ul>
                <!-- <li><a href="{{ route('home') }}">Home</a></li> -->
                <li><a href="{{ route('campeonatos.index') }}">Campeonatos</a></li>
                <li><a href="{{ route('sobre') }}">Sobre</a></li>
            </ul>
        </nav>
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