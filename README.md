# Pedidos Multitenant API — Laravel y PostgreSQL

Backend API RESTful desacoplado para el procesamiento transaccional de pedidos bajo una arquitectura **SaaS Multitenant**, desarrollado con **Laravel** y **PostgreSQL**.

**Autor:** Luis Anchundia

---

## Arquitectura y Características Principales

1. **API RESTful Desacoplada (JSON):**
   * Laravel actúa exclusivamente como capa de controladores, servicios y persistencia, respondiendo en JSON con códigos HTTP semánticos (`200`, `201`, `401`, `403`, `404`, `422`).
2. **Aislamiento Multitenant Estricto (`tenant_id`):**
   * `App\Tenancy\TenantContext` (registrado en el *Service Container* como instancia *scoped* por petición).
   * `App\Http\Middleware\EnsureTenantContext` valida el tenant activo del usuario autenticado e inyecta el contexto antes del enlazado de modelos.
   * `App\Models\Scopes\TenantScope` + `App\Models\Concerns\BelongsToTenant` filtran automáticamente todas las consultas Eloquent a nivel de fila para evitar fugas de datos entre clientes.
3. **Autenticación Stateless (Laravel Sanctum):**
   * Tokens Bearer transportados mediante `Authorization: Bearer <token>`.
4. **Motor Transaccional ACID e Idempotencia:**
   * `App\Services\OrderService` encapsula toda la creación y transición de pedidos en `DB::transaction()` utilizando bloqueo pesimista (`lockForUpdate()`) en PostgreSQL para evitar condiciones de carrera sobre el inventario.
   * Soporte para cabecera `Idempotency-Key` en `POST /api/pedidos` para prevenir pedidos duplicados ante reintentos de red.
5. **Máquina de Estados del Pedido (`App\Enums\OrderStatus`):**
   ```text
   pendiente ──▶ pagado ──▶ procesando ──▶ enviado
       │           │            │
       └───────────┴────────────┴──▶ cancelado (rollback automático de stock)
   ```
   * Cada transición queda auditada en `order_status_histories`.
6. **Procesamiento Asíncrono con Laravel Queues:**
   * `SendOrderNotificationJob`: envío asíncrono de correo de estado del pedido (`OrderStatusNotificationMail`).
   * `GenerateOrderInvoicePdfJob`: generación asíncrona de comprobante/factura en formato PDF (`SimplePdfInvoiceGenerator`), inyectado mediante interfaz (`InvoicePdfGeneratorInterface`) desde el *Service Container*.

---

## Modelo de Datos (PostgreSQL)

* **`tenants`**: empresas/clientes SaaS (`name`, `slug`, `tax_id`, `email`, `is_active`).
* **`users`**: usuarios pertenecientes a un tenant (`tenant_id`, `name`, `email`, `password`, `role`).
* **`products`**: catálogo e inventario aislado por tenant (`tenant_id`, `sku`, `name`, `unit_price`, `stock`, `is_active`) con índice único compuesto `(tenant_id, sku)`.
* **`orders`**: cabecera transaccional (`tenant_id`, `user_id`, `order_number`, `status`, `subtotal`, `tax`, `total`, `payment_reference`, `paid_at`, `invoice_path`, `idempotency_key`).
* **`order_items`**: detalle de productos del pedido con snapshot de nombre y precio unitario.
* **`order_status_histories`**: bitácora inmutable de cambios de estado.

---

## Endpoints de la API

### Públicos
| Método | Ruta | Descripción |
| :--- | :--- | :--- |
| `GET` | `/api/health` | Verificación de estado del servicio |
| `POST` | `/api/auth/register` | Crea un nuevo Tenant, su usuario administrador y emite Bearer token |
| `POST` | `/api/auth/login` | Autentica al usuario y emite Bearer token |

