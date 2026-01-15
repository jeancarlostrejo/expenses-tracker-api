# Expense Tracker API (Laravel)

API REST construida con Laravel 12 que permite a usuarios autenticados registrar y gestionar sus gastos (Expenses), organizarlos por categorías (Categories) y generar distintos tipos de reportes (por categoría, por rango de fechas y por año/mes). La autenticación se realiza mediante tokens usando Laravel Sanctum.

---

## Requisitos

-   PHP ^8.2
-   Composer
-   Base de datos compatible con Laravel (MySQL, PostgreSQL, SQLite, etc.)

---

## Instalación y configuración

### 1. Obtener el proyecto

Clonar el repositorio:

```bash
git clone <URL_DEL_REPOSITORIO> expense-tracker-api
cd expense-tracker-api
```

O descargar el `.zip` desde tu hosting (GitHub/GitLab, etc.), extraerlo y entrar en la carpeta del proyecto:

```bash
cd expense-tracker-api
```

### 2. Instalar dependencias de PHP

```bash
composer install
```

### 3. Copiar archivo de entorno y generar key

```bash
cp .env.example .env  # En Windows puedes copiar el archivo manualmente
php artisan key:generate
```

### 4. Configurar la base de datos

Editar `.env` y ajustar las variables de conexión:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=expense_tracker
DB_USERNAME=tu_usuario
DB_PASSWORD=tu_password
```

Crear la base de datos vacía en tu motor (MySQL, PostgreSQL, etc.) antes de ejecutar las migraciones.

### 5. Ejecutar migraciones y seeders

```bash
php artisan migrate --seed
```

Esto:

-   Crea las tablas de usuarios, categorías, gastos, tokens personales, etc.
-   Ejecuta `DatabaseSeeder`, que:
    -   Crea 5 usuarios de prueba.
    -   Genera 5 categorías por cada usuario.
    -   Genera 7 gastos por cada categoría/usuario.

### 6. Levantar el servidor

```bash
php artisan serve
```

La API estará disponible en:

-   `http://127.0.0.1:8000`

Todos los endpoints de la API están bajo el prefijo `api/`, por lo que, por ejemplo:

-   `http://127.0.0.1:8000/api/auth/register`
-   `http://127.0.0.1:8000/api/expenses`

---

## Autenticación

La autenticación se maneja con Laravel Sanctum usando tokens tipo Bearer.

### Endpoints de autenticación

Base: `/api/auth`

#### 1. Registro de usuario

-   Método: `POST`
-   URL: `/api/auth/register`
-   Body (JSON):

```json
{
    "name": "Juan Pérez",
    "email": "juan@example.com",
    "password": "password",
    "password_confirmation": "password"
}
```

-   Respuesta 201 (CREATED):

```json
{
    "user": {
        "id": 1,
        "name": "Juan Pérez",
        "email": "juan@example.com",
        "created_at": "15-01-2026 10:30:00",
        "updated_at": "15-01-2026 10:30:00"
    },
    "access_token": "1|XXXXXXXXXXXXXXXXXXXX",
    "token_type": "Bearer"
}
```

#### 2. Login

-   Método: `POST`
-   URL: `/api/auth/login`
-   Body (JSON):

```json
{
    "email": "juan@example.com",
    "password": "password"
}
```

-   Respuesta 200 (OK):

```json
{
    "user": {
        "id": 1,
        "name": "Juan Pérez",
        "email": "juan@example.com",
        "created_at": "15-01-2026 10:30:00",
        "updated_at": "15-01-2026 10:30:00"
    },
    "access_token": "1|XXXXXXXXXXXXXXXXXXXX",
    "token_type": "Bearer"
}
```

-   Respuesta 401 (UNAUTHORIZED) para credenciales inválidas:

```json
{
    "message": "Invalid login credentials"
}
```

#### 3. Logout

-   Método: `POST`
-   URL: `/api/auth/logout`
-   Headers:

```http
Authorization: Bearer <access_token>
```

-   Respuesta 204 (NO CONTENT):

```json
null
```

---

## Categorías (Categories)

Las categorías pertenecen a un usuario. Cada usuario solo puede ver y gestionar sus propias categorías.

### Modelo principal

Tabla `categories`:

-   `id`: integer
-   `name`: string
-   `user_id`: referencia a usuarios
-   `color`: string nullable (por ejemplo, valores de color tipo `#FF0000` o un nombre de color)
-   Timestamps `created_at`, `updated_at`

### Recursos de API

Base: `/api/categories`

Todos los endpoints requieren autenticación Sanctum:

```http
Authorization: Bearer <access_token>
```

### 1. Listar categorías

-   Método: `GET`
-   URL: `/api/categories`

Devuelve las categorías del usuario autenticado paginadas.

-   Respuesta 200 (OK):

