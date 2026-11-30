# Evidencia de pruebas de la API InforUAT

Respuestas reales obtenidas con `php artisan serve` y MariaDB, ejecutando en orden las peticiones de `InforUAT.postman_collection.json` mediante un script.

## Listar cursos

`GET /api/courses` → **200**

Respuesta:
```json
[
  {
    "id": 2,
    "title": "Bases de Datos",
    "category": "Informática",
    "description": "Modelamiento y SQL.",
    "price": "18000.00",
    "duration": "1 semestre",
    "lessons": 30,
    "image": null,
    "is_active": true,
    "created_at": "2026-11-30T15:07:49.000000Z",
    "updated_at": "2026-11-30T15:07:49.000000Z"
  },
  {
    "id": 3,
    "title": "Cálculo II",
    "category": "Matemáticas",
    "description": null,
    "price": "12000.00",
    "duration": null,
    "lessons": 0,
    "image": null,
    "is_active": false,
    "created_at": "2026-11-30T15:07:49.000000Z",
    "updated_at": "2026-11-30T15:07:49.000000Z"
  },
  {
    "id": 1,
    "title": "Programación I",
    "category": "Informática",
    "description": "Fundamentos de programación.",
    "price": "15000.00",
    "duration": "1 semestre",
    "lessons": 32,
    "image": null,
    "is_active": true,
    "created_at": "2026-11-30T15:07:49.000000Z",
    "updated_at": "2026-11-30T15:07:49.000000Z"
  }
]
```

## Filtrar por categoría y activos

`GET /api/courses?category=Informática&active=1` → **200**

Respuesta:
```json
[
  {
    "id": 2,
    "title": "Bases de Datos",
    "category": "Informática",
    "description": "Modelamiento y SQL.",
    "price": "18000.00",
    "duration": "1 semestre",
    "lessons": 30,
    "image": null,
    "is_active": true,
    "created_at": "2026-11-30T15:07:49.000000Z",
    "updated_at": "2026-11-30T15:07:49.000000Z"
  },
  {
    "id": 1,
    "title": "Programación I",
    "category": "Informática",
    "description": "Fundamentos de programación.",
    "price": "15000.00",
    "duration": "1 semestre",
    "lessons": 32,
    "image": null,
    "is_active": true,
    "created_at": "2026-11-30T15:07:49.000000Z",
    "updated_at": "2026-11-30T15:07:49.000000Z"
  }
]
```

## Crear curso

`POST /api/courses` → **201**

Solicitud:
```json
{"title": "Redes de Computadores", "category": "Informática", "price": 14000, "lessons": 28}
```

Respuesta:
```json
{
  "id": 6,
  "title": "Redes de Computadores",
  "category": "Informática",
  "description": null,
  "price": "14000.00",
  "duration": null,
  "lessons": 28,
  "image": null,
  "is_active": true,
  "created_at": "2026-11-30T15:11:50.000000Z",
  "updated_at": "2026-11-30T15:11:50.000000Z"
}
```

## Consultar un curso

`GET /api/courses/6` → **200**

Respuesta:
```json
{
  "id": 6,
  "title": "Redes de Computadores",
  "category": "Informática",
  "description": null,
  "price": "14000.00",
  "duration": null,
  "lessons": 28,
  "image": null,
  "is_active": true,
  "created_at": "2026-11-30T15:11:50.000000Z",
  "updated_at": "2026-11-30T15:11:50.000000Z",
  "materials": []
}
```

## Actualizar curso

`PUT /api/courses/6` → **200**

Solicitud:
```json
{"price": 16000}
```

Respuesta:
```json
{
  "id": 6,
  "title": "Redes de Computadores",
  "category": "Informática",
  "description": null,
  "price": "16000.00",
  "duration": null,
  "lessons": 28,
  "image": null,
  "is_active": true,
  "created_at": "2026-11-30T15:11:50.000000Z",
  "updated_at": "2026-11-30T15:11:50.000000Z"
}
```

## Precio negativo (422)

`POST /api/courses` → **422**

Solicitud:
```json
{"title": "Error", "category": "Informática", "price": -1}
```

Respuesta:
```json
{
  "message": "El campo precio no puede ser menor que 0.",
  "errors": {
    "price": [
      "El campo precio no puede ser menor que 0."
    ]
  }
}
```

## Crear estudiante

`POST /api/users` → **201**

Solicitud:
```json
{"name": "Estudiante Demo", "email": "demo1796051510@example.com", "password": "password123"}
```

