# InforUAT API

Back-End de **InforUAT**, un gestor de asignaturas, guías, certámenes y material de apoyo para estudiantes de Ingeniería Civil Informática. Es la continuación del proyecto de la Evaluación 1 de Desarrollo Web (Front-End en React, en un repositorio independiente).

La API REST permite administrar cursos, materiales de apoyo, estudiantes e inscripciones, con persistencia en base de datos y respuestas en JSON. Queda preparada para integrarse con el Front-End en una etapa posterior. No incluye autenticación.

## Tecnologías

- PHP 8.2 o superior
- Laravel 12
- Composer
- MySQL o MariaDB
- Eloquent ORM
- PHPUnit (pruebas automáticas, sobre SQLite en memoria)
- Colección de peticiones en formato Postman

## Arquitectura

```
Petición HTTP → routes/api.php → Form Request (validación) → Controlador → Modelo Eloquent → Base de datos
```

| Carpeta o archivo | Contenido |
|---|---|
| `routes/api.php` | Rutas de la API |
| `app/Http/Controllers/Api/` | Controladores |
| `app/Http/Requests/` | Validaciones |
| `app/Models/` | Modelos y relaciones |
| `database/migrations/` | Estructura de las tablas |
| `database/seeders/` | Datos de ejemplo |
| `bootstrap/app.php` | Registro de rutas y errores en JSON |

## Modelos y relaciones

| Modelo | Tabla | Campos principales |
|---|---|---|
| `Course` | `courses` | `title`, `category`, `description`, `price`, `duration`, `lessons`, `image`, `is_active` |
| `Material` | `materials` | `course_id`, `title`, `type`, `file_url`, `description` |
| `Enrollment` | `enrollments` | `user_id`, `course_id`, `status`, `price_paid`, `enrolled_at` |
| `User` | `users` | `name`, `email`, `password` |

| Relación | Tipo |
|---|---|
| `Course` → `Material` | `hasMany` / `belongsTo` |
| `Course` → `Enrollment` | `hasMany` / `belongsTo` |
| `User` → `Enrollment` | `hasMany` / `belongsTo` |
| `User` ↔ `Course` | `belongsToMany` mediante `enrollments`, con datos pivote |

Las claves foráneas `course_id` y `user_id` usan borrado en cascada. La tabla `enrollments` tiene una restricción única sobre `user_id` y `course_id`.

## Reglas de negocio

1. **Sin inscripciones duplicadas:** un estudiante no puede inscribirse dos veces en el mismo curso (`422`). Esto incluye inscripciones canceladas: para retomarlas se cambia su estado o se eliminan.
2. **Cursos inactivos:** no aceptan nuevas inscripciones ni permiten reactivar las canceladas o completadas (`422`).
3. **Precio automático:** `price_paid` se copia del precio del curso al inscribirse. El valor que envíe el cliente se ignora.
4. **Protección de cursos:** un curso con inscripciones activas no se puede eliminar (`409`).

## Instalación

### 1. Requisitos

Tener instalados PHP, Composer y MySQL o MariaDB. PHP necesita las extensiones `iconv`, `mbstring` y `pdo_mysql`, además de `pdo_sqlite` para las pruebas automáticas. En algunas distribuciones, como Arch Linux, hay que activarlas en `php.ini`.

### 2. Clonar e instalar dependencias

```bash
git clone https://github.com/HaroldTius/Evaluacion2.git
cd Evaluacion2
composer install
```

### 3. Configurar el entorno

```bash
cp .env.example .env
php artisan key:generate
```

### 4. Crear la base de datos

Ejecutar en la consola de MySQL o MariaDB:

```sql
CREATE DATABASE inforuat CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Luego ajustar en `.env` las credenciales de su instalación:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=inforuat
DB_USERNAME=root
DB_PASSWORD=
```

En instalaciones de MariaDB donde `root` solo permite entrar desde el sistema, se debe crear un usuario propio con permisos sobre `inforuat` y usarlo en `.env`.

### 5. Ejecutar migraciones

```bash
php artisan migrate
```

Opcionalmente, cargar datos de ejemplo:

```bash
php artisan db:seed
```

### 6. Levantar el servidor

```bash
php artisan serve
```

La API queda disponible en `http://127.0.0.1:8000/api`.

## Endpoints

### Cursos

| Método | Ruta | Descripción |
|---|---|---|
| GET | `/api/courses` | Listar cursos. Filtros: `category`, `active` (1 o 0), `search` (título) |
| POST | `/api/courses` | Crear un curso |
| GET | `/api/courses/{id}` | Consultar un curso con sus materiales |
| PUT / PATCH | `/api/courses/{id}` | Actualizar un curso |
| DELETE | `/api/courses/{id}` | Eliminar un curso |
| GET | `/api/courses/{id}/materials` | Materiales de un curso |

### Materiales

| Método | Ruta | Descripción |
|---|---|---|
| GET | `/api/materials` | Listar materiales. Filtros: `type`, `course_id` |
| POST | `/api/materials` | Crear un material |
| GET | `/api/materials/{id}` | Consultar un material con su curso |
| PUT / PATCH | `/api/materials/{id}` | Actualizar un material |
| DELETE | `/api/materials/{id}` | Eliminar un material |

### Inscripciones

| Método | Ruta | Descripción |
|---|---|---|
| GET | `/api/enrollments` | Listar inscripciones. Filtros: `status`, `user_id`, `course_id` |
| POST | `/api/enrollments` | Inscribir un estudiante en un curso |
| GET | `/api/enrollments/{id}` | Consultar una inscripción |
| PUT / PATCH | `/api/enrollments/{id}` | Cambiar el estado |
| DELETE | `/api/enrollments/{id}` | Eliminar una inscripción |