```json
{
    "data": [
        {
            "id": 1,
            "name": "Alimentación",
            "color": "#FF0000",
            "user": {
                "id": 1,
                "name": "Juan Pérez",
                "email": "juan@example.com"
            },
            "created_at": "15-01-2026",
            "updated_at": "15-01-2026 10:30:00"
        }
    ],
    "links": {
        "first": "http://127.0.0.1:8000/api/categories/categories?page=1",
        "last": "http://127.0.0.1:8000/api/categories/categories?page=1",
        "prev": null,
        "next": null
    },
    "meta": {
        "current_page": 1,
        "from": 1,
        "last_page": 1,
        "path": "http://127.0.0.1:8000/api/categories/categories",
        "per_page": 15,
        "to": 1,
        "total": 1
    }
}
```

### 2. Crear categoría

-   Método: `POST`
-   URL: `/api/categories`
-   Body (JSON):

```json
{
    "name": "Transporte",
    "color": "#00FF00"
}
```

Validación:

-   `name`: requerido, string, máximo 255.
-   `color`: opcional, string, máximo 10.

-   Respuesta 201 (CREATED):

```json
{
    "id": 2,
    "name": "Transporte",
    "color": "#00FF00",
    "user": {
        "id": 1,
        "name": "Juan Pérez",
        "email": "juan@example.com"
    },
    "created_at": "15-01-2026",
    "updated_at": "15-01-2026 11:00:00"
}
```

### 3. Ver detalle de categoría

-   Método: `GET`
-   URL: `/api/categories/{id}`

Ejemplo:

```http
GET /api/categories/categories/2
```

-   Respuesta 200 (OK):

```json
{
    "id": 2,
    "name": "Transporte",
    "color": "#00FF00",
    "user": {
        "id": 1,
        "name": "Juan Pérez",
        "email": "juan@example.com"
    },
    "created_at": "15-01-2026",
    "updated_at": "15-01-2026 11:00:00"
}
```

### 4. Actualizar categoría

-   Método: `PATCH` (o `PUT`)
-   URL: `/api/categories/{id}`
-   Body (JSON) parcial:

```json
{
    "name": "Transporte público",
    "color": "#008000"
}
```

Validación:

-   `name`: `sometimes|required|string|max:255`
-   `color`: `sometimes|nullable|string|max:10`

-   Respuesta 200 (OK):

```json
{
    "id": 2,
    "name": "Transporte público",
    "color": "#008000",
    "user": {
        "id": 1,
        "name": "Juan Pérez",
        "email": "juan@example.com"
    },
    "created_at": "15-01-2026",
    "updated_at": "15-01-2026 11:10:00"
}
```

### 5. Eliminar categoría

-   Método: `DELETE`
-   URL: `/api/categories/categories/{id}`

-   Respuesta 204 (NO CONTENT):

```json
null
```

---

## Gastos (Expenses)

Un gasto pertenece a un usuario y a una categoría.

### Modelo principal

Tabla `expenses` (campos principales):

-   `id`
-   `category_id`
-   `amount` (decimal:2)
-   `date` (date)
-   `description` (nullable)
-   `user_id`
-   Timestamps

### Recurso JSON

Ejemplo de estructura devuelta por `ExpenseResource`:

```json
{
    "id": 10,
    "user": {
        "id": 1,
        "name": "Juan Pérez",
        "email": "juan@example.com"
    },
    "category": {
        "id": 2,
        "name": "Transporte",
        "color": "#00FF00",
        "user": { "id": 1, "name": "Juan Pérez", "email": "juan@example.com" },
        "created_at": "15-01-2026",
        "updated_at": "15-01-2026 11:00:00"
    },
    "amount": "150.50",
    "date": "15-01-2026",
    "description": "Taxi al trabajo",
    "created_at": "15-01-2026 11:05:00",
    "updated_at": "15-01-2026 11:05:00"
}
```

### Rutas principales

Base: `/api/expenses` (con middleware `auth:sanctum`).

-   `GET /api/expenses` → listar gastos
-   `POST /api/expenses` → crear gasto
-   `GET /api/expenses/{expense}` → ver detalle
-   `PATCH /api/expenses/{expense}` → actualizar
-   `DELETE /api/expenses/{expense}` → eliminar

Todos requieren encabezado:

```http
Authorization: Bearer <access_token>
```

### 1. Listar gastos

-   Método: `GET`
-   URL: `/api/expenses`

-   Respuesta 200:

```json
{
    "data": [
        {
            "id": 10,
            "user": {
                "id": 1,
                "name": "Juan Pérez",
                "email": "juan@example.com"
            },
            "category": {
                "id": 2,
                "name": "Transporte",
                "color": "#00FF00",
                "user": {
                    "id": 1,
                    "name": "Juan Pérez",
                    "email": "juan@example.com"
                },
                "created_at": "15-01-2026",
                "updated_at": "15-01-2026 11:00:00"
            },
            "amount": "150.50",
            "date": "15-01-2026",
            "description": "Taxi al trabajo",
            "created_at": "15-01-2026 11:05:00",
            "updated_at": "15-01-2026 11:05:00"
        }
    ]
}
```

### 2. Crear gasto

-   Método: `POST`
-   URL: `/api/expenses`
-   Body (JSON):

```json
{
    "category_id": 2,
    "amount": 150.5,
    "date": "2026-01-15",
    "description": "Taxi al centro comercial"
}
```

Validación:

