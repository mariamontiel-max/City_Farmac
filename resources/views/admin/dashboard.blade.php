<x-admin-layout>

    <x-slot:title>Inicio del panel</x-slot:title>

    <div>
        <h1>Panel de administración</h1>

        <div class="row g-4 mt-2">
            <div class="col-12 col-md-6 col-lg-4"><a class="card card-link p-4" href="{{ route('admin.products.index') }}">Productos</a></div>
            <div class="col-12 col-md-6 col-lg-4"><a class="card card-link p-4" href="{{ route('admin.categories.index') }}">Categorías</a></div>
            <div class="col-12 col-md-6 col-lg-4"><a class="card card-link p-4" href="{{ route('admin.brands.index') }}">Marcas</a></div>
            <div class="col-12 col-md-6 col-lg-4"><a class="card card-link p-4" href="{{ route('admin.comments.index') }}">Comentarios</a></div>
            <div class="col-12 col-md-6 col-lg-4"><a class="card card-link p-4" href="{{ route('admin.users.index') }}">Usuarios</a></div>
            <div class="col-12 col-md-6 col-lg-4"><a class="card card-link p-4" href="{{ route('admin.profiles.index') }}">Perfiles</a></div>
        </div>
    </div>

</x-admin-layout>
