<x-auth-layout>

    <x-slot:title>Crear cuenta</x-slot:title>

    <form action="#" method="POST">
        @csrf

        <div class="mb-3">

            <label for="nombre" class="form-label">
                Nombre
            </label>

            <input
                id="nombre"
                name="nombre"
                type="text"
                class="form-control"
                required>

        </div>

        <div class="mb-3">

            <label for="email" class="form-label">
                Email
            </label>

            <input
                id="email"
                name="email"
                type="email"
                class="form-control"
                required>

        </div>

        <div class="mb-3">

            <label for="password" class="form-label">
                Contraseña
            </label>

            <input
                id="password"
                name="password"
                type="password"
                class="form-control"
                required
                minlength="6">

        </div>

        <div class="mb-3">

            <label for="confirmacion" class="form-label">
                Confirmar contraseña
            </label>

            <input
                id="confirmacion"
                name="confirmacion"
                type="password"
                class="form-control"
                required
                minlength="6">

        </div>

        <button class="btn btn-success w-100" type="submit">
            Registrarse
        </button>

    </form>

    <p class="mt-3">
        <a href="{{ route('admin.login') }}">
            Ya tengo una cuenta
        </a>
    </p>

</x-auth-layout>
