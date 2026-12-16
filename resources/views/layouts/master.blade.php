<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Películas')</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
</head>

<body class="d-flex flex-column min-vh-100">

    <header>
        @section('header')
            <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
                <a class="navbar-brand" href="{{ url('/') }}">FilmOut</a>

                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#mainMenu"
                    aria-controls="mainMenu" aria-expanded="false" aria-label="Abrir menú">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="mainMenu">
                    <ul class="navbar-nav ml-auto">
                        <li class="nav-item"><a class="nav-link" href="{{ route('oldFilms') }}">Antiguas</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('newFilms') }}">Nuevas</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('filmsByYear') }}">Por año</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('filmsByGenre') }}">Por género</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('sortFilms') }}">Ordenadas</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('countFilms') }}">Contar</a></li>
                    </ul>
                </div>
            </nav>

            <a href="{{ url('/') }}">
                <img src="{{ asset('img/header.jpg') }}" alt="Cabecera FilmOut"
                    class="w-100 d-block" style="max-height: 220px; object-fit: cover;">
            </a>
        @show
    </header>

    <main class="container my-4 flex-grow-1">
        @yield('content')
    </main>

    <footer class="bg-dark text-white text-center pb-3">
        @section('footer')
            <img src="{{ asset('img/footer.jpg') }}" alt="Todo sobre el cine"
                class="w-100 d-block mb-3" style="max-height: 180px; object-fit: cover;">
            <p class="mb-0">Gerson Paredes · DAW2 – MP0613 Desarrollo web en entorno servidor · {{ date('Y') }}</p>
        @show
    </footer>

    <!-- Bootstrap JS (necesario para el menú desplegable en móvil) -->
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
</body>

</html>