<!DOCTYPE html>
<html lang="es" class="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PedidoFlow — Plataforma Multiempresa de Gestión de Pedidos</title>
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script id="tailwind-config">
    globalThis.tailwind = globalThis.tailwind || {};
    globalThis.tailwind.config = {
      darkMode: 'class',
      theme: {
        extend: {
          colors: {
            'brand-blue': '#2563EB',
            'on-brand-blue': '#FFFFFF',
            'brand-blue-hover': '#1D4ED8',
            'light-brand-blue-soft': '#EFF6FF',
            'light-on-brand-blue-soft': '#1E40AF',
            'dark-brand-blue-soft': '#172554',
            'dark-on-brand-blue-soft': '#93C5FD',
            'light-link': '#2563EB',
            'dark-link': '#60A5FA',
            'light-canvas': '#F8FAFC',
            'dark-canvas': '#0B0F17',
            'light-surface': '#FFFFFF',
            'dark-surface': '#111827',
            'light-surface-subtle': '#F1F5F9',
            'dark-surface-subtle': '#1E293B',
            'light-on-surface': '#0F172A',
            'dark-on-surface': '#F8FAFC',
            'light-on-surface-muted': '#475569',
            'dark-on-surface-muted': '#CBD5E1',
            'light-on-surface-subtle': '#627188',
            'dark-on-surface-subtle': '#94A3B8',
            'light-border': '#E2E8F0',
            'dark-border': '#1E293B',
            'light-border-strong': '#CBD5E1',
            'dark-border-strong': '#334155',
            'light-status-pending-bg': '#FEF3C7',
            'light-status-pending-text': '#92400E',
            'dark-status-pending-bg': '#422006',
            'dark-status-pending-text': '#FDE68A',
            'light-status-paid-bg': '#E0F2FE',
            'light-status-paid-text': '#075985',
            'dark-status-paid-bg': '#0C4A6E',
            'dark-status-paid-text': '#BAE6FD',
            'light-status-processing-bg': '#EDE9FE',
            'light-status-processing-text': '#5B21B6',
            'dark-status-processing-bg': '#2E1065',
            'dark-status-processing-text': '#DDD6FE',
            'light-status-shipped-bg': '#DCFCE7',
            'light-status-shipped-text': '#166534',
            'dark-status-shipped-bg': '#052E16',
            'dark-status-shipped-text': '#BBF7D0',
            'light-status-canceled-bg': '#FEE2E2',
            'light-status-canceled-text': '#991B1B',
            'dark-status-canceled-bg': '#450A0A',
            'dark-status-canceled-text': '#FECACA',
            'danger': '#DC2626',
            'on-danger': '#FFFFFF',
            'light-danger-soft': '#FEF2F2',
            'light-on-danger-soft': '#B91C1C',
            'dark-danger-soft': '#450A0A',
            'dark-on-danger-soft': '#FCA5A5',
          },
          borderRadius: {
            'sm': '6px',
            'DEFAULT': '10px',
            'md': '12px',
            'lg': '14px',
            'full': '9999px',
          },
          fontFamily: {
            'headline': ['"Plus Jakarta Sans"', '"Inter"', 'sans-serif'],
            'title': ['"Plus Jakarta Sans"', '"Inter"', 'sans-serif'],
            'metric': ['"Plus Jakarta Sans"', '"Inter"', 'sans-serif'],
            'body': ['"Inter"', 'sans-serif'],
            'label': ['"Inter"', 'sans-serif'],
            'code': ['"JetBrains Mono"', 'monospace'],
          },
          fontSize: {
            'headline-lg': ['26px', { lineHeight: '34px', letterSpacing: '-0.5px', fontWeight: '600' }],
            'headline-md': ['18px', { lineHeight: '26px', letterSpacing: '-0.25px', fontWeight: '600' }],
            'title-sm': ['15px', { lineHeight: '22px', letterSpacing: '-0.1px', fontWeight: '600' }],
            'metric-lg': ['30px', { lineHeight: '36px', letterSpacing: '-0.6px', fontWeight: '600' }],
            'body-md': ['14px', { lineHeight: '20px', letterSpacing: '0px', fontWeight: '400' }],
            'body-sm': ['13px', { lineHeight: '18px', letterSpacing: '0px', fontWeight: '400' }],
            'label-lg': ['14px', { lineHeight: '20px', letterSpacing: '0px', fontWeight: '500' }],
            'label-md': ['13px', { lineHeight: '18px', letterSpacing: '0px', fontWeight: '500' }],
            'label-sm': ['12px', { lineHeight: '16px', letterSpacing: '0.15px', fontWeight: '500' }],
            'code-sm': ['13px', { lineHeight: '18px', letterSpacing: '0px', fontWeight: '500' }],
          },
          transitionDuration: {
            'state-change': '140ms',
            'surface-enter': '220ms',
          }
        }
      }
    };
  </script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&family=Plus+Jakarta+Sans:wght@500;600;700&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
  <style>
    .material-symbols-outlined {
      display: inline-block;
      width: 1em;
      height: 1em;
      line-height: 1 !important;
      box-sizing: content-box;
      overflow: hidden;
      white-space: nowrap;
      direction: ltr;
      vertical-align: middle;
    }
  </style>
