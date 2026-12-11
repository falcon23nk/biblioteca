# Minibiblioteca (Fase 1)

Aplicación Laravel para gestionar el catálogo de una biblioteca de barrio.
En esta primera fase solo existe el usuario administrador, que inicia sesión
y da de alta autores y libros.

## Requisitos

- PHP 8.2 o superior
- Composer 2
- MySQL 8
- Apache con `mod_rewrite`

## Instalación

1. Clonar el repositorio dentro de `/var/www/html/laraveles`:

   ```bash
   cd /var/www/html/laraveles
   git clone <URL-DEL-REPOSITORIO> biblioteca
   cd biblioteca
   ```

2. Instalar las dependencias:

   ```bash
   composer install
   ```

3. Crear la base de datos y el usuario de MySQL:

   ```sql
   CREATE DATABASE biblioteca CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   CREATE USER 'biblioteca'@'localhost' IDENTIFIED BY 'LA_CONTRASEÑA';
   GRANT ALL PRIVILEGES ON biblioteca.* TO 'biblioteca'@'localhost';
   FLUSH PRIVILEGES;
   ```

4. Copiar el fichero de entorno y generar la clave:

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. Editar `.env` con los datos de la base de datos, el idioma y el
   administrador de pruebas:

   ```dotenv
   APP_LOCALE=es
   APP_FALLBACK_LOCALE=es

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=biblioteca
   DB_USERNAME=biblioteca
   DB_PASSWORD=LA_CONTRASEÑA

   ADMIN_NAME="Administrador"
   ADMIN_EMAIL=admin@biblioteca.test
   ADMIN_PASSWORD=LA_CONTRASEÑA_DEL_ADMIN
   ```

6. Crear las tablas y el usuario administrador:

   ```bash
   php artisan migrate --seed
   ```

7. Ajustar los permisos para Apache:

   ```bash
   sudo chown -R www-data:www-data storage bootstrap/cache
   sudo chmod -R 775 storage bootstrap/cache
   ```

## Credenciales del administrador de pruebas

| Campo      | Valor                                        |
|------------|----------------------------------------------|
| Correo     | `admin@biblioteca.test`                      |
| Contraseña | la del campo `ADMIN_PASSWORD` del `.env`     |

La contraseña real no se incluye en el repositorio: se define en el `.env`,
que está excluido en `.gitignore`.

## Estructura

| Ruta                 | Nombre                                  | Quién entra         |
|----------------------|-----------------------------------------|---------------------|
| `GET /`              | `index`                                 | cualquiera          |
| `GET/POST /login`    | `login`                                 | cualquiera          |
| `POST /logout`       | `logout`                                | usuario autenticado |
| `GET /home`          | `home`                                  | usuario autenticado |
| `GET /admin`         | `admin.index`                           | solo administrador  |
| `GET /autor`         | `autor.index`                           | solo administrador  |
| `GET /autor/create`  | `autor.create`                          | solo administrador  |
| `POST /autor`        | `autor.store`                           | solo administrador  |
| `GET /libro`         | `libro.index`                           | solo administrador  |
| `GET /libro/create`  | `libro.create`                          | solo administrador  |
| `POST /libro`        | `libro.store`                           | solo administrador  |

Las rutas de administración están dentro de un grupo con los middleware
`auth` y `admin`. `AdminMiddleware` devuelve un 403 si no hay usuario o si su
campo `role` no es `admin`.

## Modelo de datos

- `autor`: `id`, `nombre`, `apellidos`, `nacionalidad`, `fecha_nacimiento`.
  El par nombre + apellidos es único.
- `libro`: `id`, `autor_id`, `titulo`, `isbn`, `anio_publicacion`, `paginas`,
  `sinopsis`. La clave foránea `autor_id` usa `onDelete('restrict')`.

Un autor tiene muchos libros (`hasMany`) y un libro pertenece a un autor
(`belongsTo`).

## Lo que no incluye esta fase

Editar y borrar, buscar, filtrar, paginar, registro de lectores, catálogo
público, seeders de autores y libros, y API. Todo eso llega en fases
posteriores.
