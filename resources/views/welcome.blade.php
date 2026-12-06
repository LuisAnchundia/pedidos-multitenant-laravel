<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pedidos Multitenant API — Panel de Pruebas</title>
    <style>
        :root {
            --bg: #f6f8fb;
            --card: #ffffff;
            --border: #dfe5ef;
            --text: #162032;
            --muted: #5a677d;
            --primary: #1d4ed8;
            --primary-hover: #1e40af;
            --success: #15803d;
            --warning: #b45309;
            --danger: #b91c1c;
            --code-bg: #0f172a;
            --code-text: #e2e8f0;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background: var(--bg);
            color: var(--text);
            line-height: 1.5;
        }
        header {
            background: #0f172a;
            color: #fff;
            padding: 18px 28px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }
        header h1 {
            margin: 0;
            font-size: 1.15rem;
            font-weight: 700;
        }
        header p {
            margin: 2px 0 0;
            font-size: 0.85rem;
            color: #94a3b8;
        }
        .pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 0.78rem;
            font-weight: 600;
            background: rgba(255,255,255,0.12);
            color: #e2e8f0;
        }
        .pill.ok { background: rgba(22, 163, 74, 0.25); color: #86efac; }
        .container {
            max-width: 1280px;
            margin: 22px auto;
            padding: 0 20px 40px;
            display: grid;
            grid-template-columns: 1.15fr 0.85fr;
            gap: 20px;
        }
        @media (max-width: 980px) {
            .container { grid-template-columns: 1fr; }
        }
        .stack { display: flex; flex-direction: column; gap: 18px; }
        .card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 18px 20px;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        }
        .card h2 {
            margin: 0 0 12px;
            font-size: 1rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }
        .muted { color: var(--muted); font-size: 0.86rem; }
        .row { display: flex; flex-wrap: wrap; gap: 10px; align-items: center; }
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
        @media (max-width: 600px) { .grid-2 { grid-template-columns: 1fr; } }
        label { display: block; font-size: 0.8rem; font-weight: 600; color: var(--muted); margin-bottom: 4px; }
        input, select {
            width: 100%;
            padding: 8px 10px;
            border: 1px solid var(--border);
            border-radius: 8px;
            font-size: 0.9rem;
            background: #fff;
            color: var(--text);
        }
        button {
            border: none;
            border-radius: 8px;
            padding: 8px 13px;
            font-size: 0.85rem;
            font-weight: 600;
            cursor: pointer;
            background: var(--primary);
            color: #fff;
            transition: background 0.15s ease;
        }
        button:hover { background: var(--primary-hover); }
        button.secondary { background: #e2e8f0; color: #1e293b; }
        button.secondary:hover { background: #cbd5e1; }
        button.success { background: var(--success); }
        button.warning { background: var(--warning); }
        button.danger { background: var(--danger); }
        button.sm { padding: 5px 9px; font-size: 0.78rem; }
        button:disabled { opacity: 0.45; cursor: not-allowed; }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.86rem;
        }
        th, td {
            text-align: left;
            padding: 8px 6px;
            border-bottom: 1px solid var(--border);
            vertical-align: middle;
        }
        th { color: var(--muted); font-weight: 600; font-size: 0.78rem; text-transform: uppercase; }
        .badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 999px;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
        }
        .badge-pendiente { background: #fef3c7; color: #92400e; }
        .badge-pagado { background: #dbeafe; color: #1e40af; }
        .badge-procesando { background: #e0e7ff; color: #3730a3; }
        .badge-enviado { background: #dcfce7; color: #166534; }
        .badge-cancelado { background: #fee2e2; color: #991b1b; }
        .tenant-banner {
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            border-radius: 10px;
            padding: 10px 14px;
            margin-top: 12px;
            font-size: 0.86rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }
        pre {
            margin: 0;
            background: var(--code-bg);
            color: var(--code-text);
            padding: 14px;
            border-radius: 10px;
            font-size: 0.8rem;
            overflow: auto;
            max-height: 460px;
        }
        .alert {
            padding: 9px 12px;
            border-radius: 8px;
            font-size: 0.84rem;
            margin-bottom: 10px;
            display: none;
        }
        .alert.show { display: block; }
        .alert.ok { background: #dcfce7; color: #166534; border: 1px solid #86efac; }
        .alert.err { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }
        .endpoints-list {
            list-style: none;
            padding: 0;
            margin: 0;
            font-size: 0.82rem;
            display: grid;
            gap: 6px;
        }
        .endpoints-list li {
            display: flex;
            gap: 8px;
            align-items: center;
            font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        }
        .method {
            min-width: 52px;
            text-align: center;
            font-weight: 700;
            padding: 2px 6px;
            border-radius: 6px;
            font-size: 0.72rem;
        }
        .m-get { background: #dbeafe; color: #1e40af; }
        .m-post { background: #dcfce7; color: #166534; }
        .m-put { background: #fef3c7; color: #92400e; }
    </style>
</head>
<body>
<header>
    <div>
        <h1>Pedidos Multitenant API — Laravel + PostgreSQL</h1>
        <p>Cliente SPA ligero de demostración (comunicación exclusiva vía JSON + Bearer Token)</p>
    </div>
    <div class="row">
        <span id="healthBadge" class="pill">Verificando API...</span>
        <span class="pill">Arquitectura SaaS Multitenant</span>
    </div>
</header>

<main class="container">
    <div class="stack">
        <!-- 1. Autenticación y Selección de Tenant -->
        <section class="card">
            <h2>
                <span>1. Autenticación Stateless (Sanctum) y Tenant Activo</span>
                <button id="btnLogout" class="secondary sm" style="display:none;" onclick="logout()">Cerrar sesión</button>
            </h2>
            <p class="muted" style="margin-top:0;">
                Cambia entre los dos tenants sembrados en PostgreSQL para comprobar el aislamiento estricto de productos y pedidos.
            </p>
            <div class="row">
                <button onclick="quickLogin('admin@pacifico.local', 'Password123!')">
                    Entrar como Tenant A (Distribuidora Pacífico)
                </button>
                <button class="secondary" onclick="quickLogin('admin@andes.local', 'Password123!')">
                    Entrar como Tenant B (Comercial Los Andes)
                </button>
            </div>
            <div id="tenantBanner" class="tenant-banner" style="display:none;">
                <div>
                    <strong id="tenantName"></strong>
                    <span class="muted" id="tenantMeta"></span>
                </div>
                <span class="badge badge-pagado" id="tenantIdBadge"></span>
            </div>
        </section>

        <!-- 2. Catálogo e Inventario del Tenant -->
        <section class="card">
            <h2>
                <span>2. Inventario Aislado del Tenant</span>
                <button class="secondary sm" onclick="loadProducts()">Recargar</button>
            </h2>
            <div id="productsEmpty" class="muted">Inicia sesión con un tenant para visualizar su inventario.</div>
            <table id="productsTable" style="display:none;">
                <thead>
                <tr>
                    <th>ID</th>
                    <th>SKU</th>
                    <th>Producto</th>
                    <th>Precio</th>
                    <th>Stock</th>
                </tr>
                </thead>
                <tbody id="productsBody"></tbody>
            </table>
        </section>

        <!-- 3. Crear Pedido Transaccional -->
        <section class="card">
            <h2>3. Crear Pedido Transaccional (ACID + Idempotencia)</h2>
            <div id="orderAlert" class="alert"></div>
            <form id="orderForm" onsubmit="createOrder(event)">
                <div class="grid-2">
                    <div>
                        <label for="customerName">Nombre del cliente</label>
                        <input id="customerName" type="text" value="Carlos Mendoza" required>
                    </div>
                    <div>
                        <label for="customerEmail">Correo del cliente</label>
                        <input id="customerEmail" type="email" value="carlos@cliente.local" required>
                    </div>
                    <div>
                        <label for="productSelect">Producto del tenant actual</label>
                        <select id="productSelect" required></select>
                    </div>
                    <div>
                        <label for="quantity">Cantidad</label>
                        <input id="quantity" type="number" min="1" value="2" required>
                    </div>
                </div>
                <div style="margin-top:10px;">
                    <label for="idempotencyKey">Cabecera Idempotency-Key (opcional)</label>
                    <input id="idempotencyKey" type="text" placeholder="Ej. pedido-demo-001">
                </div>
                <div class="row" style="margin-top:12px;">
                    <button type="submit" id="btnCreateOrder" disabled>POST /api/pedidos</button>
                    <button type="button" class="secondary" onclick="fillRandomKey()">Generar Idempotency-Key</button>
                </div>
            </form>
        </section>

        <!-- 4. Pedidos y Máquina de Estados -->
        <section class="card">
            <h2>
                <span>4. Pedidos del Tenant y Máquina de Estados</span>
                <button class="secondary sm" onclick="loadOrders()">Recargar</button>
            </h2>
            <div id="ordersEmpty" class="muted">Aún no hay pedidos para este tenant.</div>
            <table id="ordersTable" style="display:none;">
                <thead>
                <tr>
                    <th>Pedido</th>
                    <th>Cliente</th>
                    <th>Total</th>
                    <th>Estado</th>
                    <th>Acciones de Flujo</th>
                </tr>
                </thead>
                <tbody id="ordersBody"></tbody>
            </table>
        </section>
    </div>

    <div class="stack">
        <!-- Visor JSON en vivo -->
        <section class="card">
            <h2>
                <span>Respuesta JSON en vivo</span>
                <span id="lastStatus" class="muted">Sin peticiones aún</span>
            </h2>
            <pre id="jsonViewer">{ "info": "Selecciona un tenant para comenzar a consumir /api/*" }</pre>
        </section>

        <!-- Mapa de Endpoints -->
        <section class="card">
            <h2>Endpoints REST Disponibles</h2>
            <ul class="endpoints-list">
                <li><span class="method m-get">GET</span> /api/health</li>
                <li><span class="method m-post">POST</span> /api/auth/register</li>
                <li><span class="method m-post">POST</span> /api/auth/login</li>
                <li><span class="method m-get">GET</span> /api/auth/me</li>
                <li><span class="method m-post">POST</span> /api/auth/logout</li>
                <li><span class="method m-get">GET</span> /api/productos</li>
                <li><span class="method m-post">POST</span> /api/productos</li>
                <li><span class="method m-post">POST</span> /api/pedidos</li>
                <li><span class="method m-get">GET</span> /api/pedidos</li>
                <li><span class="method m-get">GET</span> /api/pedidos/{id}</li>
                <li><span class="method m-put">PUT</span> /api/pedidos/{id}/estado</li>
                <li><span class="method m-get">GET</span> /api/pedidos/{id}/factura</li>
            </ul>
        </section>
    </div>
</main>

<script>
    let authToken = null;
    let currentUser = null;
    let productsCache = [];

    async function apiFetch(path, options = {}) {
        const headers = {
            'Accept': 'application/json',
            ...(options.body ? { 'Content-Type': 'application/json' } : {}),
            ...(authToken ? { 'Authorization': `Bearer ${authToken}` } : {}),
            ...(options.headers || {}),
        };
        const response = await fetch(path, { ...options, headers });
        const contentType = response.headers.get('content-type') || '';
        const data = contentType.includes('application/json') ? await response.json() : await response.text();
        document.getElementById('lastStatus').textContent = `${options.method || 'GET'} ${path} → HTTP ${response.status}`;
        document.getElementById('jsonViewer').textContent = typeof data === 'string'
            ? data
            : JSON.stringify(data, null, 2);
        return { ok: response.ok, status: response.status, data, headers: response.headers };
    }

    function showAlert(message, isError = false) {
        const el = document.getElementById('orderAlert');
        el.textContent = message;
        el.className = `alert show ${isError ? 'err' : 'ok'}`;
    }

    async function checkHealth() {
        const res = await apiFetch('/api/health');
        const badge = document.getElementById('healthBadge');
        if (res.ok) {
            badge.textContent = 'API Online (HTTP 200)';
            badge.classList.add('ok');
        } else {
            badge.textContent = 'API Error';
        }
    }

    async function quickLogin(email, password) {
        const res = await apiFetch('/api/auth/login', {
            method: 'POST',
            body: JSON.stringify({ email, password }),
        });
        if (!res.ok) {
            showAlert(res.data?.message || 'Error al autenticar.', true);
            return;
        }
        authToken = res.data.access_token;
        currentUser = res.data.user;
        renderSession();
        await Promise.all([loadProducts(), loadOrders()]);
    }

    async function logout() {
        if (authToken) {
            await apiFetch('/api/auth/logout', { method: 'POST' });
        }
        authToken = null;
        currentUser = null;
        productsCache = [];
        renderSession();
    }

    function renderSession() {
        const banner = document.getElementById('tenantBanner');
        const btnLogout = document.getElementById('btnLogout');
        const btnCreate = document.getElementById('btnCreateOrder');
        if (!currentUser) {
            banner.style.display = 'none';
            btnLogout.style.display = 'none';
            btnCreate.disabled = true;
            document.getElementById('productsTable').style.display = 'none';
            document.getElementById('productsEmpty').style.display = 'block';
            document.getElementById('ordersTable').style.display = 'none';
            document.getElementById('ordersEmpty').style.display = 'block';
            return;
        }
        banner.style.display = 'flex';
        btnLogout.style.display = 'inline-block';
        btnCreate.disabled = false;
        document.getElementById('tenantName').textContent = currentUser.tenant?.name || 'Tenant';
        document.getElementById('tenantMeta').textContent = ` · ${currentUser.email} (RUC: ${currentUser.tenant?.tax_id || 'N/A'})`;
        document.getElementById('tenantIdBadge').textContent = `Tenant_ID = ${currentUser.tenant_id}`;
    }

    async function loadProducts() {
        if (!authToken) return;
        const res = await apiFetch('/api/productos');
        if (!res.ok) return;
        productsCache = res.data.data || [];
        const tbody = document.getElementById('productsBody');
        const select = document.getElementById('productSelect');
        tbody.innerHTML = '';
        select.innerHTML = '';

        if (productsCache.length === 0) {
            document.getElementById('productsTable').style.display = 'none';
            document.getElementById('productsEmpty').style.display = 'block';
            return;
        }

        document.getElementById('productsTable').style.display = 'table';
        document.getElementById('productsEmpty').style.display = 'none';

        for (const p of productsCache) {
            tbody.insertAdjacentHTML('beforeend', `
                <tr>
                    <td>#${p.id}</td>
                    <td><code>${p.sku}</code></td>
                    <td>${p.name}</td>
                    <td>$${p.unit_price}</td>
                    <td><strong>${p.stock}</strong></td>
                </tr>
            `);
            select.insertAdjacentHTML('beforeend', `<option value="${p.id}">${p.name} ($${p.unit_price} · stock: ${p.stock})</option>`);
        }
    }

    function fillRandomKey() {
        document.getElementById('idempotencyKey').value = 'ord-' + Date.now();
    }

    async function createOrder(event) {
        event.preventDefault();
        if (!authToken) return;
        const headers = {};
        const key = document.getElementById('idempotencyKey').value.trim();
        if (key) headers['Idempotency-Key'] = key;

        const payload = {
            customer_name: document.getElementById('customerName').value.trim(),
            customer_email: document.getElementById('customerEmail').value.trim(),
            items: [{
                product_id: Number(document.getElementById('productSelect').value),
                quantity: Number(document.getElementById('quantity').value),
            }],
        };

        const res = await apiFetch('/api/pedidos', {
            method: 'POST',
            headers,
            body: JSON.stringify(payload),
        });

        if (!res.ok) {
            showAlert(res.data?.message || 'Error al crear el pedido.', true);
            return;
        }

        const replay = res.headers.get('X-Idempotent-Replay') === 'true';
        showAlert(
            replay
                ? `Respuesta idempotente (HTTP 200): se devolvió el pedido existente ${res.data.data.order_number} sin duplicar stock.`
                : `Pedido ${res.data.data.order_number} creado (HTTP 201) y stock descontado atómicamente.`
        );
        await Promise.all([loadProducts(), loadOrders()]);
    }

    async function loadOrders() {
        if (!authToken) return;
        const res = await apiFetch('/api/pedidos');
        if (!res.ok) return;
        const orders = res.data.data || [];
        const tbody = document.getElementById('ordersBody');
        tbody.innerHTML = '';

        if (orders.length === 0) {
            document.getElementById('ordersTable').style.display = 'none';
            document.getElementById('ordersEmpty').style.display = 'block';
            return;
        }

        document.getElementById('ordersTable').style.display = 'table';
        document.getElementById('ordersEmpty').style.display = 'none';

        for (const o of orders) {
            const buttons = (o.allowed_transitions || []).map((next) => {
                const cls = next === 'cancelado' ? 'danger' : (next === 'enviado' ? 'success' : 'warning');
                return `<button class="sm ${cls}" onclick="transitionOrder(${o.id}, '${next}')">→ ${next}</button>`;
            }).join(' ');

            const pdfBtn = (o.status !== 'pendiente' && o.status !== 'cancelado')
                ? `<button class="sm secondary" onclick="openInvoice(${o.id})">PDF</button>`
                : '';

            tbody.insertAdjacentHTML('beforeend', `
                <tr>
                    <td><strong>${o.order_number}</strong></td>
                    <td>${o.customer_name}</td>
                    <td>$${o.total}</td>
                    <td><span class="badge badge-${o.status}">${o.status_label}</span></td>
                    <td><div class="row">${buttons} ${pdfBtn}</div></td>
                </tr>
            `);
        }
    }

    async function transitionOrder(orderId, status) {
        const res = await apiFetch(`/api/pedidos/${orderId}/estado`, {
            method: 'PUT',
            body: JSON.stringify({ status }),
        });
        if (!res.ok) {
            showAlert(res.data?.message || 'Transición rechazada.', true);
            return;
        }
        showAlert(`Pedido #${orderId} actualizado a '${status}'.`);
        await Promise.all([loadProducts(), loadOrders()]);
    }

    async function openInvoice(orderId) {
        const response = await fetch(`/api/pedidos/${orderId}/factura`, {
            headers: { 'Authorization': `Bearer ${authToken}`, 'Accept': 'application/pdf' },
        });
        if (!response.ok) {
            showAlert('No se pudo obtener la factura PDF.', true);
            return;
        }
        const blob = await response.blob();
        const url = URL.createObjectURL(blob);
        window.open(url, '_blank');
    }

    checkHealth();
</script>
</body>
</html>
