# Declaración de uso de inteligencia artificial

## Herramienta utilizada

**Claude Code** (Anthropic), como asistente de desarrollo.

## Uso estimado por archivo

Los porcentajes son estimaciones de cuánto del código fue generado con IA. No son mediciones automáticas.

El trabajo se dividió en seis etapas: Harold Mora estuvo a cargo de las etapas 1 a 3, y las etapas 4 a 6 las desarrolló Jaruza.

| Archivo | Uso estimado de IA | Descripción |
|---|---|---|
| `config/` y `.env.example` | ✏️ COMPLETAR (Harold) | Configuración inicial y conexión a MySQL |
| `database/migrations/` | ✏️ COMPLETAR (Harold) | Tablas, claves foráneas y restricción única |
| `app/Models/` (atributos, casts y relaciones) | ✏️ COMPLETAR (Harold) | Modelos base de la etapa 3 |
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

✏️ COMPLETAR (Harold): uso de IA en las etapas 1 a 3.

### ¿Qué partes del código fueron desarrolladas principalmente por ustedes?

El código de las etapas 4 a 6 fue generado principalmente con IA. Nuestra participación en ellas consistió en definir qué se debía hacer según la pauta, dividir el trabajo por etapas y gestionar el repositorio.

✏️ COMPLETAR: cambios o código hechos por cada integrante, incluidas las etapas 1 a 3.

### ¿Qué errores o problemas encontraron en las respuestas generadas por IA?

Estos problemas aparecieron durante el desarrollo asistido. Los errores de código se detectaron en las revisiones y pruebas hechas con la misma herramienta.

- Una validación permitía enviar `lessons` vacío, aunque la columna no lo admite. Habría causado un error 500. Se corrigió la regla.
- Un número de clases muy grande o una descripción muy larga pasaban la validación y causaban un error 500 en MariaDB. Las pruebas con SQLite no lo detectaban. Se agregaron límites máximos y una prueba.
- El seeder base de Laravel usa `WithoutModelEvents`, que habría desactivado el cálculo automático del precio. Se quitó al generar los datos de ejemplo.
- La regla de cursos inactivos solo se revisaba al crear, así que una inscripción cancelada se podía reactivar en un curso cerrado. Se agregó la validación al actualizar y una prueba.
- En la etapa 4, el asistente hizo el commit y lo intentó subir antes de que revisáramos el código. Desde entonces los commits los hacemos nosotros.

✏️ COMPLETAR: otros problemas que hayan encontrado al revisar.

### ¿Cómo verificaron que el código sugerido funcionaba correctamente?

Con ayuda del asistente se hicieron estas verificaciones:

- Pruebas automáticas con PHPUnit (`php artisan test`) para el CRUD, las validaciones, los filtros y las reglas de negocio.
- Ejecución de las peticiones de la colección contra el servidor local y MariaDB, revisando los códigos HTTP.
- Pruebas con valores inválidos y extremos para buscar errores 500.

✏️ COMPLETAR: lo que verificó cada integrante por su cuenta (revisión del código, pruebas en Postman o Insomnia).

### ¿Qué conocimientos adquirieron durante el desarrollo?

✏️ COMPLETAR: cada integrante debe escribirlo con sus palabras.
