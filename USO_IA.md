# Declaración de uso de inteligencia artificial

## Herramienta utilizada

**Claude Code** (Anthropic), como asistente de desarrollo.

## Uso estimado por archivo

Los porcentajes son estimaciones de cuánto del código fue generado con IA. No son mediciones automáticas.

El trabajo se dividió en seis etapas: Harold Mora estuvo a cargo de las etapas 1 a 3, y las etapas 4 a 6 las desarrolló Jaruza.

| Archivo | Uso estimado de IA | Descripción |
|---|---|---|
| `config/` y `.env.example` | ~35% | Configuración inicial y conexión a MySQL (`inforuat`) |
| `database/migrations/` | ~45% | Tablas, claves foráneas y restricción única |
| `app/Models/` (atributos, casts y relaciones) | ~55% | Modelos base de la etapa 3 (`Course`, `Material`, `Enrollment`, `User`) |
| `app/Models/` (constantes y precio automático) | 100% | Agregados de la etapa 4 generados con IA |
| `app/Http/Requests/` | 100% | Validaciones, mensajes y reglas de inscripción |
| `app/Http/Controllers/Api/` | 100% | CRUD, filtros y regla de eliminación de cursos |
| `routes/api.php` y `bootstrap/app.php` | 100% | Rutas y errores en JSON |
| `database/seeders/` | 100% | Datos de ejemplo |
| `tests/Feature/ApiTest.php` | 100% | Pruebas automáticas |
| `docs/` | 100% | Colección, evidencia y capturas generadas por script |
| `README.md` y `USO_IA.md` | 100% | Redacción inicial con IA |

## Preguntas

### ¿En qué aspectos del proyecto utilizaron inteligencia artificial?

En las etapas 4 a 6 la usamos para generar las validaciones y reglas de negocio, los controladores, las rutas, el seeder, las pruebas, la evidencia de la API y la documentación. También para resolver problemas del entorno local, como las extensiones de PHP, la conexión a la base de datos y el acceso a GitHub.

**Harold Mora (etapas 1 a 3):**
- **Etapa 1 — Configuración inicial de Laravel y conexión a MySQL (`inforuat`) (~35% IA / 65% desarrollo propio):** Uso puntual de IA para verificar parámetros de `.env`/`.env.example` y comandos rápidos de comprobación de conexión; la instalación local, creación de la base de datos en MySQL y gestión del repositorio GitHub se realizaron de forma directa.
- **Etapa 2 — Diseño relacional, migraciones y claves foráneas (`courses`, `materials`, `enrollments`) (~45% IA / 55% desarrollo propio):** Apoyo de IA en la sintaxis precisa del `Schema` builder de Laravel y validación de tipos de columnas (`decimal`, `boolean`, `timestamp`) para MariaDB/MySQL.
- **Etapa 3 — Modelos Eloquent, asignación masiva y relaciones (`Course`, `Material`, `Enrollment`, `User`) (~55% IA / 45% desarrollo propio):** Mayor apoyo de IA para agilizar la estructura repetitiva de `$fillable`, `casts()` y las definiciones de relaciones (`hasMany`, `belongsTo` y `belongsToMany` con `withPivot`).

**Jomni Ruiz (etapas 4 a 6):**
- Hice preguntas a la IA para entender el funcionamiento del proyecto y sus bloques de código, y le pedí actividades para poner a prueba lo que iba aprendiendo. Al estudiar el borrado en cascada, cuestioné qué pasaría con las inscripciones y detecté el riesgo de perder el historial; la IA lo confirmó.

### ¿Qué partes del código fueron desarrolladas principalmente por ustedes?

El código de las etapas 4 a 6 fue generado principalmente con IA. Nuestra participación en ellas consistió en definir qué se debía hacer según la pauta, dividir el trabajo por etapas y gestionar el repositorio.

**Harold Mora (etapas 1 a 3):**
- La configuración del entorno local, creación de la base de datos `inforuat` en MySQL/XAMPP, inicialización del repositorio y flujo de commits/pushes hacia GitHub.
- El diseño del modelo relacional de InforUAT (entidades `courses`, `materials` y `enrollments` conectadas con `users`), la definición de reglas de integridad referencial (`onDelete('cascade')`) y la restricción compuesta `unique(['user_id', 'course_id'])` según la lógica del sistema.
- La revisión y ajuste manual de cada modelo Eloquent y sus métodos de relación para asegurar coincidencia exacta con las tablas y columnas migradas.

