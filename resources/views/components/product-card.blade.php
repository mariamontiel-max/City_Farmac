<div class="card h-100 shadow-sm">

    <img
        src="{{ asset('assets/img/' . $producto['imagen']) }}"
        class="card-img-top producto-img"
        alt="{{ $producto['nombre'] }}">

    <div class="card-body d-flex flex-column">

        <h3 class="h5 card-title">
            {{ $producto['nombre'] }}
        </h3>

        <p class="marca-texto">
            {{ $producto['marca'] }}
        </p>

        <div class="mt-auto">

            <p class="precio">
                ${{ $producto['precio'] }}
            </p>

            <p class="calificacion"
                aria-label="{{ $producto['ranking'] }} de 5 estrellas">

                {{ $producto['ranking'] }}

                <span>({{ $producto['calificaciones'] }} calificaciones)</span>
            </p>

            <a
                class="btn btn-outline-success w-100"
                href="{{ route('products.show') }}">
                Ver detalle
            </a>

        </div>

    </div>

</div>
