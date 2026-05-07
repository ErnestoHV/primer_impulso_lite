<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis postulaciones</title>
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
        border-radius: 100px;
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
        padding: 10px 40px;
        border-radius: 50px;
        letter-spacing: 0.5px;
        white-space: nowrap;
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

    .avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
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

    /* ── PAGE ── */
    .page {
        max-width: 800px;
        margin: 36px auto;
        padding: 0 16px 60px;
    }

    /* ── FLASH ── */
    .flash-success {
        background: rgba(19, 189, 146, 0.12);
        color: #0e8a6a;
        padding: 12px 16px;
        border-radius: 8px;
        margin-bottom: 24px;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    /* ── HEADER ── */
    .page-header {
        margin-bottom: 28px;
    }

    .page-header h1 {
        font-size: 26px;
        font-weight: 700;
        color: #1a1a1a;
        margin-bottom: 4px;
    }

    .page-header p {
        color: #666;
        font-size: 15px;
    }

    /* ── EMPTY ── */
    .empty {
        background: #f0f0e8;
        border-radius: 16px;
        padding: 60px 20px;
        text-align: center;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
    }

    .empty-icon {
        width: 72px;
        height: 72px;
        border-radius: 50%;
        background: rgba(42, 91, 212, 0.08);
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 16px;
    }

    .empty h2 {
        font-size: 18px;
        font-weight: 700;
        color: #1a1a1a;
        margin-bottom: 8px;
    }

    .empty p {
        color: #888;
        font-size: 14px;
        margin-bottom: 24px;
    }

    .btn-buscar {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 12px 24px;
        background: #f5d832;
        color: #1a1a1a;
        border-radius: 8px;
        font-family: 'Outfit', sans-serif;
        font-size: 15px;
        font-weight: 700;
        text-decoration: none;
        transition: background 0.2s, transform 0.15s;
    }

    .btn-buscar:hover {
        background: #e8cc1a;
        transform: translateY(-1px);
    }

    /* ── CARDS ── */
    .card {
        background: #f0f0e8;
        border-radius: 14px;
        padding: 22px 24px;
        margin-bottom: 16px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.07);
        display: flex;
        gap: 18px;
        align-items: flex-start;
        transition: box-shadow 0.2s;
    }

    .card:hover {
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.11);
    }

    /* Línea de color lateral según estado */
    .card {
        border-left: 4px solid #ddd;
    }

    .card.estado-Enviado {
        border-left-color: #3b82f6;
    }

    .card.estado-En.revision {
        border-left-color: #f59e0b;
    }

    .card.estado-Aceptado {
        border-left-color: #22c55e;
    }

    .card.estado-Rechazado {
        border-left-color: #ef4444;
    }

    .card-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        background: linear-gradient(135deg, #13BD92, #2a5bd4);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .card-body {
        flex: 1;
        min-width: 0;
    }

    .card-body h3 {
        font-size: 17px;
        font-weight: 700;
        color: #1a1a1a;
        margin-bottom: 4px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .card-empresa {
        font-size: 14px;
        font-weight: 600;
        color: #2a5bd4;
        margin-bottom: 8px;
    }

    .card-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        font-size: 13px;
        color: #666;
    }

    .meta-item {
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .card-right {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 10px;
        flex-shrink: 0;
    }

    .card-fecha {
        font-size: 12px;
        color: #aaa;
    }

    .badge {
        display: inline-block;
        padding: 5px 12px;
        border-radius: 50px;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .badge-Enviado {
        background: #dbeafe;
        color: #1e40af;
    }

    .badge-En\ revision {
        background: #fef9c3;
        color: #854d0e;
    }

    .badge-Aceptado {
        background: #dcfce7;
        color: #166534;
    }

    .badge-Rechazado {
        background: #fee2e2;
        color: #991b1b;
    }

    .badge-Cancelado {
        background: #f3f4f6;
        color: #6b7280;
    }

    /* ── ESTADO CANCELADO — card atenuada ── */
    .card.estado-Cancelado {
        border-left-color: #9ca3af;
        opacity: 0.72;
    }

    /* ── BOTÓN RETIRAR ── */
    .btn-cancelar {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 6px 13px;
        background: transparent;
        border: 1.5px solid #ef4444;
        color: #ef4444;
        border-radius: 8px;
        font-family: 'Outfit', sans-serif;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: background 0.18s, color 0.18s;
        white-space: nowrap;
        line-height: 1;
    }

    .btn-cancelar:hover {
        background: #ef4444;
        color: #fff;
    }

    /* ── FLASH ERROR ── */
    .flash-error {
        background: rgba(239, 68, 68, 0.10);
        color: #b91c1c;
        padding: 12px 16px;
        border-radius: 8px;
        margin-bottom: 24px;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    </style>
</head>

<body>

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
                <a href="<?= base_url('egresado/perfil') ?>" class="panel-item">
                    <div class="panel-item-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                            <circle cx="12" cy="7" r="4" />
                        </svg>
                    </div>
                    Mi perfil
                </a>
                <a href="<?= base_url('egresado/postulaciones') ?>" class="panel-item active-item">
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

    <!-- ══ NAVBAR ══ -->
    <nav class="navbar">
        <a href="<?= base_url('egresado/aterrizaje') ?>" class="nav-back">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                stroke-linecap="round" stroke-linejoin="round">
                <polyline points="15 18 9 12 15 6" />
            </svg>
            Volver
        </a>
        <div class="nav-title-pill"><span>Mis postulaciones</span></div>
        <div class="avatar" id="avatarBtn" onclick="openPanel()" title="Ver perfil">
            <?php if (!empty($egresado['foto_perfil'])): ?>
            <img src="<?= base_url('uploads/fotos/' . esc($egresado['foto_perfil'])) ?>" alt="Foto">
            <?php else: ?>
            <?= strtoupper(mb_substr(session()->get('nombre_u') ?? '?', 0, 1)) ?>
            <?php endif; ?>
        </div>
    </nav>

    <div class="page">

        <?php if ($msg = session()->getFlashdata('success')): ?>
        <div class="flash-success">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                stroke-linecap="round" stroke-linejoin="round">
                <polyline points="20 6 9 17 4 12" />
            </svg>
            <?= esc($msg) ?>
        </div>
        <?php endif; ?>

        <?php if ($err = session()->getFlashdata('error')): ?>
        <div class="flash-error">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/>
                <line x1="12" y1="16" x2="12.01" y2="16"/>
            </svg>
            <?= esc($err) ?>
        </div>
        <?php endif; ?>

        <div class="page-header">
            <h1>Mis postulaciones</h1>
            <p><?= count($postulaciones) ?> postulación(es) registrada(s)</p>
        </div>

        <?php if (empty($postulaciones)): ?>
        <div class="empty">
            <div class="empty-icon">
                <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#2a5bd4" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12
                             a2 2 0 0 0 2-2V8z" />
                    <polyline points="14 2 14 8 20 8" />
                </svg>
            </div>
            <h2>Aún no tienes postulaciones</h2>
            <p>Explora las ofertas disponibles y aplica a las que te interesen.</p>
            <a href="<?= base_url('egresado/aterrizaje') ?>" class="btn-buscar">
                Ver ofertas
            </a>
        </div>

        <?php else: ?>

        <?php foreach ($postulaciones as $p): ?>
        <?php
                $estadoClean = str_replace(' ', '.', $p['estado']);
            ?>
        <div class="card estado-<?= esc($estadoClean) ?>">

            <div class="card-icon">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.2"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12
                                 a2 2 0 0 0 2-2V8z" />
                    <polyline points="14 2 14 8 20 8" />
                    <line x1="16" y1="13" x2="8" y2="13" />
                    <line x1="16" y1="17" x2="8" y2="17" />
                </svg>
            </div>

            <div class="card-body">
                <h3><?= esc($p['titulo']) ?></h3>
                <div class="card-empresa"><?= esc($p['nombre_e']) ?></div>
                <div class="card-meta">
                    <?php if (!empty($p['ubicacion'])): ?>
                    <span class="meta-item">
                        📍 <?= esc($p['ubicacion']) ?>
                    </span>
                    <?php endif; ?>
                    <?php if (!empty($p['jornada'])): ?>
                    <span class="meta-item">
                        🕐 <?= esc($p['jornada']) ?>
                    </span>
                    <?php endif; ?>
                    <?php if (!empty($p['modalidad'])): ?>
                    <span class="meta-item">
                        💻 <?= esc($p['modalidad']) ?>
                    </span>
                    <?php endif; ?>
                    <?php if (!empty($p['salario'])): ?>
                    <span class="meta-item">
                        💰 <?= esc($p['salario']) ?>
                    </span>
                    <?php endif; ?>
                </div>
            </div>

            <div class="card-right">
                <span class="card-fecha">
                    <?= esc($p['fecha_postulacion']) ?>
                </span>
                <span class="badge badge-<?= esc($estadoClean) ?>">
                    <?= esc($p['estado']) ?>
                </span>
                <?php if (in_array($p['estado'], ['Enviado', 'En revision'])): ?>
                <form action="<?= base_url('egresado/cancelar_postulacion/' . $p['id_postulaciones']) ?>"
                      method="POST" style="margin:0;"
                      onsubmit="return confirm('¿Seguro que deseas retirar esta postulación? Esta acción no se puede deshacer.')">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn-cancelar">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                             stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="18" y1="6" x2="6" y2="18"/>
                            <line x1="6" y1="6" x2="18" y2="18"/>
                        </svg>
                        Retirar
                    </button>
                </form>
                <?php endif; ?>
            </div>

        </div>

        <?php if (!empty($p['retroalimentacion']) && in_array($p['estado'], ['Aceptado', 'Rechazado'])): ?>
        <div style="margin: -8px 0 16px 66px; padding: 12px 16px;
                    background: <?= $p['estado'] === 'Aceptado' ? 'rgba(34,197,94,0.08)' : 'rgba(239,68,68,0.07)' ?>;
                    border-left: 3px solid <?= $p['estado'] === 'Aceptado' ? '#22c55e' : '#ef4444' ?>;
                    border-radius: 0 8px 8px 0;">
            <p style="font-size:11px; font-weight:700; color:<?= $p['estado'] === 'Aceptado' ? '#166534' : '#991b1b' ?>;
                       text-transform:uppercase; letter-spacing:0.5px; margin-bottom:5px;">
                Retroalimentación de la empresa
            </p>
            <p style="font-size:13px; color:#444; line-height:1.55;">
                <?= esc($p['retroalimentacion']) ?>
            </p>
        </div>
        <?php endif; ?>

        <?php endforeach; ?>

        <?php endif; ?>

    </div>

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

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closePannel();
    });
    </script>

</body>

</html>