### ¿Qué errores o problemas encontraron en las respuestas generadas por IA?

Estos problemas aparecieron durante el desarrollo asistido. Los errores de código se detectaron en las revisiones y pruebas hechas con la misma herramienta.

- Una validación permitía enviar `lessons` vacío, aunque la columna no lo admite. Habría causado un error 500. Se corrigió la regla.
- Un número de clases muy grande o una descripción muy larga pasaban la validación y causaban un error 500 en MariaDB. Las pruebas con SQLite no lo detectaban. Se agregaron límites máximos y una prueba.
- El seeder base de Laravel usa `WithoutModelEvents`, que habría desactivado el cálculo automático del precio. Se quitó al generar los datos de ejemplo.
- La regla de cursos inactivos solo se revisaba al crear, así que una inscripción cancelada se podía reactivar en un curso cerrado. Se agregó la validación al actualizar y una prueba.
- En la etapa 4, el asistente hizo el commit y lo intentó subir antes de que revisáramos el código. Desde entonces los commits los hacemos nosotros.

**Harold Mora (etapas 1 a 3):**
- En la etapa 1, la conexión de Laravel con MariaDB falló inicialmente porque faltaba el ejecutable del servidor (`mysqld.exe`) en la instalación local de XAMPP y `php artisan db:show` arrojaba error con `performance_schema.session_status`; se restauró el binario correspondiente y se validó la conexión directamente mediante PDO en Tinker.
- En la etapa 3, al probar las relaciones por consola en PowerShell, la expansión de variables con `$` provocó errores de sintaxis hasta ajustar el escapado de comillas simples.

**Jomni Ruiz:** Estudiando el borrado en cascada me di cuenta de que, al eliminar un curso sin inscripciones activas, también se perdían las completadas y canceladas. Lo documentamos como limitación; una mejora sería impedir borrar cursos con cualquier inscripción."

### ¿Cómo verificaron que el código sugerido funcionaba correctamente?

Con ayuda del asistente se hicieron estas verificaciones:

- Pruebas automáticas con PHPUnit (`php artisan test`) para el CRUD, las validaciones, los filtros y las reglas de negocio.
- Ejecución de las peticiones de la colección contra el servidor local y MariaDB, revisando los códigos HTTP.
- Pruebas con valores inválidos y extremos para buscar errores 500.

**Harold Mora (etapas 1 a 3):**
- Comprobación de la conexión PDO a `inforuat` desde `php artisan tinker`.
- Ejecución de `php artisan migrate` sobre MySQL e inspección directa de tablas, tipos de columnas y claves foráneas en `INFORMATION_SCHEMA.KEY_COLUMN_USAGE`.
- Instanciación y verificación de los tipos de retorno de cada relación Eloquent (`HasMany`, `BelongsTo`, `BelongsToMany`) desde Tinker.

### ¿Qué conocimientos adquirieron durante el desarrollo?

**Harold Mora (etapas 1 a 3):**
- Separación de responsabilidades entre variables de entorno locales (`.env` excluido del repositorio) y plantillas públicas (`.env.example`) para un despliegue seguro.
- Diseño de migraciones relacionales en Laravel con claves foráneas en cascada (`onDelete('cascade')`) y restricciones compuestas de unicidad (`unique(['user_id', 'course_id'])`) para evitar inscripciones duplicadas.
- Implementación del patrón Active Record en Eloquent: protección contra asignación masiva (`$fillable`), casteo automático de tipos (`casts()`) y relaciones `hasMany`, `belongsTo` y `belongsToMany` con atributos pivote (`withPivot`).

**Jomni Ruiz (etapas 4 a 6):**
- Aprendí a distinguir los métodos HTTP: GET para consultar, POST para crear, PATCH para modificar y DELETE para eliminar.
- Entendí mejor los códigos de éxito y de error: 404 indica que no se encontró lo solicitado, 405 que el método no está permitido en esa ruta, 409 que hay un conflicto con la situación actual y 422 que los datos fueron rechazados.
- Entendí que el back-end de InforUAT gestiona cursos, materiales, estudiantes e inscripciones, valida los datos y aplica reglas, como impedir inscripciones duplicadas o en cursos inactivos.
- Aprendí que las migraciones definen la estructura de las tablas y que las claves foráneas relacionan registros. Por ejemplo, un material con `course_id = 2` pertenece al curso con id 2. También entendí que el borrado en cascada puede eliminar registros relacionados.
- Todavía necesito practicar las migraciones y seguir estudiando los temas que faltan.
