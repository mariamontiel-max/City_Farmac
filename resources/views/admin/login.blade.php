<x-auth-layout>

    <x-slot:title>Iniciar sesión</x-slot:title>

    <form action="#" method="POST">
        @csrf

        <div class="mb-3">

            <label for="email_login" class="form-label">
                Email
            </label>

            <input
                id="email_login"
                name="email"
                type="email"
                class="form-control"
                required>

        </div>

        <div class="mb-3">

            <label for="password_login" class="form-label">
                Contraseña
            </label>

            <input
                id="password_login"
                name="password"
                type="password"
                class="form-control"
                required
                minlength="6">

        </div>

        <button class="btn btn-success w-100" type="submit">
            Ingresar
        </button>

    </form>

    <p class="mt-3">
        ¿No tenés cuenta?
        <a href="{{ route('admin.register') }}">Registrate</a>
    </p>

</x-auth-layout>
