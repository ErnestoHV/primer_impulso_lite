<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Perfil</title>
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
        position: relative;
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

    /* Ícono circular en la parte superior */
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

    .modal-message {
        font-size: 15px;
        color: #555;
        line-height: 1.6;
        margin-bottom: 28px;
    }

    /* Línea de color debajo del título según tipo */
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

    .modal-btn.success:hover {
        box-shadow: 0 6px 20px rgba(19, 189, 146, 0.4);
    }

    .modal-btn.error {
        background: #c0392b;
        color: #fff;
        box-shadow: 0 4px 14px rgba(192, 57, 43, 0.25);
    }

    .modal-btn.error:hover {
        box-shadow: 0 6px 20px rgba(192, 57, 43, 0.35);
    }

    /* ── NAVBAR ── */
    .navbar {
        background: linear-gradient(135deg, #13BD92 0%, #2a5bd4 60%, #361e85 100%);
        padding: 14px 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        position: relative;
        z-index: 100;
    }

    .logo {
        width: 64px;
        height: 64px;
        flex-shrink: 0;
    }

    .logo svg {
        width: 100%;
        height: 100%;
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

    /* ── Separador de sección ── */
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
    .form-group select {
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
    .form-group select:focus {
        border-color: #f5d832;
        box-shadow: 0 0 0 3px rgba(245, 216, 50, 0.2);
    }

    /* Campo de solo lectura */
    .form-group input[readonly] {
        background: rgba(0, 0, 0, 0.04);
        color: #666;
        cursor: not-allowed;
        border-color: #e0e0e0;
    }

    .form-group input[readonly]:focus {
        border-color: #e0e0e0;
        box-shadow: none;
    }

    .label-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .readonly-badge {
        font-size: 10px;
        font-weight: 600;
        color: #aaa;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        background: rgba(0, 0, 0, 0.06);
        padding: 2px 6px;
        border-radius: 4px;
    }

    /* ── CV ── */
    .cv-section-label {
        font-size: 13px;
        font-weight: 600;
        color: #444;
        margin-bottom: 8px;
        display: block;
    }

    .cv-current {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 16px;
        background: rgba(19, 189, 146, 0.08);
        border: 1.5px solid #13BD92;
        border-radius: 8px;
        margin-bottom: 12px;
    }

    .cv-current-name {
        flex: 1;
        font-size: 14px;
        font-weight: 500;
        color: #0e8a6a;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .cv-download-btn {
        display: flex;
        align-items: center;
        gap: 6px;
        padding: 7px 14px;
        background: #13BD92;
        color: #fff;
        border: none;
        border-radius: 6px;
        font-family: 'Outfit', sans-serif;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        transition: background 0.2s;
        flex-shrink: 0;
    }

    .cv-download-btn:hover {
        background: #0fa57e;
    }

    .cv-drop {
        border: 2px dashed #bbb;
        border-radius: 8px;
        padding: 20px;
        text-align: center;
        cursor: pointer;
        background: #fff;
        transition: border-color 0.2s, background 0.2s;
        font-size: 14px;
        color: #777;
    }

    .cv-drop:hover,
    .cv-drop.dragover {
        border-color: #f5d832;
        background: rgba(245, 216, 50, 0.06);
        color: #555;
    }

    .cv-drop svg {
        margin-bottom: 6px;
    }

    .cv-selected {
        margin-top: 8px;
        font-size: 13px;
        font-weight: 600;
        color: #13BD92;
    }

    #cvInput {
        display: none;
    }

    .privacy-note {
        display: flex;
        align-items: flex-start;
        gap: 8px;
        background: rgba(42, 91, 212, 0.07);
        border-left: 3px solid #2a5bd4;
        border-radius: 0 6px 6px 0;
        padding: 10px 14px;
        margin-top: 10px;
        font-size: 12px;
        color: #2a5bd4;
        line-height: 1.5;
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

    /* ── AVATAR NAVBAR ── */
    .avatar {
        width: 52px;
        height: 52px;
        background: linear-gradient(135deg, #f5d832, #ffa500);
        border-radius: 50%;
        flex-shrink: 0;
        cursor: pointer;
        border: 3px solid rgba(255, 255, 255, 0.4);
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 18px;
        color: #1a1a1a;
        transition: border-color 0.2s, transform 0.2s;
        user-select: none;
        overflow: hidden;
    }

    .avatar:hover {
        border-color: #f5d832;
        transform: scale(1.05);
    }

    /* ── OVERLAY ── */
    .overlay {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.35);
        z-index: 200;
        backdrop-filter: blur(2px);
    }

    .overlay.active {
        display: block;
    }

    /* ── PANEL LATERAL ── */
    .profile-panel {
        position: fixed;
        top: 0;
        right: -360px;
        width: 320px;
        height: 100vh;
        background: #f0f0e8;
        z-index: 300;
        display: flex;
        flex-direction: column;
        box-shadow: -6px 0 24px rgba(0, 0, 0, 0.18);
        transition: right 0.32s cubic-bezier(0.4, 0, 0.2, 1);
        overflow: hidden;
    }

    .profile-panel.active {
        right: 0;
    }

    .panel-header {
        background: linear-gradient(135deg, #13BD92 0%, #2a5bd4 60%, #361e85 100%);
        padding: 32px 24px 28px;
        display: flex;
        align-items: center;
        gap: 16px;
        position: relative;
    }

    .panel-close {
        position: absolute;
        top: 14px;
        right: 14px;
        width: 32px;
        height: 32px;
        border: none;
        background: rgba(255, 255, 255, 0.15);
        border-radius: 50%;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 18px;
        transition: background 0.2s;
    }

    .panel-close:hover {
        background: rgba(255, 255, 255, 0.3);
    }

    .panel-avatar {
        width: 62px;
        height: 62px;
        border-radius: 50%;
        background: linear-gradient(135deg, #f5d832, #ffa500);
        border: 3px solid rgba(255, 255, 255, 0.5);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        font-weight: 700;
        color: #1a1a1a;
        flex-shrink: 0;
        overflow: hidden;
    }

    .panel-user-info {
        overflow: hidden;
    }

    .panel-user-name {
        font-size: 18px;
        font-weight: 700;
        color: #fff;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .panel-user-email {
        font-size: 13px;
        color: rgba(255, 255, 255, 0.75);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        margin-top: 2px;
    }

    .panel-user-badge {
        display: inline-block;
        margin-top: 6px;
        background: #f5d832;
        color: #1a1a1a;
        font-size: 11px;
        font-weight: 700;
        padding: 2px 8px;
        border-radius: 50px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .panel-body {
        flex: 1;
        overflow-y: auto;
        padding: 12px 0;
    }

    .panel-section {
        padding: 6px 0;
    }

    .panel-section + .panel-section {
        border-top: 1px solid rgba(0, 0, 0, 0.08);
        margin-top: 6px;
        padding-top: 10px;
    }

    .panel-item {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 13px 24px;
        text-decoration: none;
        color: #1a1a1a;
        font-size: 15px;
        font-weight: 500;
        transition: background 0.15s;
        cursor: pointer;
        border: none;
        background: none;
        width: 100%;
        text-align: left;
        font-family: 'Outfit', sans-serif;
    }

    .panel-item:hover {
        background: rgba(0, 0, 0, 0.05);
    }

    .panel-item.active-item {
        background: rgba(245, 216, 50, 0.2);
        border-left: 3px solid #f5d832;
        padding-left: 21px;
        color: #1a1a1a;
        font-weight: 600;
    }

    .panel-item-icon {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        background: rgba(0, 0, 0, 0.06);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .active-item .panel-item-icon {
        background: rgba(245, 216, 50, 0.35);
    }

    .item-logout .panel-item-icon {
        background: rgba(192, 57, 43, 0.1);
    }

    .item-logout {
        color: #c0392b;
    }

    .item-logout:hover {
        background: rgba(192, 57, 43, 0.06);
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
  $tipo         = $flashSuccess ? 'success' : 'error';
  $mensaje      = $flashSuccess ?? $flashError;
?>

    <!-- ══ OVERLAY ══ -->
    <div class="overlay" id="overlay" onclick="closePannel()"></div>

    <!-- ══ PANEL LATERAL ══ -->
    <aside class="profile-panel" id="profilePanel">
        <div class="panel-header">
            <button class="panel-close" onclick="closePannel()" aria-label="Cerrar">✕</button>
            <div class="panel-avatar"
                style="<?= !empty($egresado['foto_perfil']) ? 'padding:0; overflow:hidden;' : '' ?>">
                <?php if (!empty($egresado['foto_perfil'])): ?>
                <img src="<?= base_url('uploads/fotos/' . esc((string)($egresado['foto_perfil'] ?? ''))) ?>"
                    alt="Foto de perfil" style="width:100%; height:100%; object-fit:cover;">
                <?php else: ?>
                <?php $nombre = session()->get('nombre_u') ?? ''; echo $nombre ? strtoupper(mb_substr($nombre, 0, 1)) : '?'; ?>
                <?php endif; ?>
            </div>
            <div class="panel-user-info">
                <div class="panel-user-name">
                    <?= esc(session()->get('nombre_u') . ' ' . session()->get('apellido_pa')) ?>
                </div>
                <div class="panel-user-email">
                    <?= esc((string)(session()->get('correo') ?? '')) ?>
                </div>
                <span class="panel-user-badge">
                    <?= esc((string)(session()->get('tipo_usuario') ?? 'Egresado')) ?>
                </span>
            </div>
        </div>
        <div class="panel-body">
            <div class="panel-section">
                <a href="<?= base_url('egresado/aterrizaje') ?>" class="panel-item">
                    <div class="panel-item-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                            <polyline points="9 22 9 12 15 12 15 22" />
                        </svg>
                    </div>
                    Inicio
                </a>
                <a href="<?= base_url('egresado/perfil') ?>" class="panel-item active-item">
                    <div class="panel-item-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                            <circle cx="12" cy="7" r="4" />
                        </svg>
                    </div>
                    Mi perfil
                </a>
                <a href="<?= base_url('egresado/postulaciones') ?>" class="panel-item">
                    <div class="panel-item-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                            <polyline points="14 2 14 8 20 8" />
                            <line x1="16" y1="13" x2="8" y2="13" />
                            <line x1="16" y1="17" x2="8" y2="17" />
                            <polyline points="10 9 9 9 8 9" />
                        </svg>
                    </div>
                    Mis postulaciones
                </a>
                <a href="<?= base_url('egresado/configuracion') ?>" class="panel-item">
                    <div class="panel-item-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="3" />
                            <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06A1.65 1.65 0 0 0 4.68 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06A1.65 1.65 0 0 0 9 4.68a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06A1.65 1.65 0 0 0 19.4 9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z" />
                        </svg>
                    </div>
                    Configuración
                </a>
            </div>
            <div class="panel-section">
                <a href="<?= base_url('LoginController/logOut') ?>" class="panel-item item-logout">
                    <div class="panel-item-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#c0392b"
                            stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                            <polyline points="16 17 21 12 16 7" />
                            <line x1="21" y1="12" x2="9" y2="12" />
                        </svg>
                    </div>
                    Cerrar sesión
                </a>
            </div>
        </div>
    </aside>

    <!-- ══════════════════════════════════════
     MODAL DE NOTIFICACIÓN
══════════════════════════════════════ -->
    <?php if ($hayModal): ?>
    <div class="modal-backdrop <?= $hayModal ? 'active' : '' ?>" id="modalBackdrop">
        <div class="modal" role="dialog" aria-modal="true">

            <!-- Ícono -->
            <div class="modal-icon <?= $tipo ?>">
                <?php if ($tipo === 'success'): ?>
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

            <!-- Título -->
            <div class="modal-title">
                <?= $tipo === 'success' ? '¡Listo!' : 'Aviso' ?>
            </div>
            <div class="modal-title-line <?= $tipo ?>"></div>

            <!-- Mensaje -->
            <div class="modal-message">
                <?= esc($mensaje) ?>
            </div>

            <!-- Botón de cierre -->
            <button class="modal-btn <?= $tipo ?>" onclick="cerrarModal()">
                Aceptar
            </button>

        </div>
    </div>
    <?php endif; ?>

    <!-- ── NAVBAR ── -->
    <nav class="navbar">
        <a href="<?= base_url('egresado/aterrizaje') ?>" class="nav-back">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                stroke-linecap="round" stroke-linejoin="round">
                <polyline points="15 18 9 12 15 6" />
            </svg>
            Volver
        </a>
        <div class="nav-title-pill"><span>Perfil</span></div>
        <div class="avatar" id="avatarBtn" onclick="openPanel()" title="Ver perfil">
            <?php if (!empty($egresado['foto_perfil'])): ?>
            <img src="<?= base_url('uploads/fotos/' . esc((string)($egresado['foto_perfil'] ?? ''))) ?>"
                alt="Foto de perfil" style="width:100%; height:100%; object-fit:cover; border-radius:50%;">
            <?php else: ?>
            <?php $nombre = session()->get('nombre_u') ?? ''; echo $nombre ? strtoupper(mb_substr($nombre, 0, 1)) : '?'; ?>
            <?php endif; ?>
        </div>
    </nav>

    <!-- ── CONTENIDO ── -->
    <div class="page-content">
        <div class="profile-card">

            <!-- ── FOTO ── -->
            <div class="photo-col">
                <div class="avatar-circle">
                    <?php if (!empty($egresado['foto_perfil'])): ?>
                    <img id="avatarImg" src="<?= base_url('uploads/fotos/' . esc($egresado['foto_perfil'])) ?>"
                        alt="Foto de perfil">
                    <?php else: ?>
                    <img id="avatarImg" alt="Foto de perfil" style="display:none">
                    <span id="avatarInitial">
                        <?= strtoupper(mb_substr(session()->get('nombre_u') ?? '?', 0, 1)) ?>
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
                <form method="POST" action="<?= base_url('egresado/perfil/actualizar') ?>" enctype="multipart/form-data"
                    id="profileForm">
                    <?= csrf_field() ?>

                    <input type="file" name="foto_perfil" id="fotoHidden" style="display:none">
                    <input type="file" name="cv" id="cvHidden" style="display:none">

                    <!-- ── Datos personales ── -->
                    <div class="section-divider"><span>Datos personales</span></div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Nombre(s)</label>
                            <input type="text" name="nombre_u" value="<?= esc($usuario['nombre_u'] ?? '') ?>" required>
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
                            <label>Teléfono</label>
                            <input type="tel" name="telefono_u" value="<?= esc($usuario['telefono_u'] ?? '') ?>"
                                placeholder="+52-000-000-0000">
                        </div>
                        <div class="form-group">
                            <label>Correo electrónico</label>
                            <input type="email" name="correo" value="<?= esc($usuario['correo'] ?? '') ?>" required>
                        </div>
                    </div>

                    <!-- ── Datos académicos ── -->
                    <div class="section-divider"><span>Datos académicos</span></div>

                    <div class="form-row">
                        <div class="form-group">
                            <div class="label-row">
                                <label>Universidad</label>
                                <span class="readonly-badge">Solo lectura</span>
                            </div>
                            <input type="text" value="<?= esc($egresado['universidad'] ?? '—') ?>" readonly>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Año de egreso</label>
                            <input type="number" name="anio_egreso" min="1970" max="<?= date('Y') ?>"
                                value="<?= esc($egresado['anio_egreso'] ?? '') ?>">
                        </div>
                        <div class="form-group">
                            <label>Carrera</label>
                            <select name="carrera_id_carrera">
                                <option value="">-- Selecciona --</option>
                                <?php foreach ($carreras as $carrera): ?>
                                <option value="<?= $carrera['id_carrera'] ?>" <?= ($egresado['carrera_id_carrera'] ?? '') == $carrera['id_carrera']
                        ? 'selected' : '' ?>>
                                    <?= esc($carrera['nombre']) ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <!-- ── CV ── -->
                    <div class="section-divider"><span>Currículum vitae</span></div>

                    <div>
                        <span class="cv-section-label">
                            CV <span style="font-weight:400; color:#888;">(PDF, DOC, DOCX)</span>
                        </span>

                        <?php if (!empty($egresado['cv'])): ?>
                        <div class="cv-current">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#13BD92"
                                stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                                <polyline points="14 2 14 8 20 8" />
                            </svg>
                            <span class="cv-current-name"><?= esc($egresado['cv']) ?></span>
                            <a href="<?= base_url('egresado/descargar-cv') ?>" class="cv-download-btn">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                                    <polyline points="7 10 12 15 17 10" />
                                    <line x1="12" y1="15" x2="12" y2="3" />
                                </svg>
                                Descargar
                            </a>
                        </div>
                        <?php endif; ?>

                        <div class="cv-drop" id="cvDrop" onclick="document.getElementById('cvInput').click()"
                            ondragover="event.preventDefault(); this.classList.add('dragover')"
                            ondragleave="this.classList.remove('dragover')" ondrop="handleCvDrop(event)">
                            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                                <polyline points="17 8 12 3 7 8" />
                                <line x1="12" y1="3" x2="12" y2="15" />
                            </svg>
                            <div>
                                <?= !empty($egresado['cv'])
                    ? 'Subir nuevo CV (reemplazará el actual)'
                    : 'Haz clic o arrastra tu CV aquí' ?>
                            </div>
                            <div class="cv-selected" id="cvSelected"></div>
                        </div>
                        <input type="file" id="cvInput" accept=".pdf,.doc,.docx">

                        <div class="privacy-note">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"
                                style="flex-shrink:0; margin-top:1px;">
                                <circle cx="12" cy="12" r="10" />
                                <line x1="12" y1="8" x2="12" y2="12" />
                                <line x1="12" y1="16" x2="12.01" y2="16" />
                            </svg>
                            Tu CV se guarda fuera de la carpeta pública del servidor.
                            Solo tú puedes descargarlo; no es accesible directamente por URL.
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

    <script>
    // ══════════════════════════════════════
    //  MODAL
    // ══════════════════════════════════════
    function cerrarModal() {
        const backdrop = document.getElementById('modalBackdrop');
        if (!backdrop) return;
        backdrop.style.animation = 'backdropIn 0.2s ease reverse forwards';
        setTimeout(function() {
            backdrop.remove();
        }, 200);
    }

    // Cerrar con Escape
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') { cerrarModal(); closePannel(); }
    });

    // Cerrar al hacer clic en el fondo oscuro
    const backdrop = document.getElementById('modalBackdrop');
    if (backdrop) {
        backdrop.addEventListener('click', function(e) {
            if (e.target === backdrop) cerrarModal();
        });
    }

    // ══════════════════════════════════════
    //  FOTO
    // ══════════════════════════════════════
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

    // ══════════════════════════════════════
    //  CV
    // ══════════════════════════════════════
    document.getElementById('cvInput').addEventListener('change', function() {
        mostrarCV(this.files[0]);
        transferFile(this, document.getElementById('cvHidden'));
    });

    function handleCvDrop(e) {
        e.preventDefault();
        document.getElementById('cvDrop').classList.remove('dragover');
        const file = e.dataTransfer.files[0];
        if (!file) return;
        mostrarCV(file);
        const dt = new DataTransfer();
        dt.items.add(file);
        document.getElementById('cvHidden').files = dt.files;
    }

    function mostrarCV(file) {
        if (!file) return;
        document.getElementById('cvSelected').textContent = '✔ ' + file.name;
    }

    function transferFile(origen, destino) {
        if (!origen.files[0]) return;
        const dt = new DataTransfer();
        dt.items.add(origen.files[0]);
        destino.files = dt.files;
    }
    </script>

    <script>
    function openPanel() {
        document.getElementById('profilePanel').classList.add('active');
        document.getElementById('overlay').classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function closePannel() {
        document.getElementById('profilePanel').classList.remove('active');
        document.getElementById('overlay').classList.remove('active');
        document.body.style.overflow = '';
    }
    </script>

</body>

</html>