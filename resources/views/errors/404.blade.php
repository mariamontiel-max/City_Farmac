<x-public-layout>
    <x-slot:title>Página no encontrada</x-slot:title>

    <div class="container py-5 text-center">

        <h1 class="display-4">404</h1>

        <p class="lead">
            La página que buscás no existe.
        </p>

        <a href="{{ route('home') }}" class="btn btn-success">
            Volver al inicio
        </a>

    </div>
</x-public-layout>
