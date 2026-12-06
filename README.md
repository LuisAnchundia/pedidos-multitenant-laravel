# PedidoFlow — Plataforma Multiempresa de Gestión de Pedidos

*Backend en Laravel y PostgreSQL*

**PedidoFlow** es una plataforma multiempresa (*SaaS Multitenant*) que permite a distintas tiendas o distribuidoras administrar su inventario y procesar pedidos en línea desde un único backend, garantizando aislamiento estricto de datos entre empresas, control atómico de stock, máquina de estados y tareas asíncronas en cola.

**Autor:** Luis Alfredo Anchundia Cruz

---

## Arquitectura y Características Principales

1. **API RESTful Desacoplada (JSON) + Cliente SPA de demostración:**
   * Laravel actúa como controlador central y motor de negocio respondiendo exclusivamente en JSON con códigos HTTP semánticos (`200`, `201`, `401`, `403`, `404`, `422`).
   * En la ruta raíz (`/`) se incluye un cliente SPA ligero con modo oscuro y claro que consume directamente los endpoints `/api/*`.
2. **Aislamiento Multitenant Estricto (`tenant_id`):**
   * `App\Tenancy\TenantContext` registrado en el *Service Container* como instancia *scoped* por petición.
   * `App\Http\Middleware\EnsureTenantContext` valida el tenant activo del usuario autenticado e inyecta el contexto antes del enlazado de modelos (`SubstituteBindings`).
   * `App\Models\Scopes\TenantScope` + `App\Models\Concerns\BelongsToTenant` filtran automáticamente todas las consultas Eloquent a nivel de fila para evitar fugas de datos entre empresas.
3. **Autenticación Stateless (Laravel Sanctum):**
   * Tokens Bearer transportados mediante `Authorization: Bearer <token>`.
4. **Motor Transaccional ACID e Idempotencia:**
   * `App\Services\OrderService` encapsula toda la creación y transición de pedidos en `DB::transaction()` utilizando bloqueo pesimista (`lockForUpdate()`) en PostgreSQL para evitar sobreventa por concurrencia.
   * Soporte para cabecera `Idempotency-Key` en `POST /api/pedidos` para prevenir pedidos duplicados ante reintentos de red.
5. **Máquina de Estados del Pedido (`App\Enums\OrderStatus`):**
   ```text
   pendiente ──▶ pagado ──▶ procesando ──▶ enviado
       │           │            │
       └───────────┴────────────┴──▶ cancelado (devolución automática de stock)
   ```
   * Cada cambio de estado queda auditado en `order_status_histories`.
6. **Procesamiento Asíncrono con Laravel Queues:**
   * `SendOrderNotificationJob`: envío asíncrono de correo con el estado del pedido (`OrderStatusNotificationMail`).
   * `GenerateOrderInvoicePdfJob`: generación asíncrona de comprobante/factura en formato PDF (`SimplePdfInvoiceGenerator`), inyectado mediante interfaz (`InvoicePdfGeneratorInterface`) desde el *Service Container*.

---

## Modelo de Datos (PostgreSQL)

* **`tenants`**: empresas clientes (`name`, `slug`, `tax_id`, `email`, `is_active`).
* **`users`**: usuarios pertenecientes a un tenant (`tenant_id`, `name`, `email`, `password`, `role`).
* **`products`**: catálogo e inventario aislado por tenant (`tenant_id`, `sku`, `name`, `unit_price`, `stock`, `is_active`) con índice único compuesto `(tenant_id, sku)`.
* **`orders`**: cabecera transaccional (`tenant_id`, `user_id`, `order_number`, `status`, `subtotal`, `tax`, `total`, `payment_reference`, `paid_at`, `invoice_path`, `idempotency_key`).
* **`order_items`**: detalle de productos del pedido con *snapshot* de nombre y precio unitario.
* **`order_status_histories`**: bitácora de auditoría de transiciones de estado.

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

### Opción 1: Ejecución con Docker Compose (Recomendada)

```bash
git clone https://github.com/LuisAnchundia/pedidos-multitenant-laravel.git
cd pedidos-multitenant-laravel
docker compose up -d --build
```

Esto levanta automáticamente:
* **PostgreSQL 16** (puerto externo `5439`, configurable con `POSTGRES_HOST_PORT`).
* **API Laravel + interfaz PedidoFlow** en `http://localhost:8000` (ejecuta migraciones y seeder al iniciar).
* **Worker de Laravel Queues** procesando notificaciones y facturas PDF en segundo plano.

Para reiniciar todo desde cero borrando la base de datos y volviendo a migrar y sembrar:
```bash
docker compose down -v
docker compose up -d
```

### Opción 2: Ejecución Local (PHP + Composer + PostgreSQL)

1. Clonar e instalar dependencias:
   ```bash
   git clone https://github.com/LuisAnchundia/pedidos-multitenant-laravel.git
   cd pedidos-multitenant-laravel
   composer install
   ```
2. Configurar `.env` con las credenciales de tu PostgreSQL local:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
3. Ejecutar migraciones, datos iniciales, servidor y worker de colas:
   ```bash
   php artisan migrate --seed
   php artisan serve
   php artisan queue:work
   ```

---

## Usuarios de Demostración (Seeder)

| Empresa (Tenant) | Email | Contraseña |
| :--- | :--- | :--- |
| Distribuidora Pacífico S.A. | `admin@pacifico.local` | `Password123!` |
| Comercial Los Andes Cía. Ltda. | `admin@andes.local` | `Password123!` |

Puedes abrir `http://localhost:8000` para probarlo visualmente o importar la colección de Postman en `postman/pedidos-multitenant-laravel.postman_collection.json`.

---

## Pruebas Automatizadas

Ejecutar la suite completa en Docker (aislada en SQLite en memoria sin alterar tus datos de PostgreSQL):

```bash
docker compose exec -e DB_CONNECTION=sqlite -e DB_DATABASE=:memory: api ./vendor/bin/phpunit
```

O en entorno local:

```bash
php artisan test
```

Las pruebas verifican (`10 tests, 68 assertions`):
* Transiciones válidas e inválidas de la máquina de estados (`OrderStatusTest`).
* Bloqueo `401`/`403` y aislamiento total entre tenants (`AuthAndTenantIsolationTest`).
* Descuento atómico de inventario, *rollback* por stock insuficiente, idempotencia, despacho de Jobs en cola, generación de factura PDF y devolución de stock al cancelar (`OrderWorkflowTest`).
