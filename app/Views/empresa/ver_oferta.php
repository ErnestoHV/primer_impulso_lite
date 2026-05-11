<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ver Oferta</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Outfit', sans-serif;
        background-color: #e8e8d8;
        min-height: 100vh;
        display: flex;
    }

    /* SIDEBAR */
    .sidebar {
        width: 240px;
        min-height: 100vh;
        background: linear-gradient(180deg, #13BD92 0%, #2a5bd4 55%, #361e85 100%);
        display: flex;
        flex-direction: column;
        flex-shrink: 0;
        transition: width 0.28s cubic-bezier(0.4, 0, 0.2, 1);
        overflow: hidden;
        position: sticky;
        top: 0;
        height: 100vh;
    }

    .sidebar.collapsed {
        width: 64px;
    }

    .sidebar-header {
        padding: 18px 16px 14px;
        display: flex;
        align-items: center;
        gap: 12px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.12);
        min-height: 72px;
        flex-shrink: 0;
    }

    .toggle-btn {
        width: 32px;
        height: 32px;
        border: none;
        background: rgba(255, 255, 255, 0.15);
        border-radius: 8px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        transition: background 0.2s;
        color: white;
    }

    .toggle-btn:hover {
        background: rgba(255, 255, 255, 0.28);
    }

    .sidebar-title {
        font-size: 17px;
        font-weight: 700;
        color: #fff;
        white-space: nowrap;
        overflow: hidden;
        opacity: 1;
        transition: opacity 0.2s, width 0.2s;
    }

    .sidebar.collapsed .sidebar-title {
        opacity: 0;
        width: 0;
    }

    .sidebar-nav {
        flex: 1;
        padding: 12px 8px;
        display: flex;
        flex-direction: column;
        gap: 2px;
        overflow-y: auto;
        overflow-x: hidden;
    }

    .nav-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px 10px;
        border-radius: 8px;
        text-decoration: none;
        color: rgba(255, 255, 255, 0.8);
        font-size: 15px;
        font-weight: 500;
        white-space: nowrap;
        cursor: pointer;
        border: none;
        background: none;
        width: 100%;
        text-align: left;
        font-family: 'Outfit', sans-serif;
        position: relative;
        transition: background 0.15s, color 0.15s;
    }

    .nav-item:hover {
        background: rgba(255, 255, 255, 0.15);
        color: #fff;
    }

    .nav-item.active {
        background: rgba(255, 255, 255, 0.2);
        color: #fff;
        font-weight: 600;
    }

    .nav-item.active::before {
        content: '';
        position: absolute;
        left: 0;
        top: 6px;
        bottom: 6px;
        width: 3px;
        background: #f5d832;
        border-radius: 0 2px 2px 0;
    }

    .nav-icon {
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        border-radius: 6px;
        transition: background 0.15s;
    }

    .nav-item:hover .nav-icon,
    .nav-item.active .nav-icon {
        background: rgba(255, 255, 255, 0.15);
    }

    .nav-label {
        overflow: hidden;
        opacity: 1;
        transition: opacity 0.2s;
        white-space: nowrap;
    }

    .sidebar.collapsed .nav-label {
        opacity: 0;
    }

    .sidebar.collapsed .nav-item {
        justify-content: center;
        padding: 10px;
    }

    .sidebar.collapsed .nav-item::after {
        content: attr(data-tooltip);
        position: absolute;
        left: calc(100% + 12px);
        top: 50%;
        transform: translateY(-50%);
        background: rgba(30, 30, 30, 0.92);
        color: #fff;
        font-size: 13px;
        font-weight: 500;
        padding: 6px 10px;
        border-radius: 6px;
        white-space: nowrap;
        pointer-events: none;
        opacity: 0;
        transition: opacity 0.15s;
        z-index: 999;
    }

    .sidebar.collapsed .nav-item:hover::after {
        opacity: 1;
    }

    .nav-separator {
        height: 1px;
        background: rgba(255, 255, 255, 0.12);
        margin: 8px 8px;
    }

    .sidebar-footer {
        padding: 12px 8px;
        border-top: 1px solid rgba(255, 255, 255, 0.12);
        flex-shrink: 0;
    }

    .company-info {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 8px 10px;
        border-radius: 8px;
        text-decoration: none;
        overflow: hidden;
        transition: background 0.15s;
        cursor: pointer;
    }

    .company-info:hover {
        background: rgba(255, 255, 255, 0.15);
    }

    .company-avatar {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: linear-gradient(135deg, #f5d832, #ffa500);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
        font-weight: 700;
        color: #1a1a1a;
        flex-shrink: 0;
        overflow: hidden;
        border: 2px solid #f5d832;
    }

    .company-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .company-text {
        overflow: hidden;
        flex: 1;
    }

    .company-name {
        font-size: 13px;
        font-weight: 700;
        color: #fff;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        display: block;
        opacity: 1;
        transition: opacity 0.2s;
    }

    .company-type {
        font-size: 11px;
        color: rgba(255, 255, 255, 0.6);
        white-space: nowrap;
        display: block;
        opacity: 1;
        transition: opacity 0.2s;
    }

    .sidebar.collapsed .company-name,
    .sidebar.collapsed .company-type {
        opacity: 0;
        width: 0;
    }

    .sidebar.collapsed .company-info {
        justify-content: center;
        padding: 8px;
        position: relative;
    }

    .sidebar.collapsed .company-text {
        width: 0;
        overflow: hidden;
    }

    .sidebar.collapsed .company-info::after {
        content: attr(data-tooltip);
        position: absolute;
        left: calc(100% + 12px);
        top: 50%;
        transform: translateY(-50%);
        background: rgba(30, 30, 30, 0.92);
        color: #fff;
        font-size: 13px;
        font-weight: 500;
        padding: 6px 10px;
        border-radius: 6px;
        white-space: nowrap;
        pointer-events: none;
        opacity: 0;
        transition: opacity 0.15s;
        z-index: 999;
    }

    .sidebar.collapsed .company-info:hover::after {
        opacity: 1;
    }

    /* ÁREA PRINCIPAL */
    .main-area {
        flex: 1;
        display: flex;
        flex-direction: column;
        min-width: 0;
    }

    .navbar {
        background: linear-gradient(135deg, #13BD92 0%, #2a5bd4 60%, #361e85 100%);
        padding: 14px 24px;
        display: flex;
        align-items: center;
        gap: 16px;
        position: sticky;
        top: 0;
        z-index: 100;
    }

    .navbar-title {
        font-size: 20px;
        font-weight: 700;
        color: #fff;
        white-space: nowrap;
    }

    .content {
        flex: 1;
        padding: 32px 24px 80px;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 24px;
    }

    .details-container,
    .candidates-container {
        width: 100%;
        max-width: 800px;
    }

    .card {
        background: #f0f0e8;
        border-radius: 12px;
        padding: 32px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.07);
    }

    .card h2 {
        font-size: 24px;
        font-weight: 700;
        color: #1a1a1a;
        margin-bottom: 8px;
    }

    .offer-meta {
        display: flex;
        gap: 20px;
        margin-bottom: 24px;
        border-bottom: 2px solid rgba(0, 0, 0, 0.05);
        padding-bottom: 16px;
    }

    .offer-meta span {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 14px;
        color: #555;
        font-weight: 500;
    }

    .offer-desc {
        font-size: 16px;
        line-height: 1.6;
        color: #333;
        margin-bottom: 24px;
        white-space: pre-wrap;
    }

    .btn-container {
        display: flex;
        justify-content: center;
        gap: 12px;
        margin-top: 32px;
    }

    .btn {
        padding: 10px 16px;
        border-radius: 8px;
        border: none;
        text-decoration: none;
        font-family: 'Outfit', sans-serif;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: transform 0.15s, box-shadow 0.15s;
    }

    .btn:hover {
        transform: translateY(-2px);
    }

    .btn-primary {
        background: #13BD92;
        color: #fff;
    }

    .btn-edit {
        background: #f5d832;
        color: #1a1a1a;
    }

    .btn-back {
        background: #dcdccc;
        color: #1a1a1a;
    }

    /* TABLA DE CANDIDATOS */
    .table-wrapper {
        overflow-x: auto;
        margin-top: 16px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        min-width: 600px;
    }

    th,
    td {
        padding: 14px 16px;
        text-align: left;
        border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        font-size: 14px;
    }

    th {
        background: rgba(0, 0, 0, 0.03);
        font-weight: 600;
        color: #333;
    }

    td {
        color: #555;
    }

    tr:last-child td {
        border-bottom: none;
    }

    .status-badge {
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
        background: #e2e8f0;
        color: #475569;
        display: inline-block;
    }

    .status-Enviado {
        background: #dbeafe;
        color: #1e3a8a;
    }

    .status-En_revision {
        background: #fef3c7;
        color: #b45309;
    }

    .status-Aceptado {
        background: #d1fae5;
        color: #065f46;
    }

    .status-Rechazado {
        background: #fee2e2;
        color: #b91c1c;
    }

    .status-Cancelado {
        background: #f3f4f6;
        color: #6b7280;
    }

    .btn-cv {
        padding: 6px 12px;
        background: #2a5bd4;
        color: white;
        text-decoration: none;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        transition: background 0.2s;
    }

    .btn-cv:hover {
        background: #1e40af;
    }

    /* ── Botón Evaluar con IA ── */
    .btn-evaluar-ia {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 9px 18px;
        background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
        color: #f5d832;
        border: none;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        transition: opacity 0.2s, transform 0.1s;
        letter-spacing: .3px;
    }
    .btn-evaluar-ia:hover  { opacity: .88; transform: translateY(-1px); }
    .btn-evaluar-ia:active { transform: translateY(0); }
    .btn-evaluar-ia:disabled { opacity: .5; cursor: not-allowed; transform: none; }

    /* ── Tabla ranking IA ── */
    .tabla-ia {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
    }
    .tabla-ia th {
        background: #f8f9fa;
        padding: 9px 12px;
        text-align: left;
        font-weight: 700;
        color: #374151;
        border-bottom: 2px solid #e5e7eb;
        white-space: nowrap;
    }
    .tabla-ia td {
        padding: 10px 12px;
        border-bottom: 1px solid #f3f4f6;
        vertical-align: top;
    }
    .tabla-ia tr:last-child td { border-bottom: none; }
    .tabla-ia tr:hover td { background: #fafafa; }

    .badge-nivel {
        display: inline-block;
        padding: 3px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .4px;
    }
    .badge-verde    { background: #d1fae5; color: #065f46; }
    .badge-amarillo { background: #fef3c7; color: #92400e; }
    .badge-rojo     { background: #fee2e2; color: #991b1b; }

    .pct-bar-wrap { display:flex; align-items:center; gap:8px; }
    .pct-bar {
        flex:1; height:8px; background:#e5e7eb; border-radius:4px; overflow:hidden;
    }
    .pct-bar-fill { height:100%; border-radius:4px; transition: width .4s; }
    .pct-num { font-weight:700; font-size:13px; min-width:34px; text-align:right; }

    @keyframes spin { to { transform: rotate(360deg); } }

    /* ── Resumen de estados ── */
    .status-summary {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 20px;
    }

    .summary-chip {
        display: flex;
        align-items: center;
        gap: 6px;
        padding: 6px 14px;
        border-radius: 50px;
        font-size: 13px;
        font-weight: 600;
    }

    .chip-total    { background: #e8e8d8; color: #333; }
    .chip-enviado  { background: #dbeafe; color: #1e3a8a; }
    .chip-revision { background: #fef3c7; color: #b45309; }
    .chip-aceptado { background: #d1fae5; color: #065f46; }
    .chip-rechazado{ background: #fee2e2; color: #b91c1c; }

    /* ── Botón cerrar convocatoria ── */
    .btn-cerrar {
        background: #1a1a1a;
        color: #fff;
        padding: 10px 16px;
        border-radius: 8px;
        border: none;
        font-family: 'Outfit', sans-serif;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 8px;
        transition: background 0.2s, transform 0.15s;
    }

    .btn-cerrar:hover   { background: #333; transform: translateY(-2px); }
    .btn-cerrar:disabled{ opacity: 0.45; cursor: not-allowed; transform: none; }

    /* ── Select de estado ── */
    .estado-select {
        padding: 5px 8px;
        border: 1.5px solid #ddd;
        border-radius: 6px;
        font-family: 'Outfit', sans-serif;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        background: #fff;
        outline: none;
        min-width: 130px;
    }

    .estado-select:focus { border-color: #f5d832; }
    .estado-select:disabled { opacity: 0.5; cursor: not-allowed; }

    /* ── Carta de presentación expandible ── */
    .btn-carta {
        padding: 4px 10px;
        background: transparent;
        border: 1.5px solid #2a5bd4;
        color: #2a5bd4;
        border-radius: 6px;
        font-family: 'Outfit', sans-serif;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.2s, color 0.2s;
        white-space: nowrap;
    }

    .btn-carta:hover { background: #2a5bd4; color: #fff; }

    .carta-row td {
        background: rgba(42, 91, 212, 0.04);
        padding: 14px 16px;
    }

    .carta-text {
        font-size: 14px;
        color: #444;
        line-height: 1.6;
        white-space: pre-wrap;
        border-left: 3px solid #2a5bd4;
        padding-left: 12px;
    }

    /* ── Retroalimentación ── */
    .retro-badge {
        display: inline-block;
        padding: 3px 8px;
        background: rgba(19,189,146,0.12);
        color: #0a7a5a;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 700;
        margin-left: 6px;
    }

    /* ── Modal retroalimentación ── */
    .modal-backdrop {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0,0,0,0.5);
        backdrop-filter: blur(3px);
        z-index: 9999;
        align-items: center;
        justify-content: center;
    }

    .modal-backdrop.open { display: flex; }

    .modal-box {
        background: #f0f0e8;
        border-radius: 14px;
        padding: 32px;
        width: 100%;
        max-width: 480px;
        box-shadow: 0 20px 50px rgba(0,0,0,0.25);
        position: relative;
    }

    .modal-box h3 { font-size: 18px; font-weight: 700; margin-bottom: 6px; }
    .modal-box p  { font-size: 14px; color: #666; margin-bottom: 18px; }

    .modal-textarea {
        width: 100%;
        min-height: 110px;
        padding: 11px 14px;
        border: 2px solid #ddd;
        border-radius: 8px;
        font-family: 'Outfit', sans-serif;
        font-size: 14px;
        resize: vertical;
        outline: none;
        margin-bottom: 16px;
    }

    .modal-textarea:focus { border-color: #f5d832; }

    .modal-actions { display: flex; gap: 10px; justify-content: flex-end; }

    .btn-modal-cancel {
        padding: 10px 18px;
        background: #dcdccc;
        color: #1a1a1a;
        border: none;
        border-radius: 8px;
        font-family: 'Outfit', sans-serif;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
    }

    .btn-modal-confirm {
        padding: 10px 18px;
        background: #13BD92;
        color: #fff;
        border: none;
        border-radius: 8px;
        font-family: 'Outfit', sans-serif;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
        transition: background 0.2s;
    }

    .btn-modal-confirm:hover    { background: #0fa57e; }
    .btn-modal-confirm.rechazar { background: #dc2626; }
    .btn-modal-confirm.rechazar:hover { background: #b91c1c; }

    /* Flash inline */
    .flash-inline {
        padding: 10px 14px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 16px;
    }
    .flash-inline.ok  { background: #d1fae5; color: #065f46; }
    .flash-inline.err { background: #fee2e2; color: #b91c1c; }
    </style>
</head>

<body>

    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <button class="toggle-btn" onclick="toggleSidebar()" aria-label="Contraer menú">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                    stroke-linecap="round" stroke-linejoin="round">
                    <line x1="3" y1="6" x2="21" y2="6" />
                    <line x1="3" y1="12" x2="21" y2="12" />
                    <line x1="3" y1="18" x2="21" y2="18" />
                </svg>
            </button>
            <span class="sidebar-title">Menú</span>
        </div>

        <nav class="sidebar-nav">
            <a href="<?= base_url('empresa/aterrizaje') ?>" class="nav-item" data-tooltip="Inicio">
                <div class="nav-icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                        <polyline points="9 22 9 12 15 12 15 22" />
                    </svg>
                </div>
                <span class="nav-label">Inicio</span>
            </a>

            <a href="<?= base_url('empresa/oferta/crear') ?>" class="nav-item" data-tooltip="Crear oferta">
                <div class="nav-icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10" />
                        <line x1="12" y1="8" x2="12" y2="16" />
                        <line x1="8" y1="12" x2="16" y2="12" />
                    </svg>
                </div>
                <span class="nav-label">Crear oferta</span>
            </a>

            <a href="<?= base_url('empresa/aterrizaje') ?>" class="nav-item active" data-tooltip="Mis ofertas">
                <div class="nav-icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                        <polyline points="14 2 14 8 20 8" />
                        <line x1="16" y1="13" x2="8" y2="13" />
                        <line x1="16" y1="17" x2="8" y2="17" />
                    </svg>
                </div>
                <span class="nav-label">Mis ofertas</span>
            </a>

            <div class="nav-separator"></div>

            <a href="<?= base_url('empresa/perfil') ?>" class="nav-item" data-tooltip="Perfil">
                <div class="nav-icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                        <circle cx="12" cy="7" r="4" />
                    </svg>
                </div>
                <span class="nav-label">Perfil</span>
            </a>

            <a href="<?= base_url('LoginController/logOut') ?>" class="nav-item" style="color:rgba(255,200,200,0.85);"
                data-tooltip="Cerrar sesión">
                <div class="nav-icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                        <polyline points="16 17 21 12 16 7" />
                        <line x1="21" y1="12" x2="9" y2="12" />
                    </svg>
                </div>
                <span class="nav-label">Cerrar sesión</span>
            </a>
        </nav>

        <div class="sidebar-footer">
            <a href="<?= base_url('empresa/perfil') ?>" class="company-info"
                data-tooltip="<?= esc($empresa['nombre_e'] ?? session()->get('nombre_u') ?? 'Empresa') ?>">
                <div class="company-avatar">
                    <?php if (!empty($empresa['foto_perfil'])): ?>
                    <img src="<?= base_url('uploads/fotos/' . esc($empresa['foto_perfil'])) ?>" alt="Logo empresa">
                    <?php else: ?>
                    <?= strtoupper(mb_substr($empresa['nombre_e'] ?? session()->get('nombre_u') ?? 'E', 0, 1)) ?>
                    <?php endif; ?>
                </div>
                <div class="company-text">
                    <span
                        class="company-name"><?= esc($empresa['nombre_e'] ?? session()->get('nombre_u') ?? 'Empresa') ?></span>
                    <span class="company-type">Empresa</span>
                </div>
            </a>
        </div>
    </aside>

    <div class="main-area">
        <nav class="navbar">
            <span class="navbar-title">Detalle de la Oferta</span>
        </nav>

        <div class="content">

            <!-- Info Oferta -->
            <div class="details-container">
                <div class="card">
                    <h2><?= esc($oferta['titulo']) ?></h2>

                    <div class="offer-meta">
                        <span>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="2" y="7" width="20" height="14" rx="2" ry="2" />
                                <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16" />
                            </svg>
                            $<?= esc($oferta['salario']) ?> MXN
                        </span>
                        <span>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z" />
                                <circle cx="12" cy="10" r="3" />
                            </svg>
                            <?= esc($oferta['ubicacion']) ?>
                        </span>
                        <span>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="4" width="18" height="18" rx="2" ry="2" />
                                <line x1="16" y1="2" x2="16" y2="6" />
                                <line x1="8" y1="2" x2="8" y2="6" />
                                <line x1="3" y1="10" x2="21" y2="10" />
                            </svg>
                            <?= date('d M Y', strtotime($oferta['fecha_publicacion'])) ?>
                        </span>
                    </div>

                    <h2 class="section-title">Descripción</h2>
                    <div class="offer-desc"><?= esc($oferta['descripcion']) ?></div>

                    <!-- Requisitos -->
                    <h2 class="section-title">Requisitos</h2>
                    <ul class="requirements-list">
                        <?php if (!empty($requisitos)): ?>
                        <?php foreach ($requisitos as $r): ?>
                        <li><?= esc(trim($r)) ?></li>
                        <?php endforeach; ?>
                        <?php else: ?>
                        <li>No se especificaron requisitos.</li>
                        <?php endif; ?>
                    </ul>

                    <!-- Beneficios -->
                    <h2 class="section-title">Beneficios</h2>
                    <ul class="requirements-list">
                        <?php if (!empty($beneficios)): ?>
                        <?php foreach ($beneficios as $b): ?>
                        <li><?= esc(trim($b)) ?></li>
                        <?php endforeach; ?>
                        <?php else: ?>
                        <li>No se especificaron beneficios.</li>
                        <?php endif; ?>
                    </ul>

                    <div class="btn-container">
                        <a href="<?= base_url('empresa/oferta/editar/' . $oferta['id_oferta']) ?>" class="btn btn-edit">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
                                <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z" />
                            </svg>
                            Editar Oferta
                        </a>

                        <?php if ($oferta['estado_oferta'] !== 'Cerrada'): ?>
                        <button id="btnCerrar" class="btn btn-cerrar"
                            onclick="confirmarCierre(<?= (int)$oferta['id_oferta'] ?>)">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"/>
                                <line x1="15" y1="9" x2="9" y2="15"/>
                                <line x1="9" y1="9" x2="15" y2="15"/>
                            </svg>
                            Cerrar convocatoria
                        </button>
                        <?php else: ?>
                        <span class="btn btn-back" style="opacity:0.55; cursor:default;">Convocatoria cerrada</span>
                        <?php endif; ?>

                        <a href="<?= base_url('empresa/aterrizaje') ?>" class="btn btn-back">Volver a mis ofertas</a>
                    </div>
                </div>
            </div>

            <!-- Postulaciones -->
            <div class="candidates-container">
                <div class="card">
                    <div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px;">
                        <h2 style="margin:0;">Postulaciones Recibidas (<?= count($postulaciones) ?>)</h2>
                        <?php if (!empty($postulaciones)): ?>
                        <button id="btnEvaluarIA" class="btn-evaluar-ia"
                            onclick="evaluarCandidatosIA(<?= (int)$oferta['id_oferta'] ?>)">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"/>
                                <path d="M12 8v4l3 3"/>
                            </svg>
                            Evaluar con IA
                        </button>
                        <?php endif; ?>
                    </div>

                    <!-- Panel de resultados IA (oculto hasta ejecutar la evaluación) -->
                    <div id="panelIA" style="display:none; margin-top:20px;">
                        <div id="iaLoading" style="display:none; text-align:center; padding:24px 0; color:#666;">
                            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#f5d832"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                style="animation:spin 1s linear infinite; vertical-align:middle; margin-right:8px;">
                                <path d="M21 12a9 9 0 1 1-6.219-8.56"/>
                            </svg>
                            Analizando CVs con IA… esto puede tardar hasta 2 minutos.
                        </div>
                        <div id="iaResultados" style="display:none;">
                            <h3 style="margin:0 0 4px; font-size:15px; color:#1a1a2e;">
                                🏆 Top 10 mejores candidatos según la IA
                            </h3>
                            <p id="iaSubtitulo" style="margin:0 0 16px; font-size:12px; color:#888;"></p>
                            <div style="overflow-x:auto;">
                            <table class="tabla-ia">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Candidato</th>
                                        <th>Carrera</th>
                                        <th>Compatibilidad</th>
                                        <th>Nivel</th>
                                        <th>Resumen IA</th>
                                        <th>CV</th>
                                    </tr>
                                </thead>
                                <tbody id="iaTablaBody"></tbody>
                            </table>
                            </div>
                        </div>
                        <div id="iaError" style="display:none; color:#c0392b; padding:12px;
                            background:#fdf0f0; border-radius:8px; font-size:13px;"></div>
                    </div>

                    <?php if (empty($postulaciones)): ?>
                    <p style="color:#666; margin-top:12px;">Ningún egresado se ha postulado a esta oferta todavía.</p>

                    <?php else: ?>

                    <!-- Resumen por estado -->
                    <?php
                        $conteos = ['Enviado' => 0, 'En revision' => 0, 'Aceptado' => 0, 'Rechazado' => 0];
                        foreach ($postulaciones as $p) {
                            if (isset($conteos[$p['estado']])) $conteos[$p['estado']]++;
                        }
                    ?>
                    <div class="status-summary" style="margin-top:14px;">
                        <span class="summary-chip chip-total">
                            Total: <?= count($postulaciones) ?>
                        </span>
                        <?php if ($conteos['Enviado'] > 0): ?>
                        <span class="summary-chip chip-enviado">
                            Enviado: <?= $conteos['Enviado'] ?>
                        </span>
                        <?php endif; ?>
                        <?php if ($conteos['En revision'] > 0): ?>
                        <span class="summary-chip chip-revision">
                            En revisión: <?= $conteos['En revision'] ?>
                        </span>
                        <?php endif; ?>
                        <?php if ($conteos['Aceptado'] > 0): ?>
                        <span class="summary-chip chip-aceptado">
                            Aceptado: <?= $conteos['Aceptado'] ?>
                        </span>
                        <?php endif; ?>
                        <?php if ($conteos['Rechazado'] > 0): ?>
                        <span class="summary-chip chip-rechazado">
                            Rechazado: <?= $conteos['Rechazado'] ?>
                        </span>
                        <?php endif; ?>
                    </div>

                    <!-- Flash inline -->
                    <div id="flashEstado" class="flash-inline" style="display:none;"></div>

                    <div class="table-wrapper">
                        <table>
                            <thead>
                                <tr>
                                    <th>Candidato</th>
                                    <th>Carrera</th>
                                    <th>Contacto</th>
                                    <th>Fecha</th>
                                    <th>Estado</th>
                                    <th>CV</th>
                                </tr>
                            </thead>
                            <tbody id="tablaPostulaciones">
                                <?php foreach ($postulaciones as $p): ?>
                                <?php $pid = (int)$p['id_postulaciones']; ?>

                                <!-- Fila principal -->
                                <tr id="fila-<?= $pid ?>">
                                    <td>
                                        <div style="font-weight:600;">
                                            <?= esc($p['nombre_u'] . ' ' . $p['apellido_pa'] . ' ' . $p['apellido_ma']) ?>
                                        </div>
                                        <?php if (!empty($p['carta_presentacion'])): ?>
                                        <button class="btn-carta" style="margin-top:5px;"
                                            onclick="toggleCarta(<?= $pid ?>)">
                                            Ver carta
                                        </button>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= esc($p['carrera_nombre']) ?></td>
                                    <td>
                                        <div><?= esc($p['correo']) ?></div>
                                        <div style="font-size:12px; color:#888;"><?= esc($p['telefono_u']) ?></div>
                                    </td>
                                    <td style="white-space:nowrap;">
                                        <?= date('d/m/Y', strtotime($p['fecha_postulacion'])) ?>
                                    </td>
                                    <td>
                                        <?php $esTerminal = in_array($p['estado'], ['Aceptado', 'Rechazado']); ?>
                                        <select class="estado-select"
                                            id="select-<?= $pid ?>"
                                            data-id="<?= $pid ?>"
                                            data-estado-actual="<?= esc($p['estado']) ?>"
                                            onchange="onEstadoChange(this)"
                                            <?= $esTerminal ? 'disabled title="Decisión final: no se puede modificar"' : '' ?>>
                                            <option value="Enviado"     <?= $p['estado'] === 'Enviado'     ? 'selected' : '' ?>>Enviado</option>
                                            <option value="En revision" <?= $p['estado'] === 'En revision' ? 'selected' : '' ?>>En revisión</option>
                                            <option value="Aceptado"    <?= $p['estado'] === 'Aceptado'    ? 'selected' : '' ?>>Aceptado</option>
                                            <option value="Rechazado"   <?= $p['estado'] === 'Rechazado'   ? 'selected' : '' ?>>Rechazado</option>
                                        </select>
                                        <?php if (!empty($p['retroalimentacion'])): ?>
                                        <span class="retro-badge">Con retroalimentación</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($p['estado'] === 'Rechazado'): ?>
                                        <span style="font-size:12px; color:#aaa;">Acceso revocado</span>
                                        <?php elseif (!empty($p['cv'])): ?>
                                        <a href="<?= base_url('empresa/cv/' . $p['cv']) ?>" target="_blank"
                                            class="btn-cv">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                                                stroke-linejoin="round">
                                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                                                <polyline points="14 2 14 8 20 8" />
                                                <line x1="12" y1="18" x2="12" y2="12" />
                                                <polyline points="9 15 12 18 15 15" />
                                            </svg>
                                            Ver CV
                                        </a>
                                        <?php else: ?>
                                        <span style="font-size:12px; color:#aaa;">Sin CV</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>

                                <!-- Fila carta de presentación (oculta por defecto) -->
                                <?php if (!empty($p['carta_presentacion'])): ?>
                                <tr class="carta-row" id="carta-<?= $pid ?>" style="display:none;">
                                    <td colspan="6">
                                        <p style="font-size:11px; font-weight:700; color:#2a5bd4;
                                                   text-transform:uppercase; letter-spacing:0.5px; margin-bottom:8px;">
                                            Carta de presentación
                                        </p>
                                        <div class="carta-text"><?= esc($p['carta_presentacion']) ?></div>
                                    </td>
                                </tr>
                                <?php endif; ?>

                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- ── Modal retroalimentación ── -->
            <div class="modal-backdrop" id="modalRetro">
                <div class="modal-box">
                    <h3 id="modalTitulo">Confirmar cambio de estado</h3>
                    <p id="modalDesc">Puedes dejar un mensaje de retroalimentación para el candidato (opcional).</p>
                    <textarea class="modal-textarea" id="modalRetroTexto"
                        placeholder="Ej: Tu perfil es muy sólido, te contactaremos esta semana..."></textarea>
                    <div class="modal-actions">
                        <button class="btn-modal-cancel" onclick="cancelarModal()">Cancelar</button>
                        <button class="btn-modal-confirm" id="btnConfirmarEstado"
                            onclick="confirmarCambioEstado()">Confirmar</button>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script>
    const BASE_URL = '<?= base_url() ?>';

    /* ── Sidebar ── */
    const sidebar = document.getElementById('sidebar');
    if (localStorage.getItem('sidebar_collapsed') === 'true') {
        sidebar.classList.add('collapsed');
    }
    function toggleSidebar() {
        sidebar.classList.toggle('collapsed');
        localStorage.setItem('sidebar_collapsed', sidebar.classList.contains('collapsed'));
    }

    /* ── Carta de presentación ── */
    function toggleCarta(id) {
        const fila = document.getElementById('carta-' + id);
        const btn  = document.querySelector(`#fila-${id} .btn-carta`);
        if (!fila) return;
        const visible = fila.style.display !== 'none';
        fila.style.display = visible ? 'none' : 'table-row';
        if (btn) btn.textContent = visible ? 'Ver carta' : 'Ocultar carta';
    }

    /* ── Flash inline ── */
    function mostrarFlash(msg, tipo) {
        const el = document.getElementById('flashEstado');
        el.textContent  = msg;
        el.className    = 'flash-inline ' + (tipo === 'ok' ? 'ok' : 'err');
        el.style.display = 'block';
        setTimeout(() => { el.style.display = 'none'; }, 3500);
    }

    /* ── Cambio de estado ── */
    let _pendienteId     = null;
    let _pendienteEstado = null;
    let _selectRef       = null;

    function onEstadoChange(select) {
        const nuevoEstado = select.value;
        const idPost      = select.dataset.id;

        // Si es 'En revision', cambio inmediato sin modal
        if (nuevoEstado === 'En revision') {
            enviarCambioEstado(idPost, nuevoEstado, '', select);
            return;
        }

        // Para Aceptado / Rechazado abre modal con retroalimentación
        _pendienteId     = idPost;
        _pendienteEstado = nuevoEstado;
        _selectRef       = select;

        const modal   = document.getElementById('modalRetro');
        const titulo  = document.getElementById('modalTitulo');
        const desc    = document.getElementById('modalDesc');
        const btnConf = document.getElementById('btnConfirmarEstado');

        titulo.textContent = nuevoEstado === 'Aceptado'
            ? '¿Aceptar a este candidato?'
            : '¿Rechazar a este candidato?';

        desc.textContent = 'Puedes dejar un mensaje de retroalimentación para el candidato (opcional).';

        btnConf.textContent = nuevoEstado === 'Aceptado' ? 'Confirmar aceptación' : 'Confirmar rechazo';
        btnConf.className   = nuevoEstado === 'Aceptado'
            ? 'btn-modal-confirm'
            : 'btn-modal-confirm rechazar';

        document.getElementById('modalRetroTexto').value = '';
        modal.classList.add('open');
    }

    function cancelarModal() {
        // Revertir el select al estado anterior
        if (_selectRef) {
            _selectRef.value = _selectRef.dataset.estadoActual;
        }
        document.getElementById('modalRetro').classList.remove('open');
        _pendienteId = _pendienteEstado = _selectRef = null;
    }

    function confirmarCambioEstado() {
        const retro = document.getElementById('modalRetroTexto').value.trim();
        document.getElementById('modalRetro').classList.remove('open');
        enviarCambioEstado(_pendienteId, _pendienteEstado, retro, _selectRef);
        _pendienteId = _pendienteEstado = _selectRef = null;
    }

    function enviarCambioEstado(id, estado, retro, selectEl) {
        if (selectEl) selectEl.disabled = true;

        const body = new URLSearchParams({ estado });
        if (retro) body.append('retroalimentacion', retro);

        fetch(`${BASE_URL}empresa/postulacion/estado/${id}`, {
            method:  'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded', 'X-Requested-With': 'XMLHttpRequest' },
            body:    body.toString(),
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                if (selectEl) {
                    selectEl.dataset.estadoActual = estado;
                    // Bloquear permanentemente si el nuevo estado es terminal
                    const esTerminal = ['Aceptado', 'Rechazado'].includes(estado);
                    selectEl.disabled = esTerminal;
                    if (esTerminal) {
                        selectEl.title = 'Decisión final: no se puede modificar';
                    }
                }
                // Actualizar badge de retroalimentación si aplica
                if (retro) {
                    const celda = selectEl ? selectEl.closest('td') : null;
                    if (celda && !celda.querySelector('.retro-badge')) {
                        const badge = document.createElement('span');
                        badge.className   = 'retro-badge';
                        badge.textContent = 'Con retroalimentación';
                        celda.appendChild(badge);
                    }
                }
                mostrarFlash('Estado actualizado correctamente.', 'ok');
            } else {
                if (selectEl) {
                    selectEl.value    = selectEl.dataset.estadoActual;
                    selectEl.disabled = false;
                }
                mostrarFlash(data.error || 'No se pudo actualizar el estado.', 'err');
            }
        })
        .catch(() => {
            if (selectEl) {
                selectEl.value    = selectEl.dataset.estadoActual;
                selectEl.disabled = false;
            }
            mostrarFlash('Error de conexión. Intenta de nuevo.', 'err');
        });
    }

    /* ── Cerrar convocatoria ── */
    function confirmarCierre(idOferta) {
        if (!confirm('¿Cerrar esta convocatoria? Las ofertas cerradas dejan de aparecer en el feed del egresado.')) return;

        const btn = document.getElementById('btnCerrar');
        if (btn) btn.disabled = true;

        fetch(`${BASE_URL}empresa/oferta/cerrar/${idOferta}`, {
            method:  'POST',
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                mostrarFlash('Convocatoria cerrada. Ya no aparece en el feed.', 'ok');
                if (btn) {
                    btn.textContent = 'Convocatoria cerrada';
                    btn.disabled    = true;
                    btn.style.opacity = '0.5';
                }
            } else {
                if (btn) btn.disabled = false;
                mostrarFlash(data.error || 'No se pudo cerrar la convocatoria.', 'err');
            }
        })
        .catch(() => {
            if (btn) btn.disabled = false;
            mostrarFlash('Error de conexión. Intenta de nuevo.', 'err');
        });
    }

    /* ── Cerrar modal al clicar fuera ── */
    document.getElementById('modalRetro').addEventListener('click', function(e) {
        if (e.target === this) cancelarModal();
    });

    /* ══════════════════════════════════════════════════════
       Evaluación de candidatos con IA
    ══════════════════════════════════════════════════════ */
    function evaluarCandidatosIA(idOferta) {
        const btn     = document.getElementById('btnEvaluarIA');
        const panel   = document.getElementById('panelIA');
        const loading = document.getElementById('iaLoading');
        const resDiv  = document.getElementById('iaResultados');
        const errDiv  = document.getElementById('iaError');
        const subtitulo = document.getElementById('iaSubtitulo');

        // Mostrar panel y estado de carga
        btn.disabled   = true;
        btn.textContent = '⏳ Analizando…';
        panel.style.display   = 'block';
        loading.style.display = 'block';
        resDiv.style.display  = 'none';
        errDiv.style.display  = 'none';

        fetch(`${BASE_URL}empresa/oferta/evaluar-ia/${idOferta}`, {
            method: 'POST',
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
        })
        .then(r => r.json())
        .then(data => {
            loading.style.display = 'none';
            btn.disabled  = false;
            btn.innerHTML = `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"/><path d="M12 8v4l3 3"/></svg> Evaluar con IA`;

            if (!data.success) {
                errDiv.textContent    = data.error || 'Error desconocido.';
                errDiv.style.display  = 'block';
                return;
            }

            if (!data.resultados || data.resultados.length === 0) {
                errDiv.textContent   = 'No hay candidatos activos para evaluar.';
                errDiv.style.display = 'block';
                return;
            }

            subtitulo.textContent =
                `Se evaluaron ${data.evaluados} candidato(s). Se muestran los ${data.resultados.length} con mayor compatibilidad.`;

            const tbody = document.getElementById('iaTablaBody');
            tbody.innerHTML = '';

            data.resultados.forEach((c, i) => {
                const colorFill = c.nivel === 'verde' ? '#059669'
                                : c.nivel === 'amarillo' ? '#d97706' : '#dc2626';
                const badgeClass = `badge-${c.nivel}`;
                const cvLink = c.cv
                    ? `<a href="${BASE_URL}empresa/cv/${encodeURIComponent(c.cv)}" target="_blank"
                          style="font-size:12px; color:#2a5bd4; text-decoration:none; font-weight:600;">
                          Ver CV</a>`
                    : `<span style="font-size:12px; color:#aaa;">Sin CV</span>`;

                tbody.insertAdjacentHTML('beforeend', `
                    <tr>
                        <td style="font-weight:700; color:#6b7280; text-align:center;">${i + 1}</td>
                        <td style="font-weight:600; white-space:nowrap;">${escHTML(c.nombre)}</td>
                        <td style="color:#374151;">${escHTML(c.carrera)}</td>
                        <td>
                            <div class="pct-bar-wrap">
                                <div class="pct-bar">
                                    <div class="pct-bar-fill"
                                         style="width:${c.porcentaje}%; background:${colorFill};"></div>
                                </div>
                                <span class="pct-num" style="color:${colorFill};">${c.porcentaje}%</span>
                            </div>
                        </td>
                        <td><span class="badge-nivel ${badgeClass}">${c.nivel}</span></td>
                        <td style="color:#555; font-size:12px; max-width:260px;">${escHTML(c.resumen)}</td>
                        <td>${cvLink}</td>
                    </tr>`);
            });

            resDiv.style.display = 'block';
        })
        .catch(() => {
            loading.style.display = 'none';
            btn.disabled  = false;
            btn.innerHTML = `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"/><path d="M12 8v4l3 3"/></svg> Evaluar con IA`;
            errDiv.textContent   = 'Error de conexión. Intenta de nuevo.';
            errDiv.style.display = 'block';
        });
    }

    function escHTML(str) {
        if (!str) return '';
        return str.replace(/&/g,'&amp;').replace(/</g,'&lt;')
                  .replace(/>/g,'&gt;').replace(/"/g,'&quot;');
    }
    </script>

</body>

</html>