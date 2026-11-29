<x-public-layout>

    <x-slot:title>Inicio</x-slot:title>

    <section class="hero py-5 text-center">
        <div class="container">
            <h1 class="display-5 fw-bold">Bienvenidos a City Farmac</h1>

            <p class="lead">Tu farmacia de confianza.</p>

            <a class="btn btn-success" href="{{ route('products.index') }}">
                Ver productos
            </a>
        </div>
    </section>

    <section class="container py-5">

        <h2 class="mb-4">Productos destacados</h2>

        <div class="row g-4">

            @foreach ($productos as $producto)

                <article class="col-12 col-md-6 col-lg-4">

                    <x-product-card :producto="$producto" />

                </article>

            @endforeach

        </div>

    </section>

</x-public-layout>


