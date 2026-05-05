<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfil de Empresa</title>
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

    /* ══════════════════════════════════════
     SIDEBAR (igual que aterrizaje)
  ══════════════════════════════════════ */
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
        transition: opacity 0.2s;
    }

    .sidebar.collapsed .sidebar-title {
        opacity: 0;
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

    /* Pie con foto — clickable para ir al perfil */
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

    .sidebar.collapsed .company-name {
        opacity: 0;
    }

    .sidebar.collapsed .company-info {
        justify-content: center;
    }

    .sidebar.collapsed .company-text {
        width: 0;
        overflow: hidden;
    }

    .sidebar.collapsed .company-type {
        opacity: 0;
        width: 0;
    }

    /* ══════════════════════════════════════
     ÁREA PRINCIPAL
  ══════════════════════════════════════ */
    .main-area {
        flex: 1;
        display: flex;
        flex-direction: column;
        min-width: 0;
    }

    /* ── NAVBAR ── */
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

    .nav-back {
        background: rgba(255, 255, 255, 0.15);
        border: none;
        border-radius: 50px;
        padding: 8px 16px;
        color: white;
        font-family: 'Outfit', sans-serif;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 6px;
        text-decoration: none;
        transition: background 0.2s;
        flex-shrink: 0;
    }

    .nav-back:hover {
        background: rgba(255, 255, 255, 0.28);
    }

    .nav-title-pill {
        flex: 1;
        display: flex;
        justify-content: center;
    }

    .nav-title-pill span {
        background: #f5d832;
        color: #1a1a1a;
        font-size: 18px;
        font-weight: 700;
        padding: 10px 60px;
        border-radius: 50px;
        letter-spacing: 0.5px;
    }

    .nav-spacer {
        width: 110px;
        flex-shrink: 0;
    }

    /* ── CONTENIDO ── */
    .page-content {
        max-width: 960px;
        margin: 36px auto;
        padding: 0 16px 60px;
        width: 100%;
    }

    /* ── CARD PRINCIPAL ── */
    .profile-card {
        background: #f0f0e8;
        border-radius: 16px;
        padding: 36px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.09);
        display: flex;
        gap: 40px;
        flex-wrap: wrap;
    }

    /* ── COLUMNA IZQUIERDA: foto ── */
    .photo-col {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 16px;
        flex-shrink: 0;
    }

    .avatar-circle {
        width: 200px;
        height: 200px;
        border-radius: 50%;
        background: linear-gradient(135deg, #13BD92, #2a5bd4);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 72px;
        font-weight: 700;
        color: rgba(255, 255, 255, 0.85);
        overflow: hidden;
        border: 4px solid #f5d832;
    }

    .avatar-circle img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .btn-change-photo {
        background: #f0f0e8;
        border: 2px solid #1a1a1a;
        border-radius: 8px;
        padding: 9px 22px;
        font-family: 'Outfit', sans-serif;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.2s, border-color 0.2s;
    }

    .btn-change-photo:hover {
        background: #f5d832;
        border-color: #f5d832;
    }

    #fotoInput {
        display: none;
    }

    /* ── COLUMNA DERECHA: formulario ── */
    .form-col {
        flex: 1;
        min-width: 280px;
    }

    .section-divider {
        display: flex;
        align-items: center;
        gap: 12px;
        margin: 8px 0 20px;
    }

    .section-divider span {
        font-size: 11px;
        font-weight: 700;
        color: #888;
        text-transform: uppercase;
        letter-spacing: 1px;
        white-space: nowrap;
    }

    .section-divider::before,
    .section-divider::after {
        content: '';
        flex: 1;
        height: 1px;
        background: rgba(0, 0, 0, 0.1);
    }

    .form-row {
        display: flex;
        gap: 20px;
        margin-bottom: 22px;
        flex-wrap: wrap;
    }

    .form-group {
        display: flex;
        flex-direction: column;
        gap: 6px;
        flex: 1;
        min-width: 180px;
    }

    .form-group label {
        font-size: 13px;
        font-weight: 600;
        color: #444;
        letter-spacing: 0.3px;
    }

    .form-group input,
    .form-group textarea {
        padding: 11px 14px;
        border: 2px solid #ddd;
        border-radius: 8px;
        font-family: 'Outfit', sans-serif;
        font-size: 15px;
        color: #1a1a1a;
        background: #fff;
        outline: none;
        transition: border-color 0.2s;
    }

    .form-group input:focus,
    .form-group textarea:focus {
        border-color: #f5d832;
        box-shadow: 0 0 0 3px rgba(245, 216, 50, 0.2);
    }

    .form-group textarea {
        min-height: 90px;
        resize: vertical;
    }

    /* ── BOTONES ── */
    .action-row {
        display: flex;
        gap: 14px;
        margin-top: 28px;
        flex-wrap: wrap;
    }

    .btn {
        flex: 1;
        min-width: 120px;
        padding: 13px 20px;
        border-radius: 8px;
        border: none;
        font-family: 'Outfit', sans-serif;
        font-size: 15px;
        font-weight: 600;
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

    .btn:active {
        transform: translateY(0);
    }

    .btn-primary {
        background: linear-gradient(135deg, #13BD92, #2a5bd4);
        color: #fff;
        box-shadow: 0 3px 10px rgba(19, 189, 146, 0.25);
    }

    .btn-primary:hover {
        box-shadow: 0 6px 16px rgba(19, 189, 146, 0.35);
    }

    .btn-danger {
        background: #fff;
        color: #c0392b;
        border: 2px solid #c0392b;
    }

    .btn-danger:hover {
        background: #c0392b;
        color: #fff;
    }

    /* ══════════════════════════════════════
     MODAL
  ══════════════════════════════════════ */
    .modal-backdrop {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.45);
        backdrop-filter: blur(3px);
        z-index: 9000;
        align-items: center;
        justify-content: center;
    }

    .modal-backdrop.active {
        display: flex;
        animation: backdropIn 0.25s ease;
    }

    @keyframes backdropIn {
        from {
            opacity: 0;
        }

        to {
            opacity: 1;
        }
    }

    .modal {
        background: #f0f0e8;
        border-radius: 16px;
        padding: 40px 36px 32px;
        width: 100%;
        max-width: 400px;
        margin: 16px;
        text-align: center;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.25);
        animation: modalIn 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    @keyframes modalIn {
        from {
            opacity: 0;
            transform: scale(0.85) translateY(20px);
        }

        to {
            opacity: 1;
            transform: scale(1) translateY(0);
        }
    }

    .modal-icon {
        width: 72px;
        height: 72px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
    }

    .modal-icon.success {
        background: rgba(19, 189, 146, 0.12);
    }

    .modal-icon.error {
        background: rgba(192, 57, 43, 0.10);
    }

    .modal-title {
        font-size: 20px;
        font-weight: 700;
        color: #1a1a1a;
        margin-bottom: 10px;
    }

    .modal-title-line {
        width: 48px;
        height: 3px;
        border-radius: 2px;
        margin: 0 auto 16px;
    }

    .modal-title-line.success {
        background: #13BD92;
    }

    .modal-title-line.error {
        background: #c0392b;
    }

    .modal-message {
        font-size: 15px;
        color: #555;
        line-height: 1.6;
        margin-bottom: 28px;
    }

    .modal-btn {
        width: 100%;
        padding: 13px;
        border: none;
        border-radius: 8px;
        font-family: 'Outfit', sans-serif;
        font-size: 15px;
        font-weight: 700;
        cursor: pointer;
        transition: transform 0.15s, box-shadow 0.15s;
    }

    .modal-btn:hover {
        transform: translateY(-2px);
    }

    .modal-btn:active {
        transform: translateY(0);
    }

    .modal-btn.success {
        background: linear-gradient(135deg, #13BD92, #2a5bd4);
        color: #fff;
        box-shadow: 0 4px 14px rgba(19, 189, 146, 0.3);
    }

    .modal-btn.error {
        background: #c0392b;
        color: #fff;
    }

    /* ── RESPONSIVE ── */
    @media (max-width: 640px) {
        .profile-card {
            flex-direction: column;
            align-items: center;
            padding: 24px;
        }

        .photo-col {
            width: 100%;
        }

        .nav-spacer {
            display: none;
        }

        .nav-title-pill span {
            padding: 10px 32px;
            font-size: 16px;
        }
    }
    </style>
</head>

<body>

    <?php
  $flashSuccess = session()->getFlashdata('success');
  $flashError   = session()->getFlashdata('error');
  $hayModal     = $flashSuccess || $flashError;
  $tipoModal    = $flashSuccess ? 'success' : 'error';
  $mensajeModal = $flashSuccess ?? $flashError;
?>

    <!-- ══════════════════════════════════════
     MODAL
══════════════════════════════════════ -->
    <?php if ($hayModal): ?>
    <div class="modal-backdrop active" id="modalBackdrop">
        <div class="modal" role="dialog" aria-modal="true">
            <div class="modal-icon <?= $tipoModal ?>">
                <?php if ($tipoModal === 'success'): ?>
                <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="#13BD92" stroke-width="2.5"
                    stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="20 6 9 17 4 12" />
                </svg>
                <?php else: ?>
                <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="#c0392b" stroke-width="2.5"
                    stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10" />
                    <line x1="12" y1="8" x2="12" y2="12" />
                    <line x1="12" y1="16" x2="12.01" y2="16" />
                </svg>
                <?php endif; ?>
            </div>
            <div class="modal-title"><?= $tipoModal === 'success' ? '¡Listo!' : 'Aviso' ?></div>
            <div class="modal-title-line <?= $tipoModal ?>"></div>
            <div class="modal-message"><?= esc($mensajeModal) ?></div>
            <button class="modal-btn <?= $tipoModal ?>" onclick="cerrarModal()">Aceptar</button>
        </div>
    </div>
    <?php endif; ?>

    <!-- ══════════════════════════════════════
     SIDEBAR
══════════════════════════════════════ -->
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

            <a href="#" class="nav-item" data-tooltip="Mis ofertas">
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

            <a href="<?= base_url('empresa/perfil') ?>" class="nav-item active" data-tooltip="Perfil">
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

        <!-- Pie: enlace al perfil -->
        <div class="sidebar-footer">
            <a href="<?= base_url('empresa/perfil') ?>" class="company-info">
                <div class="company-avatar">
                    <?php if (!empty($empresa['foto_perfil'])): ?>
                    <img src="<?= base_url('uploads/fotos/' . esc($empresa['foto_perfil'])) ?>" alt="Logo empresa">
                    <?php else: ?>
                    <?= strtoupper(mb_substr($empresa['nombre_e'] ?? session()->get('nombre_u') ?? 'E', 0, 1)) ?>
                    <?php endif; ?>
                </div>

                <div class="company-text">
                    <span class="company-name">
                        <?= esc($empresa['nombre_e'] ?? session()->get('nombre_u') ?? 'Empresa') ?>
                    </span>
                    <span class="company-type">Empresa</span>
                </div>
            </a>
        </div>
    </aside>

    <!-- ══════════════════════════════════════
     ÁREA PRINCIPAL
══════════════════════════════════════ -->
    <div class="main-area">

        <!-- NAVBAR -->
        <nav class="navbar">
            <a href="<?= base_url('empresa/aterrizaje') ?>" class="nav-back">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                    stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="15 18 9 12 15 6" />
                </svg>
                Volver
            </a>
            <div class="nav-title-pill"><span>Perfil de Empresa</span></div>
            <div class="nav-spacer"></div>
        </nav>

        <!-- CONTENIDO -->
        <div class="page-content">
            <div class="profile-card">

                <!-- ── FOTO ── -->
                <div class="photo-col">
                    <div class="avatar-circle">
                        <?php if (!empty($empresa['foto_perfil'])): ?>
                        <img id="avatarImg" src="<?= base_url('uploads/fotos/' . esc($empresa['foto_perfil'])) ?>"
                            alt="Logo empresa">
                        <?php else: ?>
                        <img id="avatarImg" alt="Logo empresa" style="display:none">
                        <span id="avatarInitial">
                            <?= strtoupper(mb_substr($empresa['nombre_e'] ?? '?', 0, 1)) ?>
                        </span>
                        <?php endif; ?>
                    </div>

                    <button class="btn-change-photo" onclick="document.getElementById('fotoInput').click()">
                        Cambiar foto
                    </button>
                    <input type="file" id="fotoInput" accept="image/jpeg, image/png, image/webp">
                </div>

                <!-- ── FORMULARIO ── -->
                <div class="form-col">
                    <form method="POST" action="<?= base_url('empresa/perfil/actualizar') ?>"
                        enctype="multipart/form-data" id="profileForm">
                        <?= csrf_field() ?>

                        <!-- Input hidden para la foto -->
                        <input type="file" name="foto_perfil" id="fotoHidden" style="display:none">

                        <!-- ════════════════════════════
               Datos del responsable
          ════════════════════════════ -->
                        <div class="section-divider"><span>Datos del responsable</span></div>

                        <div class="form-row">
                            <div class="form-group">
                                <label>Nombre(s)</label>
                                <input type="text" name="nombre_u" value="<?= esc($usuario['nombre_u'] ?? '') ?>"
                                    required>
                            </div>
                            <div class="form-group">
                                <label>Apellidos</label>
                                <input type="text" name="apellidos"
                                    value="<?= esc(trim(($usuario['apellido_pa'] ?? '') . ' ' . ($usuario['apellido_ma'] ?? ''))) ?>"
                                    placeholder="Paterno Materno" required>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label>Teléfono personal</label>
                                <input type="tel" name="telefono_u" value="<?= esc($usuario['telefono_u'] ?? '') ?>"
                                    placeholder="+52-000-000-0000">
                            </div>
                            <div class="form-group">
                                <label>Correo electrónico</label>
                                <input type="email" name="correo" value="<?= esc($usuario['correo'] ?? '') ?>" required>
                            </div>
                        </div>

                        <!-- ════════════════════════════
               Datos de la empresa
          ════════════════════════════ -->
                        <div class="section-divider"><span>Datos de la empresa</span></div>

                        <div class="form-row">
                            <div class="form-group">
                                <label>Nombre de la empresa</label>
                                <input type="text" name="nombre_e" value="<?= esc($empresa['nombre_e'] ?? '') ?>"
                                    required>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label>Descripción</label>
                                <textarea name="descripcion"><?= esc($empresa['descripcion'] ?? '') ?></textarea>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label>Sitio web</label>
                                <input type="url" name="sitio_web" value="<?= esc($empresa['sitio_web'] ?? '') ?>"
                                    placeholder="https://ejemplo.com">
                            </div>
                            <div class="form-group">
                                <label>Teléfono empresa</label>
                                <input type="tel" name="telefono_empresa" value="<?= esc($empresa['telefono'] ?? '') ?>"
                                    placeholder="+52-000-000-0000">
                            </div>
                        </div>

                        <!-- Botones -->
                        <div class="action-row">
                            <button type="submit" name="accion" value="actualizar" class="btn btn-primary">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="20 6 9 17 4 12" />
                                </svg>
                                Actualizar
                            </button>

                            <button type="submit" name="accion" value="borrar" class="btn btn-danger"
                                onclick="return confirm('¿Seguro que deseas borrar tu cuenta? Esta acción no se puede deshacer.')">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="3 6 5 6 21 6" />
                                    <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6" />
                                    <path d="M10 11v6" />
                                    <path d="M14 11v6" />
                                    <path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2" />
                                </svg>
                                Borrar cuenta
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
    /* ── SIDEBAR ── */
    const sidebar = document.getElementById('sidebar');
    if (localStorage.getItem('sidebar_collapsed') === 'true') {
        sidebar.classList.add('collapsed');
    }

    function toggleSidebar() {
        sidebar.classList.toggle('collapsed');
        localStorage.setItem('sidebar_collapsed', sidebar.classList.contains('collapsed'));
    }

    /* ── MODAL ── */
    function cerrarModal() {
        const bd = document.getElementById('modalBackdrop');
        if (!bd) return;
        bd.style.animation = 'backdropIn 0.2s ease reverse forwards';
        setTimeout(function() {
            bd.remove();
        }, 200);
    }
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') cerrarModal();
    });
    const bd = document.getElementById('modalBackdrop');
    if (bd) bd.addEventListener('click', function(e) {
        if (e.target === bd) cerrarModal();
    });

    /* ── FOTO: vista previa ── */
    document.getElementById('fotoInput').addEventListener('change', function() {
        const file = this.files[0];
        if (!file) return;
        transferFile(this, document.getElementById('fotoHidden'));
        const reader = new FileReader();
        reader.onload = function(e) {
            const img = document.getElementById('avatarImg');
            const initial = document.getElementById('avatarInitial');
            img.src = e.target.result;
            img.style.display = 'block';
            if (initial) initial.style.display = 'none';
        };
        reader.readAsDataURL(file);
    });

    function transferFile(origen, destino) {
        if (!origen.files[0]) return;
        const dt = new DataTransfer();
        dt.items.add(origen.files[0]);
        destino.files = dt.files;
    }
    </script>

</body>

</html>