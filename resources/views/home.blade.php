<x-public-layout>

    <x-slot:title>Inicio</x-slot:title>

    <section class="hero py-5 text-center">
        <div class="container">
            <h1 class="display-5 fw-bold">Bienvenidos a City Farmac</h1>
            <p class="lead">Tu farmacia de confianza.</p>
            <a class="btn btn-success" href="{{ url('productos') }}">
                Ver productos
            </a>
        </div>
    </section>

    <section class="container py-5">
        <h2 class="mb-4">Productos destacados</h2>
    </section>

</x-public-layout>