### Estudiantes

| Método | Ruta | Descripción |
|---|---|---|
| GET | `/api/users` | Listar estudiantes |
| POST | `/api/users` | Crear un estudiante |
| GET | `/api/users/{id}` | Consultar un estudiante |
| PUT / PATCH | `/api/users/{id}` | Actualizar un estudiante |
| DELETE | `/api/users/{id}` | Eliminar un estudiante y sus inscripciones |
| GET | `/api/users/{id}/courses` | Cursos de un estudiante |

En las actualizaciones, tanto `PUT` como `PATCH` aceptan enviar solo los campos que cambian. En inscripciones, `status` es obligatorio.

## Validaciones

Campos al crear un registro:

| Recurso | Obligatorios | Opcionales |
|---|---|---|
| Curso | `title` (máx. 150), `category` (máx. 100), `price` (0 a 99999999.99) | `description` (máx. 5000), `duration` (máx. 50), `lessons` (0 a 1000), `image` (máx. 255), `is_active` |
| Material | `course_id` (existente), `title` (máx. 150), `file_url` (URL, máx. 255) | `type`, `description` (máx. 5000) |
| Inscripción | `user_id` (existente), `course_id` (existente) | `status` |
| Estudiante | `name` (máx. 255), `email` (válido y único), `password` (mín. 8) | — |

- `type`: `pdf` (por defecto), `guia`, `certamen`, `apunte`, `video` o `enlace`.
- `status`: `activa` (por defecto), `completada` o `cancelada`.

La contraseña se guarda cifrada con hash y nunca aparece en las respuestas.

## Ejemplos de solicitudes

Los identificadores son de ejemplo. En terminal se pueden usar con `curl`.

### Crear un curso

```bash
curl -X POST http://127.0.0.1:8000/api/courses \
  -H "Content-Type: application/json" \
  -d '{"title":"Redes de Computadores","category":"Informática","price":14000,"lessons":28}'
```

### Listar cursos activos de una categoría

```bash
curl -G http://127.0.0.1:8000/api/courses \
  --data-urlencode "category=Informática" -d "active=1"
```

### Actualizar el precio

```bash
curl -X PATCH http://127.0.0.1:8000/api/courses/1 \
  -H "Content-Type: application/json" \
  -d '{"price":16000}'
```

### Agregar un material

```bash
curl -X POST http://127.0.0.1:8000/api/materials \
  -H "Content-Type: application/json" \
  -d '{"course_id":1,"title":"Certamen 2","type":"certamen","file_url":"https://example.com/certamen-2.pdf"}'
```

### Crear un estudiante

```bash
curl -X POST http://127.0.0.1:8000/api/users \
  -H "Content-Type: application/json" \
  -d '{"name":"Carla Díaz","email":"carla@example.com","password":"password123"}'
```

### Inscribir un estudiante

```bash
curl -X POST http://127.0.0.1:8000/api/enrollments \
  -H "Content-Type: application/json" \
  -d '{"user_id":2,"course_id":1}'
```

### Cancelar una inscripción

```bash
curl -X PATCH http://127.0.0.1:8000/api/enrollments/1 \
  -H "Content-Type: application/json" \
  -d '{"status":"cancelada"}'
```

### Eliminar un material

```bash
curl -X DELETE http://127.0.0.1:8000/api/materials/1
```

## Respuestas HTTP

| Código | Significado |
|---|---|
| 200 | Consulta o actualización correcta |
| 201 | Registro creado |
| 204 | Registro eliminado |
| 404 | Recurso no encontrado |
| 405 | Método no permitido en esa ruta |
| 409 | La acción choca con una regla de negocio |
| 422 | Datos inválidos |

Ejemplo de error de validación (`422`):

```json
{
  "message": "El campo precio no puede ser menor que 0.",
  "errors": {
    "price": ["El campo precio no puede ser menor que 0."]
  }
}
```

## Pruebas

### Pruebas automáticas

```bash
php artisan test
```

Usan SQLite en memoria, por lo que no modifican la base de datos MySQL.

### Pruebas de los endpoints

1. Levantar el servidor con `php artisan serve`.
2. Importar [`docs/InforUAT.postman_collection.json`](docs/InforUAT.postman_collection.json) en Postman o en una herramienta compatible.
3. Ejecutar las peticiones **en orden**, porque cada una usa identificadores creados por las anteriores. En Postman se puede usar *Run collection*.

### Evidencia

- [`docs/evidencia-api.md`](docs/evidencia-api.md): solicitudes y respuestas reales contra MariaDB.
- [`docs/capturas/`](docs/capturas/): imágenes de cada resultado.

Esta evidencia se generó con un script que ejecuta en orden las peticiones de la colección. Las imágenes son un reporte de ese script, no pantallas de Postman.

| Caso | Captura |
|---|---|
| Precio calculado por el sistema | [17](docs/capturas/17-inscribir-el-precio-lo-pone-el-sistema.png) |
| Precio negativo (422) | [06](docs/capturas/06-precio-negativo-422.png) |
| Inscripción duplicada (422) | [18](docs/capturas/18-inscripcion-duplicada-422.png) |
| Curso inactivo (422) | [20](docs/capturas/20-inscribir-en-curso-inactivo-422.png) |
| Eliminación bloqueada (409) | [24](docs/capturas/24-borrar-curso-con-inscripcion-activa-409.png) |
| Recurso inexistente (404) | [30](docs/capturas/30-curso-inexistente-404.png) |

## Uso de inteligencia artificial

La declaración está en [`USO_IA.md`](USO_IA.md).
