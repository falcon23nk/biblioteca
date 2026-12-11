# Minibiblioteca (Fase 1) — Documentación

Aplicación Laravel para gestionar el catálogo de una biblioteca de barrio. En
esta primera fase solo existe el administrador, que inicia sesión y da de alta
autores y libros.

- Aplicación: http://34.228.162.86/laraveles/biblioteca/public/
- Repositorio: https://github.com/falcon23nk/biblioteca
- Administrador de pruebas: `admin@minibiblioteca.local`. La contraseña está en
  el `.env`, que no se sube al repositorio.

Las capturas siguen el orden en que se probó la aplicación: desde la base de
datos vacía hasta tenerla con un autor y un libro dados de alta.

## 1. Acceso público

![Portada](docs/capturas/01-portada.png)

La portada es la única página visible sin iniciar sesión. En el menú solo
aparecen «Inicio» e «Iniciar sesión»; Panel, Autores y Libros no se muestran
porque no hay sesión abierta.

![Formulario de acceso](docs/capturas/02-login.png)

El formulario de acceso. No hay enlace de registro ni de recuperar contraseña:
en esta fase se desactivaron al llamar a `Auth::routes()`.

## 2. Estado inicial, sin datos

![Alta de libro sin autores](docs/capturas/03-libro-sin-autores.png)

Al entrar en el alta de libro sin ningún autor registrado, el formulario no
llega a mostrarse. En su lugar aparece un aviso con un enlace directo al alta
de autor, porque la clave foránea `autor_id` es obligatoria y un libro no
puede existir sin autor.

![Panel vacío](docs/capturas/04-panel-vacio.png)

El panel de administración con los dos contadores a cero. Los números salen de
`Autor::count()` y `Libro::count()` en `AdminController`.

## 3. Alta de autores

![Formulario de alta de autor](docs/capturas/05-alta-autor.png)

El formulario de alta. Nombre y apellidos son obligatorios; nacionalidad y
fecha de nacimiento son opcionales y están marcadas como tales.

![Errores de validación](docs/capturas/06-errores-autor.png)

Enviando el formulario vacío. Cada mensaje aparece junto a su campo mediante
`@error`, y están en español porque se pasan como segundo argumento de
`$request->validate()`.

![Autor creado](docs/capturas/07-autor-creado.png)

El autor Gabriel García Márquez guardado. El listado sale ordenado por
apellidos y nombre, y arriba aparece el mensaje de éxito que llega por sesión
desde el `redirect()->route()` del controlador.

![Autor duplicado](docs/capturas/08-autor-duplicado.png)

Intentando dar de alta el mismo nombre y apellidos otra vez. La tabla `autor`
tiene un índice único sobre el par nombre + apellidos, así que MySQL lanza una
`QueryException` con código 23000 que el `try/catch` convierte en este aviso.
Los datos escritos se conservan gracias a `old()`.

## 4. Alta de libros

![Desplegable de autores](docs/capturas/09-alta-libro.png)

Ya con un autor dado de alta, el formulario de libro sí se muestra y el autor
se elige en un desplegable.

![Errores de validación del libro](docs/capturas/10-errores-libro.png)

Con un ISBN de cinco dígitos y un año futuro. El ISBN se valida con una
expresión regular que exige 10 o 13 dígitos sin guiones, y el año tiene que
estar entre 1000 y el año actual.

## 5. Catálogo completo

![Libro creado](docs/capturas/11-libro-creado.png)

El libro guardado. En el listado el autor aparece resuelto porque el
controlador carga la relación con `with('autor')`, lo que evita una consulta
por cada fila.

![Panel con datos](docs/capturas/12-panel-lleno.png)

El panel vuelve a contar y ahora marca un autor y un libro.

## 6. Control de acceso

![Acceso denegado](docs/capturas/13-acceso-denegado-403.png)

Entrando en `/admin` con un usuario cuyo `role` es `lector`. El middleware
`AdminMiddleware`, registrado con el alias `admin` en `bootstrap/app.php`,
devuelve un 403. Ese usuario se creó únicamente para esta comprobación.

## 7. El código

![AutorController](docs/capturas/14-codigo-controller.png)

El método `store()` de `AutorController`: valida con mensajes en español,
guarda con `create()` dentro de un `try/catch` que distingue la
`QueryException` de cualquier otro error, y redirige al listado con el
mensaje de éxito.

![Vista de alta de libro](docs/capturas/14-codigo-views.png)

La vista del alta de libro: el aviso cuando no hay autores, el desplegable
que conserva la selección con `old()`, y los bloques `@error` que colocan
cada mensaje junto a su campo.

## Resumen

| Apartado del enunciado | Capturas |
| --- | --- |
| 2. Sin registro ni recuperación de contraseña | 02 |
| 2. El administrador llega a su panel tras el login | 04 |
| 3. El par nombre + apellidos no se repite | 08 |
| 3. ISBN de 10 o 13 dígitos y año entre 1000 y el actual | 10 |
| 5. Menú según haya sesión y según el rol | 01, 04, 13 |
| 5. Panel con el número de autores y de libros | 04, 12 |
| 5. Aviso y enlace al alta de autor si no hay autores | 03 |
| 5. Formularios con `old()` y errores con `@error` | 06, 08, 10 |
| 6. Listados ordenados y carga del autor con `with()` | 07, 11 |
| 6. Mensaje de éxito al guardar | 07, 11 |
| 7. `AdminMiddleware` responde con un 403 | 13 |
