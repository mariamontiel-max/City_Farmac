<!doctype html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $title ?? 'Panel Admin' }} | City Farmac</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>

<body class="bg-light">

    <header>
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
            <div class="container">

                <a class="navbar-brand fw-bold" href="{{ route('admin.dashboard') }}">
                    City Farmac - Admin
                </a>

                <button class="navbar-toggler" type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#menuAdmin"
                    aria-controls="menuAdmin"
                    aria-expanded="false"
                    aria-label="Alternar menú de navegación">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="menuAdmin">
                    <ul class="navbar-nav ms-auto">

                        <li class="nav-item">
                            <a class="nav-link active" href="{{ route('admin.dashboard') }}">Panel</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link active" href="{{ route('admin.products.index') }}">Productos</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link active" href="{{ route('admin.categories.index') }}">Categorías</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link active" href="{{ route('admin.brands.index') }}">Marcas</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link active" href="{{ route('admin.comments.index') }}">Comentarios</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link active" href="{{ route('admin.users.index') }}">Usuarios</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link active" href="{{ route('admin.profiles.index') }}">Perfiles</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link active" href="{{ route('admin.login') }}">Log In</a>
                        </li>

                    </ul>
                </div>

            </div>
        </nav>
    </header>

    <main class="container py-5">
        {{ $slot }}
    </main>

    <footer class="bg-dark text-white text-center py-3 mt-5">
        <div class="container">
            <p class="mb-0">Panel de administración - City Farmac</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