Respuesta:
```json
{
  "name": "Estudiante Demo",
  "email": "demo1796051510@example.com",
  "updated_at": "2026-11-30T15:11:50.000000Z",
  "created_at": "2026-11-30T15:11:50.000000Z",
  "id": 4
}
```

## Listar estudiantes

`GET /api/users` → **200**

Respuesta:
```json
[
  {
    "id": 1,
    "name": "Ana Pérez",
    "email": "ana@example.com",
    "email_verified_at": null,
    "created_at": "2026-11-30T15:07:48.000000Z",
    "updated_at": "2026-11-30T15:07:48.000000Z"
  },
  {
    "id": 4,
    "name": "Estudiante Demo",
    "email": "demo1796051510@example.com",
    "email_verified_at": null,
    "created_at": "2026-11-30T15:11:50.000000Z",
    "updated_at": "2026-11-30T15:11:50.000000Z"
  },
  {
    "id": 2,
    "name": "Luis Soto",
    "email": "luis@example.com",
    "email_verified_at": null,
    "created_at": "2026-11-30T15:07:49.000000Z",
    "updated_at": "2026-11-30T15:07:49.000000Z"
  }
]
```

## Consultar estudiante

`GET /api/users/4` → **200**

Respuesta:
```json
{
  "id": 4,
  "name": "Estudiante Demo",
  "email": "demo1796051510@example.com",
  "email_verified_at": null,
  "created_at": "2026-11-30T15:11:50.000000Z",
  "updated_at": "2026-11-30T15:11:50.000000Z"
}
```

## Actualizar estudiante

`PATCH /api/users/4` → **200**

Solicitud:
```json
{"name": "Estudiante Actualizado"}
```

Respuesta:
```json
{
  "id": 4,
  "name": "Estudiante Actualizado",
  "email": "demo1796051510@example.com",
  "email_verified_at": null,
  "created_at": "2026-11-30T15:11:50.000000Z",
  "updated_at": "2026-11-30T15:11:50.000000Z"
}
```

## Crear material

`POST /api/materials` → **201**

Solicitud:
```json
{"course_id": "6", "title": "Guía de subredes", "type": "guia", "file_url": "https://example.com/subredes.pdf"}
```

Respuesta:
```json
{
  "id": 4,
  "course_id": 6,
  "title": "Guía de subredes",
  "type": "guia",
  "file_url": "https://example.com/subredes.pdf",
  "description": null,
  "created_at": "2026-11-30T15:11:50.000000Z",
  "updated_at": "2026-11-30T15:11:50.000000Z"
}
```

## Listar por tipo

`GET /api/materials?type=guia` → **200**

Respuesta:
```json
[
  {
    "id": 1,
    "course_id": 1,
    "title": "Guía 1: Variables y ciclos",
    "type": "guia",
    "file_url": "https://example.com/guia-1.pdf",
    "description": null,
    "created_at": "2026-11-30T15:07:49.000000Z",
    "updated_at": "2026-11-30T15:07:49.000000Z"
  },
  {
    "id": 4,
    "course_id": 6,
    "title": "Guía de subredes",
    "type": "guia",
    "file_url": "https://example.com/subredes.pdf",
    "description": null,
    "created_at": "2026-11-30T15:11:50.000000Z",
    "updated_at": "2026-11-30T15:11:50.000000Z"
  }
]
```

## Consultar material

`GET /api/materials/4` → **200**

Respuesta:
```json
{
  "id": 4,
  "course_id": 6,
  "title": "Guía de subredes",
  "type": "guia",
  "file_url": "https://example.com/subredes.pdf",
  "description": null,
  "created_at": "2026-11-30T15:11:50.000000Z",
  "updated_at": "2026-11-30T15:11:50.000000Z",
  "course": {
    "id": 6,
    "title": "Redes de Computadores",
    "category": "Informática",
    "description": null,
    "price": "16000.00",
    "duration": null,
    "lessons": 28,
    "image": null,
    "is_active": true,
    "created_at": "2026-11-30T15:11:50.000000Z",
    "updated_at": "2026-11-30T15:11:50.000000Z"
  }
}
```

## Actualizar material

`PATCH /api/materials/4` → **200**

Solicitud:
```json
{"title": "Guía de subredes v2"}
```

Respuesta:
```json
{
  "id": 4,
  "course_id": 6,
  "title": "Guía de subredes v2",
  "type": "guia",
  "file_url": "https://example.com/subredes.pdf",
  "description": null,
  "created_at": "2026-11-30T15:11:50.000000Z",
  "updated_at": "2026-11-30T15:11:50.000000Z"
}
```