-   `category_id`: required, `exists:categories,id`
-   `amount`: required, numeric, `min:1`
-   `date`: required, date, `before_or_equal:today`
-   `description`: nullable, string, max:255

-   Respuesta 201 (CREATED):

```json
{
    "id": 11,
    "user": {
        "id": 1,
        "name": "Juan Pérez",
        "email": "juan@example.com"
    },
    "category": {
        "id": 2,
        "name": "Transporte",
        "color": "#00FF00",
        "user": { "id": 1, "name": "Juan Pérez", "email": "juan@example.com" },
        "created_at": "15-01-2026",
        "updated_at": "15-01-2026 11:00:00"
    },
    "amount": "150.50",
    "date": "15-01-2026",
    "description": "Taxi al trabajo",
    "created_at": "15-01-2026 11:20:00",
    "updated_at": "15-01-2026 11:20:00"
}
```

### 3. Ver detalle de gasto

-   Método: `GET`
-   URL: `/api/expenses/{id}`

Ejemplo:

```http
GET /api/expenses/11
```

-   Respuesta 200 (OK): misma estructura que en el ejemplo de creación.

### 4. Actualizar gasto

-   Método: `PATCH`
-   URL: `/api/expenses/{id}`
-   Body (JSON) parcial:

```json
{
    "amount": 200,
    "description": "Taxi ida y vuelta"
}
```

Validación:

-   `category_id`: `sometimes|required|exists:categories,id`
-   `amount`: `sometimes|required|numeric|min:1`
-   `date`: `sometimes|required|date|before_or_equal:today`
-   `description`: `sometimes|nullable|string|max:255`

-   Respuesta 200 (OK):

```json
{
    "id": 11,
    "user": {
        "id": 1,
        "name": "Juan Pérez",
        "email": "juan@example.com"
    },
    "category": {
        "id": 2,
        "name": "Transporte",
        "color": "#00FF00",
        "user": { "id": 1, "name": "Juan Pérez", "email": "juan@example.com" },
        "created_at": "15-01-2026",
        "updated_at": "15-01-2026 11:00:00"
    },
    "amount": "200.00",
    "date": "15-01-2026",
    "description": "Taxi ida y vuelta",
    "created_at": "15-01-2026 11:20:00",
    "updated_at": "15-01-2026 11:30:00"
}
```

### 5. Eliminar gasto

-   Método: `DELETE`
-   URL: `/api/expenses/{id}`

-   Respuesta 204 (NO CONTENT):

```json
null
```

---

## Reportes de gastos

Los endpoints de reportes usan el `ReportService` y siempre trabajan sobre el usuario autenticado.

Base: `/api/expenses`

Todos requieren encabezado:

```http
Authorization: Bearer <access_token>
```

### 1. Total de gastos por categoría

-   Método: `GET`
-   URL: `/api/expenses/categories`

-   Respuesta 200 (OK), ejemplo:

```json
{
    "data": [
        {
            "category": {
                "id": 1,
                "name": "Alimentación",
                "color": "#FF0000"
            },
            "total": "$1,250.00"
        },
        {
            "category": {
                "id": 2,
                "name": "Transporte",
                "color": "#00FF00"
            },
            "total": "$800.00"
        }
    ]
}
```

### 2. Resumen de gastos por rango de fechas

-   Método: `GET`
-   URL: `/api/expenses/summary`
-   Query params (validados por `DateRangeRequest`):

```http
GET /api/expenses/summary?start_date=2026-01-01&end_date=2026-01-15
```

Validación:

-   `start_date`: required, date, `before_or_equal:today`
-   `end_date`: required, date, `after_or_equal:start_date`

-   Respuesta 200 (OK), ejemplo:

```json
{
    "data": {
        "period": {
            "start_date": "2026-01-01",
            "end_date": "2026-01-31"
        },
        "total_expenses": "$2,000.00",
        "average": "$102.50",
        "by_category": [
            {
                "id": 1,
                "name": "Alimentación",
                "total": "$1,500.00",
                "count": 10
            },
            {
                "id": 2,
                "name": "Transporte",
                "total": "$500.00",
                "count": 5
            }
        ]
    }
}
```

### 3. Resumen mensual por año

-   Método: `GET`
-   URL: `/api/expenses/summary/{year}`

Ejemplo:

```http
GET /api/expenses/summary/2025
```

-   Respuesta 200 (OK), ejemplo:

```json
{
    "data": {
        "year": 2025,
        "months": [
            {
                "month": 1,
                "month_name": "January",
                "total": "$500.00",
                "count": 5
            },
            {
                "month": 2,
                "month_name": "February",
                "total": "$800.00",
                "count": 7
            },
            {
                "month": 3,
                "month_name": "March",
                "total": "$0.00",
                "count": 0
            }
        ],
        "yearly_total": "$1,300.00"
    }
}
```

---

## Notas adicionales

-   Todas las rutas de recursos (categorías y gastos) están protegidas con `auth:sanctum`, por lo que es obligatorio enviar el encabezado `Authorization: Bearer <token>`.
-   Las policies garantizan que un usuario solo pueda ver / modificar / eliminar sus propios registros.