### Protegidos (`Authorization: Bearer <token>`)
| Método | Ruta | Descripción |
| :--- | :--- | :--- |
| `GET` | `/api/auth/me` | Información del usuario y tenant activo |
| `POST` | `/api/auth/logout` | Revoca el token actual |
| `GET` | `/api/productos` | Lista el catálogo del tenant (paginado y con búsqueda) |
| `POST` | `/api/productos` | Crea un producto en el inventario del tenant |
| `GET` | `/api/productos/{id}` | Consulta un producto del tenant |
| `PUT` | `/api/productos/{id}` | Actualiza precio, stock o estado del producto |
| `DELETE` | `/api/productos/{id}` | Elimina o desactiva un producto si tiene pedidos asociados |
| `POST` | `/api/pedidos` | Crea un pedido transaccional (soporta header `Idempotency-Key`) |
| `GET` | `/api/pedidos` | Lista los pedidos del tenant (filtro opcional `?status=`) |
| `GET` | `/api/pedidos/{id}` | Detalle completo del pedido, ítems e historial de estados |
| `PUT` | `/api/pedidos/{id}/estado` | Avanza la máquina de estados o cancela con devolución de stock |
| `GET` | `/api/pedidos/{id}/factura` | Descarga la factura en PDF (disponible a partir de estado `pagado`) |

---

## Instalación y Ejecución

### Opción 1: Ejecución Local (PHP + Composer + PostgreSQL)

1. Clonar el repositorio e instalar dependencias:
   ```bash
   git clone https://github.com/LuisAnchundia/pedidos-multitenant-laravel.git
   cd pedidos-multitenant-laravel
   composer install
   ```

2. Configurar variables de entorno:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Asegúrate de crear la base de datos `pedidos_saas` en PostgreSQL y ajustar `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME` y `DB_PASSWORD` en `.env`.

3. Ejecutar migraciones y datos iniciales (crea 2 tenants de ejemplo):
   ```bash
   php artisan migrate --seed
   ```

4. Iniciar la API y el worker de colas en dos terminales:
   ```bash
   php artisan serve
   ```
   ```bash
   php artisan queue:work
   ```

### Opción 2: Ejecución con Docker Compose

```bash
docker compose up --build
```
Esto levanta automáticamente **PostgreSQL 16**, la **API de Laravel** en `http://localhost:8000` (con migraciones y seeder ejecutados) y el **Worker de colas**.

---

## Usuarios de Demostración (Seeder)

| Tenant | Email | Contraseña |
| :--- | :--- | :--- |
| Distribuidora Pacífico S.A. | `admin@pacifico.local` | `Password123!` |
| Comercial Los Andes Cía. Ltda. | `admin@andes.local` | `Password123!` |

Puedes importar la colección de Postman ubicada en `postman/pedidos-multitenant-laravel.postman_collection.json` para probar todos los flujos directamente.

---

## Ejemplo Rápido con `curl`

```bash
# 1. Iniciar sesión en Tenant A
curl -X POST http://localhost:8000/api/auth/login \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@pacifico.local","password":"Password123!"}'

# 2. Crear pedido con clave de idempotencia
curl -X POST http://localhost:8000/api/pedidos \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer TU_TOKEN" \
  -H "Idempotency-Key: orden-2026-001" \
  -d '{
    "customer_name": "Carlos Mendoza",
    "customer_email": "carlos@ejemplo.com",
    "items": [{"product_id": 1, "quantity": 2}]
  }'

# 3. Registrar pago (avanza máquina de estados y encola correo + factura PDF)
curl -X PUT http://localhost:8000/api/pedidos/1/estado \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer TU_TOKEN" \
  -d '{"status":"pagado","comment":"Pago confirmado"}'
```

---

## Pruebas Automatizadas

Ejecutar la suite completa (unitarias + integración multitenant y flujo transaccional):

```bash
php artisan test
```

Las pruebas verifican:
* Transiciones válidas e inválidas de la máquina de estados (`OrderStatusTest`).
* Bloqueo `401`/`403` y aislamiento total entre tenants (`AuthAndTenantIsolationTest`).
* Descuento de inventario, atomicidad ante stock insuficiente, idempotencia, despacho de Jobs en cola, generación de PDF y devolución de stock al cancelar (`OrderWorkflowTest`).