## Materiales de un curso

`GET /api/courses/6/materials` → **200**

Respuesta:
```json
[
  {
    "id": 4,
    "course_id": 6,
    "title": "Guía de subredes v2",
    "type": "guia",
    "file_url": "https://example.com/subredes.pdf",
    "description": null,
    "created_at": "2026-11-30T15:11:50.000000Z",
    "updated_at": "2026-11-30T15:11:50.000000Z"
  }
]
```

## Eliminar material

`DELETE /api/materials/4` → **204**

## Inscribir (el precio lo pone el sistema)

`POST /api/enrollments` → **201**

Solicitud:
```json
{"user_id": "4", "course_id": "6", "price_paid": 0}
```

Respuesta:
```json
{
  "id": 3,
  "user_id": 4,
  "course_id": 6,
  "status": "activa",
  "price_paid": "16000.00",
  "enrolled_at": "2026-11-30T15:11:50.000000Z",
  "created_at": "2026-11-30T15:11:50.000000Z",
  "updated_at": "2026-11-30T15:11:50.000000Z",
  "course": {
    "id": 6,
    "title": "Redes de Computadores",
    "category": "Informática",
    "description": null,
    "price": "16000.00",
    "duration": null,
    "lessons": 28,
    "image": null,
    "is_active": true,
    "created_at": "2026-11-30T15:11:50.000000Z",
    "updated_at": "2026-11-30T15:11:50.000000Z"
  },
  "user": {
    "id": 4,
    "name": "Estudiante Actualizado",
    "email": "demo1796051510@example.com",
    "email_verified_at": null,
    "created_at": "2026-11-30T15:11:50.000000Z",
    "updated_at": "2026-11-30T15:11:50.000000Z"
  }
}
```

## Inscripción duplicada (422)

`POST /api/enrollments` → **422**

Solicitud:
```json
{"user_id": "4", "course_id": "6"}
```

Respuesta:
```json
{
  "message": "El estudiante ya está inscrito en este curso.",
  "errors": {
    "course_id": [
      "El estudiante ya está inscrito en este curso."
    ]
  }
}
```

## Crear curso inactivo

`POST /api/courses` → **201**

Solicitud:
```json
{"title": "Curso Cerrado", "category": "Informática", "price": 1000, "is_active": false}
```

Respuesta:
```json
{
  "id": 7,
  "title": "Curso Cerrado",
  "category": "Informática",
  "description": null,
  "price": "1000.00",
  "duration": null,
  "lessons": 0,
  "image": null,
  "is_active": false,
  "created_at": "2026-11-30T15:11:50.000000Z",
  "updated_at": "2026-11-30T15:11:50.000000Z"
}
```

## Inscribir en curso inactivo (422)

`POST /api/enrollments` → **422**

Solicitud:
```json
{"user_id": "4", "course_id": "7"}
```

Respuesta:
```json
{
  "message": "El curso no está disponible para nuevas inscripciones.",
  "errors": {
    "course_id": [
      "El curso no está disponible para nuevas inscripciones."
    ]
  }
}
```

## Listar inscripciones activas

`GET /api/enrollments?status=activa` → **200**

Respuesta:
```json
[
  {
    "id": 1,
    "user_id": 1,
    "course_id": 1,
    "status": "activa",
    "price_paid": "15000.00",
    "enrolled_at": "2026-11-30T15:07:49.000000Z",
    "created_at": "2026-11-30T15:07:49.000000Z",
    "updated_at": "2026-11-30T15:07:49.000000Z",
    "user": {
      "id": 1,
      "name": "Ana Pérez",
      "email": "ana@example.com",
      "email_verified_at": null,
      "created_at": "2026-11-30T15:07:48.000000Z",
      "updated_at": "2026-11-30T15:07:48.000000Z"
    },
    "course": {
      "id": 1,
      "title": "Programación I",
      "category": "Informática",
      "description": "Fundamentos de programación.",
      "price": "15000.00",
      "duration": "1 semestre",
      "lessons": 32,
      "image": null,
      "is_active": true,
      "created_at": "2026-11-30T15:07:49.000000Z",
      "updated_at": "2026-11-30T15:07:49.000000Z"
    }
  },
  {
    "id": 3,
    "user_id": 4,
    "course_id": 6,
    "status": "activa",
    "price_paid": "16000.00",
    "enrolled_at": "2026-11-30T15:11:50.000000Z",
    "created_at": "2026-11-30T15:11:50.000000Z",
    "updated_at": "2026-11-30T15:11:50.000000Z",
    "user": {
      "id": 4,
      "name": "Estudiante Actualizado",
      "email": "demo1796051510@example.com",
      "email_verified_at": null,
      "created_at": "2026-11-30T15:11:50.000000Z",
      "updated_at": "2026-11-30T15:11:50.000000Z"
    },
    "course": {
      "id": 6,
      "title": "Redes de Computadores",
      "category": "Informática",
      "description": null,
      "price": "16000.00",
      "duration": null,
      "lessons": 28,
      "image": null,
      "is_active": true,
      "created_at": "2026-11-30T15:11:50.000000Z",
      "updated_at": "2026-11-30T15:11:50.000000Z"
    }
  }
]
```

