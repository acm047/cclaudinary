# API AdminSena — colección Postman

## Cómo probar

1. Levantar el servidor con `php artisan serve`:

   ```powershell
   cd C:\xampp\htdocs\adminSena\backend
   php artisan serve --host=127.0.0.1 --port=8000
   ```

2. Asegurar la base de datos (ya ejecutadas, pero reproducibles):

   ```powershell
   php artisan migrate --force
   php artisan db:seed --force
   ```

3. Importar `AdminSena.postman_collection.json` en Postman.
   La variable `baseUrl` apunta a `http://127.0.0.1:8000/api`.
   La colección agrega automáticamente el header `Accept: application/json` y
   verifica en cada petición que la respuesta sea 2xx y JSON.

4. Ejecutar la colección completa con el *Collection Runner* o, sin Postman,
   correr el equivalente HTTP:

   ```powershell
   .\postman\run_api_tests.ps1
   ```

## Endpoints (todos los métodos CRUD + GET)

| Recurso | GET listado | GET detalle | POST | PUT/PATCH | DELETE |
|---|---|---|---|---|---|
| Áreas | `/areas` | `/areas/{id}` | `/areas` | `/areas/{id}` | `/areas/{id}` |
| Centros | `/training-centers` | `/training-centers/{id}` | `/training-centers` | `/training-centers/{id}` | `/training-centers/{id}` |
| Profesores | `/teachers` | `/teachers/{id}` | `/teachers` | `/teachers/{id}` | `/teachers/{id}` |
| Cursos | `/courses` | `/courses/{id}` | `/courses` | `/courses/{id}` | `/courses/{id}` |
| Curso-profesor | `/course-teachers` | `/course-teachers/{id}` | `/course-teachers` | `/course-teachers/{id}` | `/course-teachers/{id}` |
| Computadoras | `/computers` | `/computers/{id}` | `/computers` | `/computers/{id}` | `/computers/{id}` |
| Aprendices | `/apprentices` | `/apprentices/{id}` | `/apprentices` | `/apprentices/{id}` | `/apprentices/{id}` |

### Métodos GET adicionales (estilo `api.bloger.test`)

- `GET /` — información de la API.
- `GET /areas?included=courses,courses.teachers` — relaciones (lista blanca por modelo).
- `GET /areas?filter[name]=software` — filtro `LIKE`.
- `GET /areas?sort=-name` — orden (`-` = descendente).
- `GET /areas?perPage=1` — paginación.
- `GET /consultas/areas-con-cursos`
- `GET /consultas/cursos-con-profesores`
- `GET /consultas/aprendices-por-curso`
- `GET /consultas/profesores-por-area`
- `GET /consultas/computadoras-con-aprendices`

Los mismos parámetros `included`, `filter`, `sort` y `perPage` funcionan en el
listado de cualquiera de los 7 recursos (campos permitidos definidos en cada modelo).

## Resultado de las pruebas

Ejecución local: **61 peticiones correctas, 0 fallidas**, incluyendo CRUD completo
de las 7 tablas, listados, detalle, filtros, orden, paginación, 5 consultas con
relaciones, validación (422) y recurso inexistente (404).
