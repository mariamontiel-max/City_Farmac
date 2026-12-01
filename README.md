## Descripción

City Farmac es un sitio web de una farmacia que permite consultar un catálogo de productos de cuidado personal, higiene, cabello y perfumería. También cuenta con un panel administrativo para visualizar las distintas secciones de gestión del sitio.

En esta instancia se migró la maqueta desarrollada en la primera entrega con PHP, HTML y Bootstrap a Laravel, utilizando controladores, rutas con nombre, vistas Blade y componentes reutilizables. Se mantuvo el diseño original y se aplicaron las correcciones indicadas en la devolución de la primera entrega.

## Tecnologías utilizadas

- PHP 8.5.
- Laravel 13.44.1.
- Blade, HTML5 y CSS3.
- Bootstrap 5.3.3 y Font Awesome 6.5.0.
- Composer y Git.
- SQLite para los servicios internos de Laravel.

## Requisitos

- PHP 8.5 recomendado (las dependencias fijadas en `composer.lock` requieren al menos PHP 8.4.1).
- Composer instalado.
- Extensiones de PHP necesarias para Laravel y sus dependencias, incluyendo PDO, `pdo_sqlite`, `sqlite3`, `mbstring`, `openssl`, `fileinfo`, `dom` y XML.
- Conexión a Internet para instalar las dependencias y cargar Bootstrap y Font Awesome desde sus CDN.

No es necesario instalar Node.js ni ejecutar Vite para visualizar esta instancia, ya que los recursos propios se encuentran en `public/assets` y las bibliotecas externas se cargan mediante CDN.

## Instalación y ejecución

Abrir una terminal dentro de la carpeta `City_Farmac`, donde se encuentran los archivos `artisan` y `composer.json`.

1. Instalar las dependencias de PHP:

   ```bash
   composer install
   ```

2. Si el archivo `.env` no existe, crearlo a partir de `.env.example`:

   ```bash
   php -r "file_exists('.env') || copy('.env.example', '.env');"
   ```

   Si se acaba de crear el archivo `.env` o no tiene una clave de aplicación, generar la clave:

   ```bash
   php artisan key:generate
   ```

3. Crear el archivo SQLite si no existe y ejecutar las migraciones iniciales de Laravel:

   ```bash
   php -r "file_exists('database/database.sqlite') || touch('database/database.sqlite');"
   php artisan migrate
   ```

   Se conserva la configuración predeterminada de SQLite. Estas migraciones corresponden a las tablas iniciales de Laravel, necesarias para servicios internos como las sesiones y la caché. No se utiliza una base de datos propia para el catálogo.

4. Iniciar el servidor de desarrollo:

   ```bash
   php artisan serve
   ```

5. Abrir en el navegador:

   - Sitio público: http://127.0.0.1:8000/
   - Panel administrativo: http://127.0.0.1:8000/admin

   Para detener el servidor, presionar `Ctrl + C` en la terminal.

También se puede ejecutar el proyecto mediante Apache en XAMPP, siempre que utilice una versión compatible de PHP y tenga habilitadas las extensiones necesarias. La carpeta pública del proyecto es `public`. No es necesario modificar las rutas de las vistas al cambiar la ubicación del proyecto.

## Secciones y rutas

### Sitio público

| Sección | Ruta |
| --- | --- |
| Inicio con productos destacados | `/` |
| Listado de productos | `/productos` |
| Listado sin resultados | `/productos/sin-resultados` |
| Detalle de producto de ejemplo | `/producto` |
| Contacto | `/contacto` |

### Panel administrativo

| Sección | Ruta |
| --- | --- |
| Dashboard | `/admin` |
| Productos | `/admin/productos` |
| Categorías y subcategorías | `/admin/categorias` |
| Marcas | `/admin/marcas` |
| Comentarios | `/admin/comentarios` |
| Usuarios | `/admin/usuarios` |
| Perfiles | `/admin/perfiles` |
| Inicio de sesión | `/admin/login` |
| Registro | `/admin/registro` |

Para acceder al panel administrativo durante esta instancia no se necesitan credenciales, ya que el inicio de sesión es una vista de ejemplo y todavía no se implementó la autenticación.

## Organización del proyecto

```text
City_Farmac/
├── app/
│   ├── Data/                  Datos de ejemplo
│   ├── Http/Controllers/      Controladores públicos y administrativos
│   └── View/Components/      Clase del componente ProductCard
├── public/
│   └── assets/               Imágenes y estilos CSS
├── resources/
│   └── views/
│       ├── admin/             Vistas administrativas, login y registro
│       ├── components/        Layouts y componentes Blade
│       ├── errors/            Página de error 404
│       ├── products/          Listado y detalle de productos
│       ├── contact.blade.php
│       └── home.blade.php
├── routes/
│   └── web.php                Rutas web con nombre
└── tests/                     Pruebas originales de Laravel
```

## Componentes reutilizables y correcciones realizadas

- `public-layout`: estructura compartida por las vistas del sitio público.
- `admin-layout`: estructura compartida por las vistas del panel administrativo.
- `auth-layout`: estructura compartida por el inicio de sesión y el registro.
- `product-card`: tarjeta de producto reutilizada en el inicio y el listado, que recibe los datos del producto como parámetro.
- `success-message` y `error-message`: componentes que reciben el texto del mensaje como parámetro y se utilizan en la vista de contacto.

También se reemplazaron las referencias a `BASE_URL` por las funciones `route()` y `asset()` de Laravel para evitar depender de una dirección fija. Los datos del listado se organizan en las clases `ProductData`, `CategoryData`, `BrandData` y `FilterData`.

Para visualizar los mensajes de ejemplo y la página de error 404, con el servidor de desarrollo iniciado:

- Éxito: http://127.0.0.1:8000/contacto?aviso=exito
- Error: http://127.0.0.1:8000/contacto?aviso=error
- Error 404: http://127.0.0.1:8000/pagina-inexistente

## Control de versiones

El desarrollo se realizó de forma progresiva mediante Git, registrando los cambios de cada etapa en la rama `Instancia-2-Laravel`.