</head>
<body class="bg-light-canvas dark:bg-dark-canvas text-light-on-surface dark:text-dark-on-surface font-body antialiased transition-colors duration-state-change">

  <!-- Pantalla de Login (cuando cierra sesión) -->
  <div id="login-screen" class="hidden min-h-screen flex items-center justify-center p-6 bg-light-canvas dark:bg-dark-canvas">
    <div class="w-full max-w-md bg-light-surface dark:bg-dark-surface border border-light-border dark:border-dark-border-strong rounded-lg shadow-2xl p-7 flex flex-col gap-6">
      <div class="flex items-center gap-3">
        <div class="w-9 h-9 rounded-sm bg-brand-blue flex items-center justify-center shrink-0 shadow-sm">
          <svg width="18" height="18" viewBox="0 0 20 20" fill="none" aria-hidden="true">
            <path d="M4 5.5C4 4.67157 4.67157 4 5.5 4H14.5C15.3284 4 16 4.67157 16 5.5V8.5C16 9.32843 15.3284 10 14.5 10H8V16H5.5C4.67157 16 4 15.3284 4 14.5V5.5Z" fill="#FFFFFF"/>
            <circle cx="13.5" cy="13.5" r="2.5" fill="#DBEAFE"/>
          </svg>
        </div>
        <div>
          <h1 class="font-headline text-headline-md text-light-on-surface dark:text-dark-on-surface">PedidoFlow</h1>
          <p class="font-body text-body-sm text-light-on-surface-muted dark:text-dark-on-surface-muted">Inicia sesión con tu cuenta de tenant</p>
        </div>
      </div>

      <form id="login-form" class="flex flex-col gap-4">
        <div class="flex flex-col gap-1.5">
          <label for="login-email" class="font-label text-label-md text-light-on-surface dark:text-dark-on-surface">Correo electrónico</label>
          <input id="login-email" type="email" required value="admin@pacifico.local" class="w-full px-3 py-2 rounded-sm bg-light-surface dark:bg-dark-surface-subtle border border-light-border dark:border-dark-border-strong text-body-md text-light-on-surface dark:text-dark-on-surface focus:border-brand-blue focus:ring-1 focus:ring-brand-blue focus:outline-none">
        </div>
        <div class="flex flex-col gap-1.5">
          <label for="login-password" class="font-label text-label-md text-light-on-surface dark:text-dark-on-surface">Contraseña</label>
          <input id="login-password" type="password" required value="Password123!" class="w-full px-3 py-2 rounded-sm bg-light-surface dark:bg-dark-surface-subtle border border-light-border dark:border-dark-border-strong text-body-md text-light-on-surface dark:text-dark-on-surface focus:border-brand-blue focus:ring-1 focus:ring-brand-blue focus:outline-none">
        </div>
        <button type="submit" class="w-full px-4 py-2.5 rounded-sm bg-brand-blue text-on-brand-blue hover:bg-brand-blue-hover font-label text-label-lg transition-colors duration-state-change">
          Iniciar sesión
        </button>
      </form>

      <div class="pt-4 border-t border-light-border dark:border-dark-border flex flex-col gap-2">
        <span class="font-label text-label-sm text-light-on-surface-subtle dark:text-dark-on-surface-subtle">Acceso rápido a tenants de demostración</span>
        <button type="button" data-quick-login="admin@pacifico.local" class="w-full px-3 py-2 rounded-sm bg-light-canvas dark:bg-dark-surface-subtle border border-light-border dark:border-dark-border-strong hover:border-brand-blue font-label text-label-md text-left transition-colors duration-state-change">
          Distribuidora Pacífico S.A. · <span class="font-code text-light-on-surface-subtle dark:text-dark-on-surface-subtle">admin@pacifico.local</span>
        </button>
        <button type="button" data-quick-login="admin@andes.local" class="w-full px-3 py-2 rounded-sm bg-light-canvas dark:bg-dark-surface-subtle border border-light-border dark:border-dark-border-strong hover:border-brand-blue font-label text-label-md text-left transition-colors duration-state-change">
          Comercial Los Andes Cía. Ltda. · <span class="font-code text-light-on-surface-subtle dark:text-dark-on-surface-subtle">admin@andes.local</span>
        </button>
      </div>
    </div>
  </div>

  <!-- Aplicación Principal -->
  <div id="app-shell" class="min-h-screen flex flex-col md:flex-row bg-light-canvas dark:bg-dark-canvas">

    <!-- Barra superior móvil (solo visible en pantallas pequeñas) -->
    <header class="sticky top-0 z-30 md:hidden flex items-center justify-between gap-3 px-4 py-3 bg-light-surface dark:bg-dark-surface border-b border-light-border dark:border-dark-border">
      <div class="flex items-center gap-2.5 min-w-0">
        <button
          id="open-sidebar-btn"
          type="button"
          aria-label="Abrir menú de navegación"
          class="inline-flex items-center justify-center w-9 h-9 rounded-sm text-light-on-surface dark:text-dark-on-surface hover:bg-light-surface-subtle dark:hover:bg-dark-surface-subtle transition-colors duration-state-change"
        >
          <span class="material-symbols-outlined text-[22px]" aria-hidden="true">menu</span>
        </button>
        <div class="w-7 h-7 rounded-sm bg-brand-blue flex items-center justify-center shrink-0 shadow-sm">
          <svg width="16" height="16" viewBox="0 0 20 20" fill="none" aria-hidden="true">
            <path d="M4 5.5C4 4.67157 4.67157 4 5.5 4H14.5C15.3284 4 16 4.67157 16 5.5V8.5C16 9.32843 15.3284 10 14.5 10H8V16H5.5C4.67157 16 4 15.3284 4 14.5V5.5Z" fill="#FFFFFF"/>
            <circle cx="13.5" cy="13.5" r="2.5" fill="#DBEAFE"/>
          </svg>
        </div>
        <span class="font-headline text-title-sm text-light-on-surface dark:text-dark-on-surface truncate">PedidoFlow</span>
      </div>
      <span id="mobile-company-badge" class="font-label text-label-sm text-light-on-surface-muted dark:text-dark-on-surface-muted truncate max-w-[160px]">Distribuidora Pacífico S.A.</span>
    </header>

    <!-- Fondo oscuro del menú móvil -->
    <div id="sidebar-backdrop" class="hidden fixed inset-0 bg-dark-canvas/60 z-40 md:hidden"></div>

    <!-- Sidebar Izquierdo (Drawer en móvil, fijo 288px en escritorio) -->
    <aside id="app-sidebar" class="fixed inset-y-0 left-0 z-50 w-72 max-w-[86vw] -translate-x-full md:translate-x-0 md:static md:z-auto shrink-0 min-h-screen overflow-y-auto bg-light-surface dark:bg-dark-surface border-r border-light-border dark:border-dark-border flex flex-col justify-between transition-transform duration-surface-enter">
      <div class="p-5 flex flex-col gap-6">
        <!-- Logo PedidoFlow -->
        <div class="flex items-center justify-between px-1">
          <div class="flex items-center gap-2.5">
            <div class="w-8 h-8 rounded-sm bg-brand-blue flex items-center justify-center shrink-0 shadow-sm">
              <svg width="18" height="18" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                <path d="M4 5.5C4 4.67157 4.67157 4 5.5 4H14.5C15.3284 4 16 4.67157 16 5.5V8.5C16 9.32843 15.3284 10 14.5 10H8V16H5.5C4.67157 16 4 15.3284 4 14.5V5.5Z" fill="#FFFFFF"/>
                <circle cx="13.5" cy="13.5" r="2.5" fill="#DBEAFE"/>
              </svg>
            </div>
            <span class="font-headline text-headline-md text-light-on-surface dark:text-dark-on-surface tracking-tight">PedidoFlow</span>
          </div>
          <button
            id="close-sidebar-btn"
            type="button"
            aria-label="Cerrar menú"
            class="md:hidden inline-flex items-center justify-center w-8 h-8 rounded-sm text-light-on-surface-muted dark:text-dark-on-surface-muted hover:bg-light-surface-subtle dark:hover:bg-dark-surface-subtle"
          >
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">close</span>
          </button>
        </div>

        <!-- Selector desplegable de empresa activa (Multitenant) -->
        <div class="relative" id="company-switcher-wrapper">
          <label for="company-switcher-btn" class="sr-only">Empresa activa</label>
          <button
            id="company-switcher-btn"
            type="button"
            aria-haspopup="listbox"
            aria-expanded="false"
            class="w-full flex items-center justify-between gap-2 px-3 py-2.5 rounded-sm bg-light-canvas dark:bg-dark-surface-subtle border border-light-border dark:border-dark-border-strong hover:border-light-border-strong dark:hover:border-dark-on-surface-subtle transition-colors duration-state-change text-left focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-blue"
          >
            <div class="min-w-0 flex items-center gap-2">
              <span class="w-2 h-2 rounded-full bg-brand-blue shrink-0" aria-hidden="true"></span>
              <span id="active-company-label" class="font-label text-label-md leading-snug text-light-on-surface dark:text-dark-on-surface">Distribuidora Pacífico S.A.</span>
            </div>
            <span class="material-symbols-outlined text-[18px] text-light-on-surface-subtle dark:text-dark-on-surface-subtle shrink-0" aria-hidden="true">unfold_more</span>
          </button>

          <div
            id="company-dropdown"
            role="listbox"
            aria-label="Cambiar empresa activa"
            class="hidden absolute left-0 min-w-full w-max max-w-[320px] mt-1.5 bg-light-surface dark:bg-dark-surface border border-light-border dark:border-dark-border-strong rounded shadow-xl z-30 py-1"
          >
            <button type="button" data-tenant-email="admin@pacifico.local" class="company-option w-full px-3 py-2.5 text-left flex items-center justify-between gap-3 hover:bg-light-canvas dark:hover:bg-dark-surface-subtle transition-colors duration-state-change">
              <span class="font-label text-label-md leading-snug text-light-on-surface dark:text-dark-on-surface">Distribuidora Pacífico S.A.</span>
              <span class="material-symbols-outlined text-[16px] text-light-link dark:text-dark-link check-icon shrink-0" aria-hidden="true">check</span>
            </button>
            <button type="button" data-tenant-email="admin@andes.local" class="company-option w-full px-3 py-2.5 text-left flex items-center justify-between gap-3 hover:bg-light-canvas dark:hover:bg-dark-surface-subtle transition-colors duration-state-change">
              <span class="font-label text-label-md leading-snug text-light-on-surface dark:text-dark-on-surface">Comercial Los Andes Cía. Ltda.</span>
              <span class="material-symbols-outlined text-[16px] text-light-link dark:text-dark-link check-icon shrink-0 hidden" aria-hidden="true">check</span>
            </button>
          </div>
        </div>

        <!-- Menú de navegación: solo 3 secciones -->
        <nav aria-label="Navegación principal" class="flex flex-col gap-1">
          <button
            type="button"
            data-nav-view="pedidos"
            class="nav-item w-full flex items-center gap-3 px-3 py-2 rounded-sm bg-light-brand-blue-soft dark:bg-dark-brand-blue-soft text-light-on-brand-blue-soft dark:text-dark-on-brand-blue-soft transition-colors duration-state-change text-left"
          >
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">receipt_long</span>
            <span class="font-label text-label-lg">Pedidos</span>
          </button>
          <button
            type="button"
            data-nav-view="productos"
            class="nav-item w-full flex items-center gap-3 px-3 py-2 rounded-sm text-light-on-surface-muted dark:text-dark-on-surface-muted hover:bg-light-canvas dark:hover:bg-dark-surface-subtle hover:text-light-on-surface dark:hover:text-dark-on-surface transition-colors duration-state-change text-left"
          >
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">inventory_2</span>
            <span class="font-label text-label-lg">Productos</span>
          </button>
          <button
            type="button"
            data-nav-view="api"
            class="nav-item w-full flex items-center gap-3 px-3 py-2 rounded-sm text-light-on-surface-muted dark:text-dark-on-surface-muted hover:bg-light-canvas dark:hover:bg-dark-surface-subtle hover:text-light-on-surface dark:hover:text-dark-on-surface transition-colors duration-state-change text-left"
          >
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">monitoring</span>
            <span class="font-label text-label-lg">Estado API</span>
          </button>
        </nav>
      </div>

      <!-- Pie del sidebar: interruptor de tema + usuario administrador + cerrar sesión -->
      <div class="p-4 border-t border-light-border dark:border-dark-border flex flex-col gap-3">
        <!-- Switch elegante Claro / Oscuro -->
        <button
          id="theme-toggle-btn"
          type="button"
          aria-label="Cambiar entre modo claro y oscuro"
          class="w-full flex items-center justify-between px-3 py-2 rounded-sm bg-light-canvas dark:bg-dark-surface-subtle border border-light-border dark:border-dark-border-strong hover:border-light-border-strong dark:hover:border-dark-on-surface-subtle transition-colors duration-state-change"
        >
          <div class="flex items-center gap-2">
            <span id="theme-toggle-icon" class="material-symbols-outlined text-[18px] text-light-on-surface-muted dark:text-dark-on-surface-muted" aria-hidden="true">dark_mode</span>
            <span id="theme-toggle-label" class="font-label text-label-md text-light-on-surface dark:text-dark-on-surface">Modo oscuro</span>
          </div>
          <span class="w-8 h-4 rounded-full bg-brand-blue relative inline-flex items-center px-0.5 transition-colors duration-state-change">
            <span id="theme-toggle-knob" class="w-3 h-3 rounded-full bg-on-brand-blue translate-x-4 transition-transform duration-state-change"></span>
          </span>
        </button>

        <div class="flex items-center gap-3 px-1 pt-1">
          <div class="w-8 h-8 rounded-full bg-light-surface-subtle dark:bg-dark-surface-subtle border border-light-border dark:border-dark-border-strong flex items-center justify-center shrink-0">
            <span id="user-initials" class="font-label text-label-sm text-light-on-surface dark:text-dark-on-surface">AP</span>
          </div>
          <div class="min-w-0 flex flex-col">
            <span id="user-name" class="font-label text-label-md text-light-on-surface dark:text-dark-on-surface truncate">Administrador</span>
            <span id="user-role" class="font-body text-body-sm text-light-on-surface-subtle dark:text-dark-on-surface-subtle truncate">Tenant #—</span>
          </div>
        </div>
        <button
          id="logout-btn"
          type="button"
          class="w-full flex items-center gap-2.5 px-3 py-1.5 rounded-sm text-light-on-surface-muted dark:text-dark-on-surface-muted hover:bg-light-canvas dark:hover:bg-dark-surface-subtle hover:text-light-on-surface dark:hover:text-dark-on-surface transition-colors duration-state-change"
        >
          <span class="material-symbols-outlined text-[18px]" aria-hidden="true">logout</span>
          <span class="font-label text-label-md">Cerrar sesión</span>
        </button>
      </div>
    </aside>

    <!-- Área Principal -->
    <main class="flex-1 min-w-0 px-4 py-5 sm:px-6 md:px-10 md:py-9">

      <!-- VISTA 1: PEDIDOS (Diseño exacto de PedidoFlow) -->
      <div id="view-pedidos" class="max-w-6xl mx-auto flex flex-col gap-6 md:gap-7">
        <header class="flex flex-wrap items-center justify-between gap-4">
          <div class="flex flex-col gap-1">
            <h1 class="font-headline text-headline-lg text-light-on-surface dark:text-dark-on-surface">Pedidos</h1>
            <p class="font-body text-body-md text-light-on-surface-muted dark:text-dark-on-surface-muted">
              Gestiona y da seguimiento en tiempo real a las órdenes de <span id="header-company-name" class="text-light-on-surface dark:text-dark-on-surface font-medium">Distribuidora Pacífico S.A.</span>
            </p>
          </div>

          <button
            id="open-new-order-btn"
            type="button"
            class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-sm bg-brand-blue text-on-brand-blue hover:bg-brand-blue-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-blue focus-visible:ring-offset-2 transition-colors duration-state-change shrink-0 shadow-sm"
          >
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
            <span class="font-label text-label-lg">Nuevo pedido</span>
          </button>
        </header>

        <!-- 3 Métricas -->
        <section aria-label="Resumen de pedidos" class="grid grid-cols-1 md:grid-cols-3 gap-5 items-stretch">
          <article class="h-full bg-light-surface dark:bg-dark-surface border border-light-border dark:border-dark-border rounded p-6 flex flex-col justify-between gap-2 transition-colors duration-state-change">
            <header class="flex items-center justify-between">
              <h2 class="font-label text-label-md text-light-on-surface-muted dark:text-dark-on-surface-muted">Pendientes</h2>
              <span class="material-symbols-outlined text-[18px] text-light-on-surface-subtle dark:text-dark-on-surface-subtle" aria-hidden="true">schedule</span>
            </header>
            <div class="flex flex-col gap-0.5">
              <p id="metric-pending" class="font-metric text-metric-lg text-light-on-surface dark:text-dark-on-surface tabular-nums">0</p>
              <span class="font-body text-body-sm text-light-on-surface-subtle dark:text-dark-on-surface-subtle">Por confirmar pago</span>
            </div>
          </article>

          <article class="h-full bg-light-surface dark:bg-dark-surface border border-light-border dark:border-dark-border rounded p-6 flex flex-col justify-between gap-2 transition-colors duration-state-change">
            <header class="flex items-center justify-between">
              <h2 class="font-label text-label-md text-light-on-surface-muted dark:text-dark-on-surface-muted">En proceso</h2>
              <span class="material-symbols-outlined text-[18px] text-light-on-surface-subtle dark:text-dark-on-surface-subtle" aria-hidden="true">local_shipping</span>
            </header>
            <div class="flex flex-col gap-0.5">
              <p id="metric-in-progress" class="font-metric text-metric-lg text-light-on-surface dark:text-dark-on-surface tabular-nums">0</p>
              <span class="font-body text-body-sm text-light-on-surface-subtle dark:text-dark-on-surface-subtle">Pagados o en preparación</span>
            </div>
          </article>

          <article class="h-full bg-light-surface dark:bg-dark-surface border border-light-border dark:border-dark-border rounded p-5 flex flex-col justify-between gap-2 transition-colors duration-state-change">
            <header class="flex items-center justify-between gap-2">
              <h2 class="font-label text-label-md text-light-on-surface-muted dark:text-dark-on-surface-muted">Total vendido ($)</h2>
              <span class="material-symbols-outlined text-[18px] text-light-on-surface-subtle dark:text-dark-on-surface-subtle shrink-0" aria-hidden="true">payments</span>
            </header>
            <div class="flex flex-col gap-0.5">
              <p id="metric-total-sales" class="font-metric text-2xl xl:text-metric-lg text-light-on-surface dark:text-dark-on-surface tabular-nums whitespace-nowrap">$0.00</p>
              <span class="font-body text-body-sm text-light-on-surface-subtle dark:text-dark-on-surface-subtle">Órdenes activas con IVA</span>
            </div>
          </article>
        </section>

        <!-- Tabla de pedidos -->
        <section class="bg-light-surface dark:bg-dark-surface border border-light-border dark:border-dark-border rounded overflow-hidden transition-colors duration-state-change">
          <div class="px-4 sm:px-6 pt-4 border-b border-light-border dark:border-dark-border flex flex-wrap items-center justify-between gap-3 sm:gap-4">
            <div role="tablist" aria-label="Filtrar pedidos por estado" class="flex items-center gap-5 sm:gap-6 overflow-x-auto max-w-full">
              <button role="tab" data-status="Todos" aria-selected="true" class="status-tab whitespace-nowrap pb-3.5 border-b-2 border-light-link dark:border-dark-link text-light-link dark:text-dark-link font-label text-label-md transition-colors duration-state-change">Todos</button>
              <button role="tab" data-status="Pendiente" aria-selected="false" class="status-tab whitespace-nowrap pb-3.5 border-b-2 border-transparent text-light-on-surface-muted dark:text-dark-on-surface-muted hover:text-light-on-surface dark:hover:text-dark-on-surface font-label text-label-md transition-colors duration-state-change">Pendiente</button>
              <button role="tab" data-status="Pagado" aria-selected="false" class="status-tab whitespace-nowrap pb-3.5 border-b-2 border-transparent text-light-on-surface-muted dark:text-dark-on-surface-muted hover:text-light-on-surface dark:hover:text-dark-on-surface font-label text-label-md transition-colors duration-state-change">Pagado</button>
              <button role="tab" data-status="Procesando" aria-selected="false" class="status-tab whitespace-nowrap pb-3.5 border-b-2 border-transparent text-light-on-surface-muted dark:text-dark-on-surface-muted hover:text-light-on-surface dark:hover:text-dark-on-surface font-label text-label-md transition-colors duration-state-change">Procesando</button>
              <button role="tab" data-status="Enviado" aria-selected="false" class="status-tab whitespace-nowrap pb-3.5 border-b-2 border-transparent text-light-on-surface-muted dark:text-dark-on-surface-muted hover:text-light-on-surface dark:hover:text-dark-on-surface font-label text-label-md transition-colors duration-state-change">Enviado</button>
              <button role="tab" data-status="Cancelado" aria-selected="false" class="status-tab whitespace-nowrap pb-3.5 border-b-2 border-transparent text-light-on-surface-muted dark:text-dark-on-surface-muted hover:text-light-on-surface dark:hover:text-dark-on-surface font-label text-label-md transition-colors duration-state-change">Cancelado</button>
            </div>

            <div class="pb-3 relative w-full sm:w-64">
              <label for="order-search" class="sr-only">Buscar pedido o cliente</label>
              <span class="material-symbols-outlined text-[18px] text-light-on-surface-subtle dark:text-dark-on-surface-subtle absolute left-3 top-2.5 pointer-events-none" aria-hidden="true">search</span>
              <input
                id="order-search"
                type="search"
                placeholder="Buscar código o cliente..."
                class="w-full pl-9 pr-3 py-1.5 rounded-sm bg-light-canvas dark:bg-dark-surface-subtle border border-light-border dark:border-dark-border-strong text-body-sm text-light-on-surface dark:text-dark-on-surface placeholder:text-light-on-surface-subtle dark:placeholder:text-dark-on-surface-subtle focus:bg-light-surface dark:focus:bg-dark-surface focus:border-brand-blue focus:ring-1 focus:ring-brand-blue focus:outline-none transition-colors duration-state-change"
              />
            </div>
          </div>

          <div class="w-full overflow-x-auto">
            <table class="w-full text-left border-collapse">
              <thead>
                <tr class="border-b border-light-border dark:border-dark-border bg-light-canvas dark:bg-dark-canvas">
                  <th scope="col" class="py-3.5 px-6 w-52"><span class="font-label text-label-sm text-light-on-surface-subtle dark:text-dark-on-surface-subtle uppercase tracking-wider">Código</span></th>
                  <th scope="col" class="py-3.5 px-6"><span class="font-label text-label-sm text-light-on-surface-subtle dark:text-dark-on-surface-subtle uppercase tracking-wider">Cliente</span></th>
                  <th scope="col" class="py-3.5 px-6 text-right w-40"><span class="font-label text-label-sm text-light-on-surface-subtle dark:text-dark-on-surface-subtle uppercase tracking-wider">Total ($)</span></th>
                  <th scope="col" class="py-3.5 px-6 w-44"><span class="font-label text-label-sm text-light-on-surface-subtle dark:text-dark-on-surface-subtle uppercase tracking-wider">Estado</span></th>
                  <th scope="col" class="py-3.5 px-6 text-right w-40"><span class="font-label text-label-sm text-light-on-surface-subtle dark:text-dark-on-surface-subtle uppercase tracking-wider">Acción</span></th>
                </tr>
              </thead>
              <tbody id="orders-tbody" class="divide-y divide-light-border dark:divide-dark-border"></tbody>
            </table>
          </div>

          <div id="empty-state" class="hidden py-14 px-6 text-center flex flex-col items-center gap-2">
            <span class="material-symbols-outlined text-[32px] text-light-on-surface-subtle dark:text-dark-on-surface-subtle" aria-hidden="true">inbox</span>
            <p class="font-title text-title-sm text-light-on-surface dark:text-dark-on-surface">No hay pedidos que coincidan</p>
            <p class="font-body text-body-sm text-light-on-surface-muted dark:text-dark-on-surface-muted">Crea un nuevo pedido o cambia el filtro de estado.</p>
          </div>
        </section>
      </div>

      <!-- VISTA 2: PRODUCTOS -->
      <div id="view-productos" class="hidden max-w-6xl mx-auto flex flex-col gap-6 md:gap-7">
        <header class="flex flex-wrap items-center justify-between gap-4">
          <div class="flex flex-col gap-1">
            <h1 class="font-headline text-headline-lg text-light-on-surface dark:text-dark-on-surface">Productos</h1>
            <p class="font-body text-body-md text-light-on-surface-muted dark:text-dark-on-surface-muted">
              Catálogo e inventario aislado de <span id="products-company-name" class="text-light-on-surface dark:text-dark-on-surface font-medium">Distribuidora Pacífico S.A.</span>
            </p>
          </div>
          <button
            id="open-new-product-btn"
            type="button"
            class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-sm bg-brand-blue text-on-brand-blue hover:bg-brand-blue-hover transition-colors duration-state-change shrink-0 shadow-sm"
          >
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
            <span class="font-label text-label-lg">Nuevo producto</span>
          </button>
        </header>

        <section class="bg-light-surface dark:bg-dark-surface border border-light-border dark:border-dark-border rounded overflow-hidden transition-colors duration-state-change">
          <div class="px-4 sm:px-6 py-4 border-b border-light-border dark:border-dark-border flex flex-wrap items-center justify-between gap-3 sm:gap-4">
            <span class="font-title text-title-sm text-light-on-surface dark:text-dark-on-surface">Inventario disponible</span>
            <div class="relative w-full sm:w-64">
              <span class="material-symbols-outlined text-[18px] text-light-on-surface-subtle dark:text-dark-on-surface-subtle absolute left-3 top-2 pointer-events-none" aria-hidden="true">search</span>
              <input
                id="product-search"
                type="search"
                placeholder="Buscar SKU o producto..."
                class="w-full pl-9 pr-3 py-1.5 rounded-sm bg-light-canvas dark:bg-dark-surface-subtle border border-light-border dark:border-dark-border-strong text-body-sm text-light-on-surface dark:text-dark-on-surface placeholder:text-light-on-surface-subtle dark:placeholder:text-dark-on-surface-subtle focus:border-brand-blue focus:ring-1 focus:ring-brand-blue focus:outline-none"
              />
            </div>
          </div>

          <div class="w-full overflow-x-auto">
            <table class="w-full text-left border-collapse">
              <thead>
                <tr class="border-b border-light-border dark:border-dark-border bg-light-canvas dark:bg-dark-canvas">
                  <th class="py-3.5 px-6 w-36"><span class="font-label text-label-sm text-light-on-surface-subtle dark:text-dark-on-surface-subtle uppercase tracking-wider">SKU</span></th>
                  <th class="py-3.5 px-6"><span class="font-label text-label-sm text-light-on-surface-subtle dark:text-dark-on-surface-subtle uppercase tracking-wider">Producto</span></th>
                  <th class="py-3.5 px-6 text-right w-36"><span class="font-label text-label-sm text-light-on-surface-subtle dark:text-dark-on-surface-subtle uppercase tracking-wider">Precio ($)</span></th>
                  <th class="py-3.5 px-6 w-40"><span class="font-label text-label-sm text-light-on-surface-subtle dark:text-dark-on-surface-subtle uppercase tracking-wider">Stock</span></th>
                  <th class="py-3.5 px-6 text-right w-32"><span class="font-label text-label-sm text-light-on-surface-subtle dark:text-dark-on-surface-subtle uppercase tracking-wider">Acción</span></th>
                </tr>
              </thead>
              <tbody id="products-tbody" class="divide-y divide-light-border dark:divide-dark-border"></tbody>
            </table>
          </div>
        </section>
      </div>

      <!-- VISTA 3: ESTADO API -->
      <div id="view-api" class="hidden max-w-6xl mx-auto flex flex-col gap-6 md:gap-7">
        <header class="flex flex-wrap items-center justify-between gap-4">
          <div class="flex flex-col gap-1">
            <h1 class="font-headline text-headline-lg text-light-on-surface dark:text-dark-on-surface">Estado API</h1>
            <p class="font-body text-body-md text-light-on-surface-muted dark:text-dark-on-surface-muted">
              Monitoreo del backend desacoplado en Laravel + PostgreSQL y respuestas JSON en tiempo real.
            </p>
          </div>
          <button
            id="refresh-health-btn"
            type="button"
            class="inline-flex items-center gap-1.5 px-4 py-2 rounded-sm bg-light-surface dark:bg-dark-surface-subtle text-light-on-surface dark:text-dark-on-surface border border-light-border dark:border-dark-border-strong hover:border-brand-blue font-label text-label-md transition-colors duration-state-change"
          >
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">refresh</span>
            <span>Verificar API</span>
          </button>
        </header>

        <section class="grid grid-cols-1 md:grid-cols-3 gap-5">
          <article class="bg-light-surface dark:bg-dark-surface border border-light-border dark:border-dark-border rounded p-6 flex flex-col gap-2">
            <span class="font-label text-label-md text-light-on-surface-muted dark:text-dark-on-surface-muted">Servicio Backend</span>
            <p id="api-health-label" class="font-headline text-headline-md text-light-status-shipped-text dark:text-dark-status-shipped-text">En línea (HTTP 200)</p>
            <span class="font-body text-body-sm text-light-on-surface-subtle dark:text-dark-on-surface-subtle">Laravel API + PostgreSQL 16</span>
          </article>
          <article class="bg-light-surface dark:bg-dark-surface border border-light-border dark:border-dark-border rounded p-6 flex flex-col gap-2">
            <span class="font-label text-label-md text-light-on-surface-muted dark:text-dark-on-surface-muted">Aislamiento Multitenant</span>
            <p id="api-tenant-label" class="font-headline text-headline-md text-light-on-surface dark:text-dark-on-surface">Tenant #—</p>
            <span class="font-body text-body-sm text-light-on-surface-subtle dark:text-dark-on-surface-subtle">Middleware Auth + TenantScope</span>
          </article>
          <article class="bg-light-surface dark:bg-dark-surface border border-light-border dark:border-dark-border rounded p-6 flex flex-col gap-2">
            <span class="font-label text-label-md text-light-on-surface-muted dark:text-dark-on-surface-muted">Última llamada REST</span>
            <p id="api-last-call" class="font-code text-code-sm text-light-link dark:text-dark-link truncate">—</p>
            <span id="api-last-status" class="font-body text-body-sm text-light-on-surface-subtle dark:text-dark-on-surface-subtle">Stateless Bearer Token</span>
          </article>
        </section>

        <section class="grid grid-cols-1 lg:grid-cols-5 gap-5">
          <div class="lg:col-span-2 bg-light-surface dark:bg-dark-surface border border-light-border dark:border-dark-border rounded overflow-hidden">
            <div class="px-5 py-3.5 border-b border-light-border dark:border-dark-border font-title text-title-sm">Endpoints RESTful</div>
            <ul class="p-4 flex flex-col gap-2 font-code text-code-sm">
              <li class="flex items-center gap-2"><span class="px-2 py-0.5 rounded bg-light-status-paid-bg dark:bg-dark-status-paid-bg text-light-status-paid-text dark:text-dark-status-paid-text text-[11px]">GET</span> /api/health</li>
              <li class="flex items-center gap-2"><span class="px-2 py-0.5 rounded bg-light-status-shipped-bg dark:bg-dark-status-shipped-bg text-light-status-shipped-text dark:text-dark-status-shipped-text text-[11px]">POST</span> /api/auth/login</li>
              <li class="flex items-center gap-2"><span class="px-2 py-0.5 rounded bg-light-status-paid-bg dark:bg-dark-status-paid-bg text-light-status-paid-text dark:text-dark-status-paid-text text-[11px]">GET</span> /api/productos</li>
              <li class="flex items-center gap-2"><span class="px-2 py-0.5 rounded bg-light-status-shipped-bg dark:bg-dark-status-shipped-bg text-light-status-shipped-text dark:text-dark-status-shipped-text text-[11px]">POST</span> /api/productos</li>
              <li class="flex items-center gap-2"><span class="px-2 py-0.5 rounded bg-light-status-shipped-bg dark:bg-dark-status-shipped-bg text-light-status-shipped-text dark:text-dark-status-shipped-text text-[11px]">POST</span> /api/pedidos</li>
              <li class="flex items-center gap-2"><span class="px-2 py-0.5 rounded bg-light-status-paid-bg dark:bg-dark-status-paid-bg text-light-status-paid-text dark:text-dark-status-paid-text text-[11px]">GET</span> /api/pedidos</li>
              <li class="flex items-center gap-2"><span class="px-2 py-0.5 rounded bg-light-status-paid-bg dark:bg-dark-status-paid-bg text-light-status-paid-text dark:text-dark-status-paid-text text-[11px]">GET</span> /api/pedidos/{id}</li>
              <li class="flex items-center gap-2"><span class="px-2 py-0.5 rounded bg-light-status-pending-bg dark:bg-dark-status-pending-bg text-light-status-pending-text dark:text-dark-status-pending-text text-[11px]">PUT</span> /api/pedidos/{id}/estado</li>
              <li class="flex items-center gap-2"><span class="px-2 py-0.5 rounded bg-light-status-paid-bg dark:bg-dark-status-paid-bg text-light-status-paid-text dark:text-dark-status-paid-text text-[11px]">GET</span> /api/pedidos/{id}/factura</li>
            </ul>
          </div>

          <div class="lg:col-span-3 bg-light-surface dark:bg-dark-surface border border-light-border dark:border-dark-border rounded overflow-hidden flex flex-col">
            <div class="px-5 py-3.5 border-b border-light-border dark:border-dark-border flex items-center justify-between">
              <span class="font-title text-title-sm">Última respuesta JSON</span>
              <span id="json-http-badge" class="font-code text-label-sm text-light-on-surface-subtle dark:text-dark-on-surface-subtle">—</span>
            </div>
            <pre id="json-viewer" class="p-4 bg-dark-canvas text-dark-on-surface-muted font-code text-[12px] overflow-auto max-h-96 flex-1">{}</pre>
          </div>
        </section>
      </div>
    </main>
  </div>

  <!-- Drawer lateral derecho: Detalle del Pedido -->
  <div id="drawer-backdrop" class="hidden fixed inset-0 bg-dark-canvas/60 z-40 transition-opacity duration-surface-enter"></div>
  <aside
    id="order-drawer"
    role="dialog"
    aria-modal="true"
    aria-labelledby="drawer-order-code"
    class="hidden fixed top-0 right-0 bottom-0 w-full max-w-md bg-light-surface dark:bg-dark-surface border-l border-light-border dark:border-dark-border-strong shadow-2xl z-50 flex flex-col justify-between"
  >
    <header class="px-6 py-5 border-b border-light-border dark:border-dark-border flex items-start justify-between gap-4">
      <div class="flex flex-col gap-1 min-w-0">
        <div class="flex items-center gap-2.5 flex-wrap">
          <h2 id="drawer-order-code" class="font-code text-headline-md text-light-on-surface dark:text-dark-on-surface">—</h2>
          <span id="drawer-status-badge"></span>
        </div>
        <p id="drawer-customer-meta" class="font-body text-body-sm text-light-on-surface-muted dark:text-dark-on-surface-muted truncate">—</p>
        <p id="drawer-payment-ref" class="hidden font-code text-label-sm text-light-link dark:text-dark-link"></p>
      </div>
      <button
        id="close-drawer-btn"
        type="button"
        aria-label="Cerrar detalle del pedido"
        class="inline-flex items-center justify-center w-8 h-8 rounded-sm text-light-on-surface-muted dark:text-dark-on-surface-muted hover:text-light-on-surface dark:hover:text-dark-on-surface hover:bg-light-surface-subtle dark:hover:bg-dark-surface-subtle transition-colors duration-state-change"
      >
        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">close</span>
      </button>
    </header>

    <div class="flex-1 overflow-y-auto px-6 py-6 flex flex-col gap-6">
      <section aria-label="Progreso del pedido" class="flex flex-col gap-3">
        <h3 class="font-label text-label-sm text-light-on-surface-subtle dark:text-dark-on-surface-subtle uppercase tracking-wider">Estado del flujo</h3>
        <div id="drawer-stepper" class="grid grid-cols-4 gap-2"></div>
        <div id="drawer-canceled-banner" class="hidden p-3 rounded-sm bg-light-danger-soft dark:bg-dark-danger-soft border border-light-status-canceled-bg dark:border-dark-status-canceled-bg flex items-center gap-2.5">
          <span class="material-symbols-outlined text-[18px] text-light-on-danger-soft dark:text-dark-on-danger-soft" aria-hidden="true">cancel</span>
          <span class="font-body text-body-sm text-light-on-danger-soft dark:text-dark-on-danger-soft">Este pedido fue cancelado y su inventario fue restituido.</span>
        </div>
      </section>

      <section aria-label="Productos del pedido" class="flex flex-col gap-3">
        <h3 class="font-label text-label-sm text-light-on-surface-subtle dark:text-dark-on-surface-subtle uppercase tracking-wider">Detalle de productos</h3>
        <div id="drawer-items-list" class="divide-y divide-light-border dark:divide-dark-border border-t border-b border-light-border dark:border-dark-border"></div>
      </section>

      <section aria-label="Resumen económico" class="bg-light-canvas dark:bg-dark-canvas border border-light-border dark:border-dark-border rounded p-4 flex flex-col gap-2.5">
        <div class="flex items-center justify-between">
          <span class="font-body text-body-sm text-light-on-surface-muted dark:text-dark-on-surface-muted">Subtotal</span>
          <span id="drawer-subtotal" class="font-body text-body-sm text-light-on-surface dark:text-dark-on-surface tabular-nums">$0.00</span>
        </div>
        <div class="flex items-center justify-between">
          <span class="font-body text-body-sm text-light-on-surface-muted dark:text-dark-on-surface-muted">IVA (15%)</span>
          <span id="drawer-tax" class="font-body text-body-sm text-light-on-surface dark:text-dark-on-surface tabular-nums">$0.00</span>
        </div>
        <div class="pt-2.5 border-t border-light-border dark:border-dark-border flex items-center justify-between">
          <span class="font-title text-title-sm text-light-on-surface dark:text-dark-on-surface">Total</span>
          <span id="drawer-total" class="font-title text-headline-md text-light-on-surface dark:text-dark-on-surface tabular-nums">$0.00</span>
        </div>
      </section>

      <section id="drawer-history-section" class="hidden flex flex-col gap-2">
        <h3 class="font-label text-label-sm text-light-on-surface-subtle dark:text-dark-on-surface-subtle uppercase tracking-wider">Historial de estados</h3>
        <div id="drawer-history-list" class="bg-light-canvas dark:bg-dark-canvas border border-light-border dark:border-dark-border rounded p-3.5 flex flex-col gap-2 text-body-sm"></div>
      </section>
    </div>

    <footer class="px-6 py-5 border-t border-light-border dark:border-dark-border bg-light-surface dark:bg-dark-surface flex flex-col gap-2.5">
      <button
        id="drawer-advance-btn"
        type="button"
        class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-sm bg-brand-blue text-on-brand-blue hover:bg-brand-blue-hover transition-colors duration-state-change"
      >
        <span id="drawer-advance-label" class="font-label text-label-lg">Marcar como Pagado</span>
      </button>

      <button
        id="drawer-invoice-btn"
        type="button"
        class="w-full inline-flex items-center justify-center gap-2 px-4 py-2 rounded-sm bg-light-surface dark:bg-dark-surface-subtle text-light-on-surface dark:text-dark-on-surface border border-light-border dark:border-dark-border-strong hover:bg-light-surface-subtle dark:hover:bg-dark-border-strong transition-colors duration-state-change"
      >
        <span class="material-symbols-outlined text-[18px] text-light-on-surface-muted dark:text-dark-on-surface-muted" aria-hidden="true">picture_as_pdf</span>
        <span class="font-label text-label-lg">Descargar Factura PDF</span>
      </button>

      <button
        id="drawer-cancel-btn"
        type="button"
        class="w-full inline-flex items-center justify-center px-3 py-1.5 rounded-sm bg-light-surface dark:bg-dark-surface text-light-on-danger-soft dark:text-dark-on-danger-soft hover:bg-light-danger-soft dark:hover:bg-dark-danger-soft transition-colors duration-state-change"
      >
        <span class="font-label text-label-md">Cancelar pedido</span>
      </button>
    </footer>
  </aside>

  <!-- Modal: "+ Nuevo pedido" -->
  <div id="new-order-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-dark-canvas/70">
    <div role="dialog" aria-modal="true" aria-labelledby="modal-title" class="w-full max-w-lg max-h-[90vh] overflow-y-auto bg-light-surface dark:bg-dark-surface border border-light-border dark:border-dark-border-strong rounded-lg shadow-2xl">
      <header class="px-6 py-4 border-b border-light-border dark:border-dark-border flex items-center justify-between">
        <div>
          <h2 id="modal-title" class="font-headline text-headline-md text-light-on-surface dark:text-dark-on-surface">Nuevo pedido</h2>
          <p class="font-body text-body-sm text-light-on-surface-muted dark:text-dark-on-surface-muted">Registra una orden para <span id="modal-company-name" class="font-medium text-light-on-surface dark:text-dark-on-surface">Distribuidora Pacífico S.A.</span></p>
        </div>
        <button id="close-modal-btn" type="button" aria-label="Cerrar modal" class="inline-flex items-center justify-center w-8 h-8 rounded-sm text-light-on-surface-muted dark:text-dark-on-surface-muted hover:bg-light-surface-subtle dark:hover:bg-dark-surface-subtle">
          <span class="material-symbols-outlined text-[20px]" aria-hidden="true">close</span>
        </button>
      </header>

      <form id="new-order-form" class="p-6 flex flex-col gap-5">
        <div class="grid grid-cols-2 gap-4">
          <div class="col-span-2 flex flex-col gap-1.5">
            <label for="input-customer-name" class="font-label text-label-md text-light-on-surface dark:text-dark-on-surface">Nombre o razón social del cliente</label>
            <input id="input-customer-name" type="text" required placeholder="Ej. Supermercados La Favorita S.A." class="w-full px-3 py-2 rounded-sm bg-light-surface dark:bg-dark-surface-subtle border border-light-border dark:border-dark-border-strong text-body-md text-light-on-surface dark:text-dark-on-surface placeholder:text-light-on-surface-subtle dark:placeholder:text-dark-on-surface-subtle focus:border-brand-blue focus:ring-1 focus:ring-brand-blue focus:outline-none" />
          </div>
          <div class="col-span-2 flex flex-col gap-1.5">
            <label for="input-customer-email" class="font-label text-label-md text-light-on-surface dark:text-dark-on-surface">Correo de facturación</label>
            <input id="input-customer-email" type="email" required placeholder="compras@empresa.com" class="w-full px-3 py-2 rounded-sm bg-light-surface dark:bg-dark-surface-subtle border border-light-border dark:border-dark-border-strong text-body-md text-light-on-surface dark:text-dark-on-surface placeholder:text-light-on-surface-subtle dark:placeholder:text-dark-on-surface-subtle focus:border-brand-blue focus:ring-1 focus:ring-brand-blue focus:outline-none" />
          </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
          <div class="sm:col-span-2 flex flex-col gap-1.5">
            <label for="input-product" class="font-label text-label-md text-light-on-surface dark:text-dark-on-surface">Producto</label>
            <select id="input-product" class="w-full px-3 py-2 rounded-sm bg-light-surface dark:bg-dark-surface-subtle border border-light-border dark:border-dark-border-strong text-body-md text-light-on-surface dark:text-dark-on-surface focus:border-brand-blue focus:ring-1 focus:ring-brand-blue focus:outline-none"></select>
          </div>
          <div class="flex flex-col gap-1.5">
            <label for="input-qty" class="font-label text-label-md text-light-on-surface dark:text-dark-on-surface">Cantidad</label>
            <input id="input-qty" type="number" min="1" max="500" value="2" required class="w-full px-3 py-2 rounded-sm bg-light-surface dark:bg-dark-surface-subtle border border-light-border dark:border-dark-border-strong text-body-md text-light-on-surface dark:text-dark-on-surface tabular-nums focus:border-brand-blue focus:ring-1 focus:ring-brand-blue focus:outline-none" />
          </div>
        </div>

        <div class="bg-light-canvas dark:bg-dark-canvas border border-light-border dark:border-dark-border rounded p-4 flex flex-col gap-2">
          <div class="flex items-center justify-between">
            <span class="font-body text-body-sm text-light-on-surface-muted dark:text-dark-on-surface-muted">Subtotal</span>
            <span id="modal-subtotal" class="font-body text-body-sm text-light-on-surface dark:text-dark-on-surface tabular-nums">$0.00</span>
          </div>
          <div class="flex items-center justify-between">
            <span class="font-body text-body-sm text-light-on-surface-muted dark:text-dark-on-surface-muted">IVA (15%)</span>
            <span id="modal-tax" class="font-body text-body-sm text-light-on-surface dark:text-dark-on-surface tabular-nums">$0.00</span>
          </div>
          <div class="pt-2 border-t border-light-border dark:border-dark-border flex items-center justify-between">
            <span class="font-title text-title-sm text-light-on-surface dark:text-dark-on-surface">Total a facturar</span>
            <span id="modal-total" class="font-title text-title-sm text-light-link dark:text-dark-link tabular-nums">$0.00</span>
          </div>
        </div>

        <footer class="pt-2 flex items-center justify-end gap-3">
          <button id="cancel-modal-btn" type="button" class="px-4 py-2 rounded-sm bg-light-surface dark:bg-dark-surface-subtle text-light-on-surface dark:text-dark-on-surface border border-light-border dark:border-dark-border-strong hover:bg-light-surface-subtle dark:hover:bg-dark-border-strong font-label text-label-lg transition-colors duration-state-change">Cancelar</button>
          <button type="submit" class="px-4 py-2 rounded-sm bg-brand-blue text-on-brand-blue hover:bg-brand-blue-hover font-label text-label-lg transition-colors duration-state-change">Crear pedido</button>
        </footer>
      </form>
    </div>
  </div>

  <!-- Modal: Crear / Editar Producto -->
  <div id="product-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-dark-canvas/70">
    <div role="dialog" aria-modal="true" class="w-full max-w-lg max-h-[90vh] overflow-y-auto bg-light-surface dark:bg-dark-surface border border-light-border dark:border-dark-border-strong rounded-lg shadow-2xl">
      <header class="px-6 py-4 border-b border-light-border dark:border-dark-border flex items-center justify-between">
        <h2 id="product-modal-title" class="font-headline text-headline-md text-light-on-surface dark:text-dark-on-surface">Nuevo producto</h2>
        <button id="close-product-modal-btn" type="button" class="inline-flex items-center justify-center w-8 h-8 rounded-sm text-light-on-surface-muted dark:text-dark-on-surface-muted hover:bg-light-surface-subtle dark:hover:bg-dark-surface-subtle">
          <span class="material-symbols-outlined text-[20px]" aria-hidden="true">close</span>
        </button>
      </header>

      <form id="product-form" class="p-6 flex flex-col gap-4">
        <input type="hidden" id="prod-id">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div class="flex flex-col gap-1.5">
            <label for="prod-sku" class="font-label text-label-md">SKU</label>
            <input id="prod-sku" type="text" required placeholder="Ej. PAC-004" class="font-code w-full px-3 py-2 rounded-sm bg-light-surface dark:bg-dark-surface-subtle border border-light-border dark:border-dark-border-strong text-body-md focus:border-brand-blue focus:ring-1 focus:ring-brand-blue focus:outline-none">
          </div>
          <div class="flex flex-col gap-1.5">
            <label for="prod-name" class="font-label text-label-md">Nombre</label>
            <input id="prod-name" type="text" required placeholder="Ej. Silla Ergonómica" class="w-full px-3 py-2 rounded-sm bg-light-surface dark:bg-dark-surface-subtle border border-light-border dark:border-dark-border-strong text-body-md focus:border-brand-blue focus:ring-1 focus:ring-brand-blue focus:outline-none">
          </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div class="flex flex-col gap-1.5">
            <label for="prod-price" class="font-label text-label-md">Precio unitario ($)</label>
            <input id="prod-price" type="number" step="0.01" min="0.01" required class="w-full px-3 py-2 rounded-sm bg-light-surface dark:bg-dark-surface-subtle border border-light-border dark:border-dark-border-strong text-body-md tabular-nums focus:border-brand-blue focus:ring-1 focus:ring-brand-blue focus:outline-none">
          </div>
          <div class="flex flex-col gap-1.5">
            <label for="prod-stock" class="font-label text-label-md">Stock</label>
            <input id="prod-stock" type="number" min="0" required class="w-full px-3 py-2 rounded-sm bg-light-surface dark:bg-dark-surface-subtle border border-light-border dark:border-dark-border-strong text-body-md tabular-nums focus:border-brand-blue focus:ring-1 focus:ring-brand-blue focus:outline-none">
          </div>
        </div>
        <footer class="pt-2 flex items-center justify-end gap-3">
          <button id="cancel-product-modal-btn" type="button" class="px-4 py-2 rounded-sm bg-light-surface dark:bg-dark-surface-subtle border border-light-border dark:border-dark-border-strong font-label text-label-lg">Cancelar</button>
          <button type="submit" class="px-4 py-2 rounded-sm bg-brand-blue text-on-brand-blue hover:bg-brand-blue-hover font-label text-label-lg">Guardar</button>
        </footer>
      </form>
    </div>
  </div>

  <!-- Toast discreto de confirmación -->
  <div
    id="toast"
    role="status"
    aria-live="polite"
    class="hidden fixed bottom-6 right-6 z-50 bg-light-on-surface dark:bg-dark-surface-subtle text-light-surface dark:text-dark-on-surface border border-light-border dark:border-dark-border-strong px-4 py-2.5 rounded shadow-lg flex items-center gap-2.5"
  >
    <span id="toast-icon" class="material-symbols-outlined text-[18px] text-light-status-shipped-bg dark:text-dark-status-shipped-text" aria-hidden="true">check_circle</span>
    <span id="toast-message" class="font-label text-label-md">Acción completada</span>
  </div>

  <script>
    (function () {
      const STATUS_FLOW = ['Pendiente', 'Pagado', 'Procesando', 'Enviado'];

      const STATUS_STYLES = {
        Pendiente: 'bg-light-status-pending-bg dark:bg-dark-status-pending-bg text-light-status-pending-text dark:text-dark-status-pending-text',
        Pagado: 'bg-light-status-paid-bg dark:bg-dark-status-paid-bg text-light-status-paid-text dark:text-dark-status-paid-text',
        Procesando: 'bg-light-status-processing-bg dark:bg-dark-status-processing-bg text-light-status-processing-text dark:text-dark-status-processing-text',
        Enviado: 'bg-light-status-shipped-bg dark:bg-dark-status-shipped-bg text-light-status-shipped-text dark:text-dark-status-shipped-text',
        Cancelado: 'bg-light-status-canceled-bg dark:bg-dark-status-canceled-bg text-light-status-canceled-text dark:text-dark-status-canceled-text'
      };

      const STATUS_DOTS = {
        Pendiente: 'bg-light-status-pending-text dark:bg-dark-status-pending-text',
        Pagado: 'bg-light-status-paid-text dark:bg-dark-status-paid-text',
        Procesando: 'bg-light-status-processing-text dark:bg-dark-status-processing-text',
        Enviado: 'bg-light-status-shipped-text dark:bg-dark-status-shipped-text',
        Cancelado: 'bg-light-status-canceled-text dark:bg-dark-status-canceled-text'
      };

      const NEXT_ACTION_LABEL = {
        pendiente: { next: 'pagado', label: 'Marcar como Pagado' },
        pagado: { next: 'procesando', label: 'Iniciar preparación' },
        procesando: { next: 'enviado', label: 'Marcar como Enviado' }
      };

      let authToken = null;
      let currentUser = null;
      let ordersCache = [];
      let productsCache = [];
      let activeStatusFilter = 'Todos';
      let orderSearchQuery = '';
      let productSearchQuery = '';
      let selectedOrder = null;

      const formatMoney = (num) => '$' + Number(num || 0).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

      const escapeHtml = (str) => String(str ?? '')
        .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');

      const renderBadge = (statusLabel) => {
        const cls = STATUS_STYLES[statusLabel] || STATUS_STYLES.Pendiente;
        const dotCls = STATUS_DOTS[statusLabel] || STATUS_DOTS.Pendiente;
        return `
          <span role="status" class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full ${cls}">
            <span class="w-1.5 h-1.5 rounded-full ${dotCls}" aria-hidden="true"></span>
            <span class="font-label text-label-sm">${escapeHtml(statusLabel)}</span>
          </span>
        `;
      };

      const showToast = (msg, isError = false) => {
        const toast = document.getElementById('toast');
        const icon = document.getElementById('toast-icon');
        document.getElementById('toast-message').textContent = msg;
        icon.textContent = isError ? 'error' : 'check_circle';
        icon.className = isError
          ? 'material-symbols-outlined text-[18px] text-light-status-canceled-text dark:text-dark-status-canceled-text'
          : 'material-symbols-outlined text-[18px] text-light-status-shipped-bg dark:text-dark-status-shipped-text';
        toast.classList.remove('hidden');
        clearTimeout(window.__pfToastTimer);
        window.__pfToastTimer = setTimeout(() => toast.classList.add('hidden'), 3000);
      };

      const apiFetch = async (path, options = {}) => {
        const headers = {
          'Accept': 'application/json',
          ...(options.body ? { 'Content-Type': 'application/json' } : {}),
          ...(authToken ? { 'Authorization': `Bearer ${authToken}` } : {}),
          ...(options.headers || {})
        };
        const response = await fetch(path, { ...options, headers });
        const ct = response.headers.get('content-type') || '';
        const data = ct.includes('application/json') ? await response.json() : await response.text();
        const method = options.method || 'GET';

        document.getElementById('api-last-call').textContent = `${method} ${path}`;
        document.getElementById('api-last-status').textContent = `Respuesta HTTP ${response.status}`;
        document.getElementById('json-http-badge').textContent = `${method} · HTTP ${response.status}`;
        document.getElementById('json-viewer').textContent = typeof data === 'string'
          ? data
          : JSON.stringify(data, null, 2);

        return { ok: response.ok, status: response.status, data, headers: response.headers };
      };

      // Theme Toggle (Claro / Oscuro)
      const themeToggleBtn = document.getElementById('theme-toggle-btn');
      const themeIcon = document.getElementById('theme-toggle-icon');
      const themeLabel = document.getElementById('theme-toggle-label');
      const themeKnob = document.getElementById('theme-toggle-knob');

      const applyTheme = (isDark) => {
        document.documentElement.classList.toggle('dark', isDark);
        localStorage.setItem('pedidoflow-theme', isDark ? 'dark' : 'light');
        if (isDark) {
          themeIcon.textContent = 'dark_mode';
          themeLabel.textContent = 'Modo oscuro';
          themeKnob.classList.add('translate-x-4');
          themeKnob.classList.remove('translate-x-0');
        } else {
          themeIcon.textContent = 'light_mode';
          themeLabel.textContent = 'Modo claro';
          themeKnob.classList.remove('translate-x-4');
          themeKnob.classList.add('translate-x-0');
        }
      };

      themeToggleBtn.addEventListener('click', () => {
        applyTheme(!document.documentElement.classList.contains('dark'));
      });

      // Menú lateral móvil (drawer)
      const sidebarEl = document.getElementById('app-sidebar');
      const sidebarBackdrop = document.getElementById('sidebar-backdrop');
      const openMobileSidebar = () => {
        sidebarEl.classList.remove('-translate-x-full');
        sidebarBackdrop.classList.remove('hidden');
      };
      const closeMobileSidebar = () => {
        sidebarEl.classList.add('-translate-x-full');
        sidebarBackdrop.classList.add('hidden');
      };
      document.getElementById('open-sidebar-btn').addEventListener('click', openMobileSidebar);
      document.getElementById('close-sidebar-btn').addEventListener('click', closeMobileSidebar);
      sidebarBackdrop.addEventListener('click', closeMobileSidebar);

      // Navegación entre las 3 vistas
      const switchView = (viewName) => {
        ['pedidos', 'productos', 'api'].forEach((v) => {
          document.getElementById(`view-${v}`).classList.toggle('hidden', v !== viewName);
        });
        document.querySelectorAll('[data-nav-view]').forEach((btn) => {
          const isActive = btn.getAttribute('data-nav-view') === viewName;
          btn.classList.toggle('bg-light-brand-blue-soft', isActive);
          btn.classList.toggle('dark:bg-dark-brand-blue-soft', isActive);
          btn.classList.toggle('text-light-on-brand-blue-soft', isActive);
          btn.classList.toggle('dark:text-dark-on-brand-blue-soft', isActive);
          btn.classList.toggle('text-light-on-surface-muted', !isActive);
          btn.classList.toggle('dark:text-dark-on-surface-muted', !isActive);
        });
        closeMobileSidebar();
      };

      document.querySelectorAll('[data-nav-view]').forEach((btn) => {
        btn.addEventListener('click', () => switchView(btn.getAttribute('data-nav-view')));
      });

      // Auth & Carga de datos
      const checkHealth = async () => {
        const res = await apiFetch('/api/health');
        const el = document.getElementById('api-health-label');
        el.textContent = res.ok ? 'En línea (HTTP 200)' : `Error (HTTP ${res.status})`;
      };

      const loadProducts = async () => {
        const res = await apiFetch('/api/productos?per_page=100');
        if (!res.ok) return;
        productsCache = res.data.data || [];
        renderProductsTable();
        populateModalProducts();
      };

      const loadOrders = async () => {
        const res = await apiFetch('/api/pedidos?per_page=100');
        if (!res.ok) return;
        ordersCache = res.data.data || [];
        updateMetrics();
        renderTable();
      };

      const login = async (email, password, silent = false) => {
        const res = await apiFetch('/api/auth/login', {
          method: 'POST',
          body: JSON.stringify({ email, password })
        });
        if (!res.ok) {
          showToast(res.data?.message || 'Credenciales inválidas', true);
          return false;
        }
        authToken = res.data.access_token;
        currentUser = res.data.user;

        document.getElementById('login-screen').classList.add('hidden');
        document.getElementById('app-shell').classList.remove('hidden');

        const tenantName = currentUser.tenant?.name || 'Empresa';
        document.getElementById('active-company-label').textContent = tenantName;
        document.getElementById('mobile-company-badge').textContent = tenantName;
        document.getElementById('header-company-name').textContent = tenantName;
        document.getElementById('products-company-name').textContent = tenantName;
        document.getElementById('modal-company-name').textContent = tenantName;
        document.getElementById('user-name').textContent = currentUser.name;
        document.getElementById('user-role').textContent = `Tenant #${currentUser.tenant_id}`;
        document.getElementById('api-tenant-label').textContent = `${tenantName} (#${currentUser.tenant_id})`;

        const initials = currentUser.name.split(' ').map((w) => w[0]).join('').slice(0, 2).toUpperCase();
        document.getElementById('user-initials').textContent = initials || 'AD';

        document.querySelectorAll('.company-option').forEach((opt) => {
          opt.querySelector('.check-icon').classList.toggle('hidden', opt.getAttribute('data-tenant-email') !== email);
        });

        await Promise.all([loadProducts(), loadOrders(), checkHealth()]);
        if (!silent) showToast(`Empresa activa: ${tenantName}`);
        return true;
      };

      // Métricas y Tabla de Pedidos
      const updateMetrics = () => {
        const pendingCount = ordersCache.filter((o) => o.status === 'pendiente').length;
        const inProgressCount = ordersCache.filter((o) => o.status === 'pagado' || o.status === 'procesando').length;
        const totalSales = ordersCache
          .filter((o) => o.status !== 'cancelado')
          .reduce((sum, o) => sum + parseFloat(o.total || 0), 0);

        document.getElementById('metric-pending').textContent = String(pendingCount);
        document.getElementById('metric-in-progress').textContent = String(inProgressCount);
        document.getElementById('metric-total-sales').textContent = formatMoney(totalSales);
      };

      const renderTable = () => {
        const filtered = ordersCache.filter((o) => {
          const matchesStatus = activeStatusFilter === 'Todos' || o.status_label === activeStatusFilter;
          const q = orderSearchQuery.trim().toLowerCase();
          const matchesSearch = !q || o.order_number.toLowerCase().includes(q) || o.customer_name.toLowerCase().includes(q);
          return matchesStatus && matchesSearch;
        });

        const tbody = document.getElementById('orders-tbody');
        const emptyState = document.getElementById('empty-state');

        if (filtered.length === 0) {
          tbody.innerHTML = '';
          emptyState.classList.remove('hidden');
          return;
        }

        emptyState.classList.add('hidden');
        tbody.innerHTML = filtered.map((order) => `
          <tr class="hover:bg-light-canvas dark:hover:bg-dark-surface-subtle transition-colors duration-state-change">
            <td class="py-4 px-5 whitespace-nowrap">
              <span class="font-code text-code-sm text-light-on-surface dark:text-dark-on-surface">${escapeHtml(order.order_number)}</span>
            </td>
            <td class="py-4 px-5">
              <span class="font-body text-body-md text-light-on-surface dark:text-dark-on-surface">${escapeHtml(order.customer_name)}</span>
            </td>
            <td class="py-4 px-5 text-right whitespace-nowrap">
              <span class="font-label text-label-lg text-light-on-surface dark:text-dark-on-surface tabular-nums">${formatMoney(order.total)}</span>
            </td>
            <td class="py-4 px-5 whitespace-nowrap">
              ${renderBadge(order.status_label)}
            </td>
            <td class="py-4 px-5 text-right whitespace-nowrap">
              <button type="button" data-open-order="${order.id}" class="view-detail-btn font-label text-label-md text-light-link dark:text-dark-link hover:underline transition-colors duration-state-change">
                Ver detalle →
              </button>
            </td>
          </tr>
        `).join('');

        tbody.querySelectorAll('.view-detail-btn').forEach((btn) => {
          btn.addEventListener('click', () => openDrawer(Number(btn.getAttribute('data-open-order'))));
        });
      };

      // Tabla de Productos
      const renderProductsTable = () => {
        const q = productSearchQuery.trim().toLowerCase();
        const filtered = productsCache.filter((p) => !q || p.sku.toLowerCase().includes(q) || p.name.toLowerCase().includes(q));
        const tbody = document.getElementById('products-tbody');

        tbody.innerHTML = filtered.map((p) => {
          const badge = p.stock === 0
            ? renderBadge('Cancelado').replace('Cancelado', 'Sin stock')
            : (p.stock <= 5
              ? renderBadge('Pendiente').replace('Pendiente', `${p.stock} uds.`)
              : renderBadge('Enviado').replace('Enviado', `${p.stock} uds.`));
          return `
            <tr class="hover:bg-light-canvas dark:hover:bg-dark-surface-subtle transition-colors duration-state-change">
              <td class="py-4 px-6 font-code text-code-sm">${escapeHtml(p.sku)}</td>
              <td class="py-4 px-6 font-body text-body-md">${escapeHtml(p.name)}</td>
              <td class="py-4 px-6 text-right font-label text-label-lg tabular-nums">${formatMoney(p.unit_price)}</td>
              <td class="py-4 px-6">${badge}</td>
              <td class="py-4 px-6 text-right">
                <button type="button" data-edit-product="${p.id}" class="edit-product-btn font-label text-label-md text-light-link dark:text-dark-link hover:underline">Editar</button>
              </td>
            </tr>
          `;
        }).join('');

        tbody.querySelectorAll('.edit-product-btn').forEach((btn) => {
          btn.addEventListener('click', () => openEditProductModal(Number(btn.getAttribute('data-edit-product'))));
        });
      };

      // Drawer Detalle del Pedido
      const renderDrawerContent = (order) => {
        selectedOrder = order;
        document.getElementById('drawer-order-code').textContent = order.order_number;
        document.getElementById('drawer-status-badge').innerHTML = renderBadge(order.status_label);
        document.getElementById('drawer-customer-meta').textContent = `${order.customer_name} · ${order.customer_email}`;

        const payRefEl = document.getElementById('drawer-payment-ref');
        if (order.payment_reference) {
          payRefEl.textContent = `Ref. de pago: ${order.payment_reference}`;
          payRefEl.classList.remove('hidden');
        } else {
          payRefEl.classList.add('hidden');
        }

        const stepper = document.getElementById('drawer-stepper');
        const canceledBanner = document.getElementById('drawer-canceled-banner');
        const currentIdx = STATUS_FLOW.indexOf(order.status_label);

        if (order.status === 'cancelado') {
          stepper.classList.add('hidden');
          canceledBanner.classList.remove('hidden');
        } else {
          stepper.classList.remove('hidden');
          canceledBanner.classList.add('hidden');
          stepper.innerHTML = STATUS_FLOW.map((step, idx) => {
            const isDone = idx <= currentIdx;
            const barClass = isDone ? 'bg-brand-blue' : 'bg-light-border dark:bg-dark-border-strong';
            const textClass = isDone
              ? 'text-light-on-surface dark:text-dark-on-surface font-medium'
              : 'text-light-on-surface-subtle dark:text-dark-on-surface-subtle';
            return `
              <div class="flex flex-col gap-1.5">
                <div class="h-1.5 w-full rounded-full ${barClass}"></div>
                <span class="font-label text-label-sm ${textClass} truncate">${step}</span>
              </div>
            `;
          }).join('');
        }

        const itemsList = document.getElementById('drawer-items-list');
        itemsList.innerHTML = (order.items || []).map((item) => `
          <div class="py-3 flex items-center justify-between gap-3">
            <div class="min-w-0 flex flex-col">
              <span class="font-body text-body-md text-light-on-surface dark:text-dark-on-surface truncate">${escapeHtml(item.product_name)}</span>
              <span class="font-body text-body-sm text-light-on-surface-subtle dark:text-dark-on-surface-subtle tabular-nums">${item.quantity} × ${formatMoney(item.unit_price)}</span>
            </div>
            <span class="font-label text-label-md text-light-on-surface dark:text-dark-on-surface tabular-nums shrink-0">${formatMoney(item.subtotal)}</span>
          </div>
        `).join('');

        document.getElementById('drawer-subtotal').textContent = formatMoney(order.subtotal);
        document.getElementById('drawer-tax').textContent = formatMoney(order.tax);
        document.getElementById('drawer-total').textContent = formatMoney(order.total);

        const histSection = document.getElementById('drawer-history-section');
        const histList = document.getElementById('drawer-history-list');
        if (order.status_history && order.status_history.length > 0) {
          histSection.classList.remove('hidden');
          histList.innerHTML = order.status_history.map((h) => `
            <div class="flex items-center justify-between gap-2">
              <span class="text-light-on-surface-muted dark:text-dark-on-surface-muted"><strong class="text-light-on-surface dark:text-dark-on-surface uppercase text-[11px]">${escapeHtml(h.to_status)}</strong> · ${escapeHtml(h.comment || '')}</span>
            </div>
          `).join('');
        } else {
          histSection.classList.add('hidden');
        }

        const advanceBtn = document.getElementById('drawer-advance-btn');
        const advanceLabel = document.getElementById('drawer-advance-label');
        const invoiceBtn = document.getElementById('drawer-invoice-btn');
        const cancelBtn = document.getElementById('drawer-cancel-btn');

        const nextInfo = NEXT_ACTION_LABEL[order.status];
        if (!nextInfo) {
          advanceBtn.classList.add('hidden');
          cancelBtn.classList.add('hidden');
        } else {
          advanceBtn.classList.remove('hidden');
          cancelBtn.classList.remove('hidden');
          advanceLabel.textContent = nextInfo.label;
        }

        const canDownloadPdf = order.status !== 'pendiente' && order.status !== 'cancelado';
        invoiceBtn.classList.toggle('hidden', !canDownloadPdf);
      };

      const openDrawer = async (orderId) => {
        const res = await apiFetch(`/api/pedidos/${orderId}`);
        if (!res.ok) {
          showToast('No se pudo cargar el detalle del pedido', true);
          return;
        }
        renderDrawerContent(res.data.data);
        document.getElementById('drawer-backdrop').classList.remove('hidden');
        document.getElementById('order-drawer').classList.remove('hidden');
      };

      const closeDrawer = () => {
        selectedOrder = null;
        document.getElementById('drawer-backdrop').classList.add('hidden');
        document.getElementById('order-drawer').classList.add('hidden');
      };

      document.getElementById('close-drawer-btn').addEventListener('click', closeDrawer);
      document.getElementById('drawer-backdrop').addEventListener('click', closeDrawer);

      const transitionSelectedOrder = async (nextStatus) => {
        if (!selectedOrder) return;
        const res = await apiFetch(`/api/pedidos/${selectedOrder.id}/estado`, {
          method: 'PUT',
          body: JSON.stringify({ status: nextStatus })
        });
        if (!res.ok) {
          showToast(res.data?.message || 'Transición no permitida', true);
          return;
        }
        renderDrawerContent(res.data.data);
        await Promise.all([loadOrders(), loadProducts()]);
        showToast(`Pedido ${res.data.data.order_number} actualizado a ${res.data.data.status_label}`);
      };

      document.getElementById('drawer-advance-btn').addEventListener('click', () => {
        if (!selectedOrder) return;
        const nextInfo = NEXT_ACTION_LABEL[selectedOrder.status];
        if (nextInfo) transitionSelectedOrder(nextInfo.next);
      });

      document.getElementById('drawer-cancel-btn').addEventListener('click', () => {
        transitionSelectedOrder('cancelado');
      });

      document.getElementById('drawer-invoice-btn').addEventListener('click', async () => {
        if (!selectedOrder) return;
        const response = await fetch(`/api/pedidos/${selectedOrder.id}/factura`, {
          headers: { 'Authorization': `Bearer ${authToken}`, 'Accept': 'application/pdf' }
        });
        if (!response.ok) {
          showToast('Factura PDF disponible a partir de estado Pagado', true);
          return;
        }
        const blob = await response.blob();
        const url = URL.createObjectURL(blob);
        window.open(url, '_blank');
        showToast(`Factura PDF de ${selectedOrder.order_number} generada`);
      });

      // Tabs y buscadores
      document.querySelectorAll('.status-tab').forEach((tab) => {
        tab.addEventListener('click', () => {
          activeStatusFilter = tab.getAttribute('data-status');
          document.querySelectorAll('.status-tab').forEach((t) => {
            const isSelected = t === tab;
            t.setAttribute('aria-selected', String(isSelected));
            t.classList.toggle('border-light-link', isSelected);
            t.classList.toggle('dark:border-dark-link', isSelected);
            t.classList.toggle('text-light-link', isSelected);
            t.classList.toggle('dark:text-dark-link', isSelected);
            t.classList.toggle('border-transparent', !isSelected);
            t.classList.toggle('text-light-on-surface-muted', !isSelected);
            t.classList.toggle('dark:text-dark-on-surface-muted', !isSelected);
          });
          renderTable();
        });
      });

      document.getElementById('order-search').addEventListener('input', (e) => {
        orderSearchQuery = e.target.value;
        renderTable();
      });

      document.getElementById('product-search').addEventListener('input', (e) => {
        productSearchQuery = e.target.value;
        renderProductsTable();
      });

      // Switcher multitenant
      const companyBtn = document.getElementById('company-switcher-btn');
      const companyDropdown = document.getElementById('company-dropdown');

      companyBtn.addEventListener('click', () => {
        const isOpen = !companyDropdown.classList.contains('hidden');
        companyDropdown.classList.toggle('hidden', isOpen);
        companyBtn.setAttribute('aria-expanded', String(!isOpen));
      });

      document.querySelectorAll('.company-option').forEach((opt) => {
        opt.addEventListener('click', async () => {
          const email = opt.getAttribute('data-tenant-email');
          companyDropdown.classList.add('hidden');
          companyBtn.setAttribute('aria-expanded', 'false');
          closeDrawer();
          closeMobileSidebar();
          await login(email, 'Password123!');
        });
      });

      document.addEventListener('click', (e) => {
        if (!document.getElementById('company-switcher-wrapper').contains(e.target)) {
          companyDropdown.classList.add('hidden');
          companyBtn.setAttribute('aria-expanded', 'false');
        }
      });

      // Modal Nuevo Pedido
      const orderModal = document.getElementById('new-order-modal');
      const productSelect = document.getElementById('input-product');
      const qtyInput = document.getElementById('input-qty');

      const populateModalProducts = () => {
        const available = productsCache.filter((p) => p.is_active && p.stock > 0);
        productSelect.innerHTML = available.length > 0
          ? available.map((p) => `<option value="${p.id}" data-price="${p.unit_price}">${escapeHtml(p.name)} (${formatMoney(p.unit_price)} · Stock: ${p.stock})</option>`).join('')
          : '<option value="">Sin productos con stock</option>';
        updateModalTotals();
      };

      const updateModalTotals = () => {
        const opt = productSelect.options[productSelect.selectedIndex];
        const price = opt ? parseFloat(opt.getAttribute('data-price') || '0') : 0;
        const qty = Math.max(1, parseInt(qtyInput.value || '1', 10));
        const subtotal = price * qty;
        const tax = subtotal * 0.15;
        const total = subtotal + tax;
        document.getElementById('modal-subtotal').textContent = formatMoney(subtotal);
        document.getElementById('modal-tax').textContent = formatMoney(tax);
        document.getElementById('modal-total').textContent = formatMoney(total);
      };

      productSelect.addEventListener('change', updateModalTotals);
      qtyInput.addEventListener('input', updateModalTotals);

      document.getElementById('open-new-order-btn').addEventListener('click', () => {
        populateModalProducts();
        orderModal.classList.remove('hidden');
      });

      const closeOrderModal = () => orderModal.classList.add('hidden');
      document.getElementById('close-modal-btn').addEventListener('click', closeOrderModal);
      document.getElementById('cancel-modal-btn').addEventListener('click', closeOrderModal);

      document.getElementById('new-order-form').addEventListener('submit', async (e) => {
        e.preventDefault();
        const productId = Number(productSelect.value);
        if (!productId) {
          showToast('No hay productos con stock disponible', true);
          return;
        }
        const res = await apiFetch('/api/pedidos', {
          method: 'POST',
          headers: { 'Idempotency-Key': `pf-${Date.now()}-${Math.random().toString(36).slice(2, 7)}` },
          body: JSON.stringify({
            customer_name: document.getElementById('input-customer-name').value.trim(),
            customer_email: document.getElementById('input-customer-email').value.trim(),
            items: [{ product_id: productId, quantity: Number(qtyInput.value) }]
          })
        });
        if (!res.ok) {
          showToast(res.data?.message || 'Error al crear el pedido', true);
          return;
        }
        e.target.reset();
        qtyInput.value = '2';
        closeOrderModal();
        await Promise.all([loadOrders(), loadProducts()]);
        showToast(`Pedido ${res.data.data.order_number} creado correctamente`);
      });

      // Modal Producto
      const prodModal = document.getElementById('product-modal');
      const closeProdModal = () => prodModal.classList.add('hidden');
      document.getElementById('close-product-modal-btn').addEventListener('click', closeProdModal);
      document.getElementById('cancel-product-modal-btn').addEventListener('click', closeProdModal);

      document.getElementById('open-new-product-btn').addEventListener('click', () => {
        document.getElementById('product-modal-title').textContent = 'Nuevo producto';
        document.getElementById('prod-id').value = '';
        document.getElementById('product-form').reset();
        document.getElementById('prod-stock').value = '10';
        prodModal.classList.remove('hidden');
      });

      const openEditProductModal = (id) => {
        const p = productsCache.find((item) => item.id === id);
        if (!p) return;
        document.getElementById('product-modal-title').textContent = `Editar ${p.sku}`;
        document.getElementById('prod-id').value = p.id;
        document.getElementById('prod-sku').value = p.sku;
        document.getElementById('prod-name').value = p.name;
        document.getElementById('prod-price').value = p.unit_price;
        document.getElementById('prod-stock').value = p.stock;
        prodModal.classList.remove('hidden');
      };

      document.getElementById('product-form').addEventListener('submit', async (e) => {
        e.preventDefault();
        const id = document.getElementById('prod-id').value;
        const payload = {
          sku: document.getElementById('prod-sku').value.trim(),
          name: document.getElementById('prod-name').value.trim(),
          unit_price: Number(document.getElementById('prod-price').value),
          stock: Number(document.getElementById('prod-stock').value)
        };
        const res = await apiFetch(id ? `/api/productos/${id}` : '/api/productos', {
          method: id ? 'PUT' : 'POST',
          body: JSON.stringify(payload)
        });
        if (!res.ok) {
          showToast(res.data?.message || 'Error al guardar el producto', true);
          return;
        }
        closeProdModal();
        await loadProducts();
        showToast(id ? 'Producto actualizado' : 'Producto creado en el inventario');
      });

      // Logout y Login manual
      document.getElementById('logout-btn').addEventListener('click', async () => {
        if (authToken) await apiFetch('/api/auth/logout', { method: 'POST' });
        authToken = null;
        currentUser = null;
        ordersCache = [];
        productsCache = [];
        closeDrawer();
        document.getElementById('app-shell').classList.add('hidden');
        document.getElementById('login-screen').classList.remove('hidden');
        showToast('Sesión cerrada');
      });

      document.getElementById('login-form').addEventListener('submit', async (e) => {
        e.preventDefault();
        await login(
          document.getElementById('login-email').value.trim(),
          document.getElementById('login-password').value
        );
      });

      document.querySelectorAll('[data-quick-login]').forEach((btn) => {
        btn.addEventListener('click', () => login(btn.getAttribute('data-quick-login'), 'Password123!'));
      });

      document.getElementById('refresh-health-btn').addEventListener('click', async () => {
        await checkHealth();
        showToast('Estado de la API actualizado');
      });

      // Boot inicial: Modo oscuro por defecto + inicio automático en Tenant A
      const savedTheme = localStorage.getItem('pedidoflow-theme');
      applyTheme(savedTheme ? savedTheme === 'dark' : true);
      login('admin@pacifico.local', 'Password123!', true);
    })();
  </script>
</body>
</html>
