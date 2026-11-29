<x-public-layout>

    <x-slot:title>Listado de Productos</x-slot:title>

    <div class="container py-5">

        <h1 class="mb-4">Listado de productos</h1>

        <div class="row g-4">

            <!-- FILTROS -->
            <aside class="col-12 col-lg-3">

                <div class="card shadow-sm p-3">

                    <h2 class="h4 mb-4">Filtros</h2>

                    <h3 class="h6">Categoría</h3>

                    <div class="accordion mb-3" id="categoriasAccordion">

                        @foreach ($categorias as $categoria => $subcategorias)
                        <div class="accordion-item">
                            <h4 class="accordion-header">
                                <button
                                    class="accordion-button collapsed"
                                    type="button"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#categoria{{ $loop->index }}">
                                    {{ $categoria }}
                                </button>
                            </h4>

                            <div
                                id="categoria{{ $loop->index }}"
                                class="accordion-collapse collapse"
                                data-bs-parent="#categoriasAccordion">
                                <div class="accordion-body">

                                    @foreach ($subcategorias as $subcategoria)

                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="checkbox" id="subcategoria{{ $loop->parent->index }}-{{ $loop->index }}">
                                        <label class="form-check-label" for="subcategoria{{ $loop->parent->index }}-{{ $loop->index }}">
                                            {{ $subcategoria }}
                                        </label>
                                    </div>

                                    @endforeach

                                </div>
                            </div>
                        </div>
                        @endforeach

                        <hr>

                        <label for="marca" class="form-label">
                            Marca
                        </label>

                        <select id="marca" class="form-select mb-3">
                            <option>Todas las marcas</option>

                            @foreach ($marcas as $marca)

                            <option>{{ $marca }}</option>

                            @endforeach

                        </select>

                        <label for="orden" class="form-label">
                            Ordenar por
                        </label>

                        <select id="orden" class="form-select">

                            @foreach ($filtros as $filtro)

                            <option>{{ $filtro }}</option>

                            @endforeach

                        </select>

                    </div>

            </aside>


            <!-- PRODUCTOS -->

            <section class="col-12 col-lg-9" aria-labelledby="productos-titulo">

                <h2 id="productos-titulo" class="h4 mb-4">
                    Productos
                </h2>

                <div class="row g-4">

                    @forelse ($productos as $producto)

                    <article class="col-12 col-md-6 col-xl-4">
                        <x-product-card :producto="$producto" />
                    </article>

                    @empty

                    <div class="col-12">
                        <div class="alert alert-secondary mt-4">
                            No hay productos para mostrar.
                        </div>
                    </div>

                    @endforelse

                </div>

            </section>

        </div>

    </div>

</x-public-layout>
