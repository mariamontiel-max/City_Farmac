<!doctype html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $title ?? 'Inicio' }} | City Farmac</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>

<body>

    <header>
        <nav class="navbar navbar-expand-lg bg-success navbar-dark">
            <div class="container">
                <a class="navbar-brand fw-bold" href="{{ route('home') }}">City Farmac</a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuPublico" aria-controls="menuPublico" aria-expanded="false" aria-label="Alternar menú de navegación">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="menuPublico">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item">
                            <a class="nav-link active" href="{{ route('home') }}">Inicio</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="{{ route('products.index') }}">Productos</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="{{ route('contact.index') }}">Contacto</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <main>
        {{ $slot }}
    </main>

    <footer class="bg-success text-white text-center py-4 mt-5">
        <div class="container">
            <section aria-label="Redes sociales">
                <p class="mb-1">Síguenos en</p>

                <ul class="list-inline">
                    <li class="list-inline-item">
                        <a href="https://facebook.com" class="text-white" aria-label="Facebook">
                            <i class="fa-brands fa-facebook"></i>
                        </a>
                    </li>

                    <li class="list-inline-item">
                        <a href="https://instagram.com" class="text-white" aria-label="Instagram">
                            <i class="fa-brands fa-instagram"></i>
                        </a>
                    </li>

                    <li class="list-inline-item">
                        <a href="https://twitter.com" class="text-white" aria-label="X">
                            <i class="fa-brands fa-x-twitter"></i>
                        </a>
                    </li>
                </ul>
            </section>

            <p class="mb-0">©2026 City Farmac - Todos los derechos reservados</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