## Consultar inscripción

`GET /api/enrollments/3` → **200**

Respuesta:
```json
{
  "id": 3,
  "user_id": 4,
  "course_id": 6,
  "status": "activa",
  "price_paid": "16000.00",
  "enrolled_at": "2026-11-30T15:11:50.000000Z",
  "created_at": "2026-11-30T15:11:50.000000Z",
  "updated_at": "2026-11-30T15:11:50.000000Z",
  "user": {
    "id": 4,
    "name": "Estudiante Actualizado",
    "email": "demo1796051510@example.com",
    "email_verified_at": null,
    "created_at": "2026-11-30T15:11:50.000000Z",
    "updated_at": "2026-11-30T15:11:50.000000Z"
  },
  "course": {
    "id": 6,
    "title": "Redes de Computadores",
    "category": "Informática",
    "description": null,
    "price": "16000.00",
    "duration": null,
    "lessons": 28,
    "image": null,
    "is_active": true,
    "created_at": "2026-11-30T15:11:50.000000Z",
    "updated_at": "2026-11-30T15:11:50.000000Z"
  }
}
```

## Cursos de un estudiante

`GET /api/users/4/courses` → **200**

Respuesta:
```json
[
  {
    "id": 6,
    "title": "Redes de Computadores",
    "category": "Informática",
    "description": null,
    "price": "16000.00",
    "duration": null,
    "lessons": 28,
    "image": null,
    "is_active": true,
    "created_at": "2026-11-30T15:11:50.000000Z",
    "updated_at": "2026-11-30T15:11:50.000000Z",
    "pivot": {
      "user_id": 4,
      "course_id": 6,
      "status": "activa",
      "price_paid": "16000.00",
      "enrolled_at": "2026-11-30 15:11:50",
      "created_at": "2026-11-30T15:11:50.000000Z",
      "updated_at": "2026-11-30T15:11:50.000000Z"
    }
  }
]
```

## Borrar curso con inscripción activa (409)

`DELETE /api/courses/6` → **409**

Respuesta:
```json
{
  "message": "No se puede eliminar un curso con inscripciones activas."
}
```

## Cancelar inscripción

`PATCH /api/enrollments/3` → **200**

Solicitud:
```json
{"status": "cancelada"}
```

Respuesta:
```json
{
  "id": 3,
  "user_id": 4,
  "course_id": 6,
  "status": "cancelada",
  "price_paid": "16000.00",
  "enrolled_at": "2026-11-30T15:11:50.000000Z",
  "created_at": "2026-11-30T15:11:50.000000Z",
  "updated_at": "2026-11-30T15:11:50.000000Z",
  "user": {
    "id": 4,
    "name": "Estudiante Actualizado",
    "email": "demo1796051510@example.com",
    "email_verified_at": null,
    "created_at": "2026-11-30T15:11:50.000000Z",
    "updated_at": "2026-11-30T15:11:50.000000Z"
  },
  "course": {
    "id": 6,
    "title": "Redes de Computadores",
    "category": "Informática",
    "description": null,
    "price": "16000.00",
    "duration": null,
    "lessons": 28,
    "image": null,
    "is_active": true,
    "created_at": "2026-11-30T15:11:50.000000Z",
    "updated_at": "2026-11-30T15:11:50.000000Z"
  }
}
```

## Eliminar inscripción

`DELETE /api/enrollments/3` → **204**

## Eliminar curso

`DELETE /api/courses/6` → **204**

## Eliminar curso inactivo

`DELETE /api/courses/7` → **204**

## Eliminar estudiante

`DELETE /api/users/4` → **204**

## Curso inexistente (404)

`GET /api/courses/6` → **404**

Respuesta:
```json
{
  "message": "Recurso no encontrado."
}
```
