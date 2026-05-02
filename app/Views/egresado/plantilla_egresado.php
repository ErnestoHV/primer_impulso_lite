<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $titulo ?? 'Página' ?></title>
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

    .panel-section+.panel-section {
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
        border: none;
        background: none;
        width: 100%;
        text-align: left;
        font-family: 'Outfit', sans-serif;
        cursor: pointer;
        transition: background 0.15s;
    }

    .panel-item:hover {
        background: rgba(0, 0, 0, 0.05);
    }

    /* Item activo según la página actual */
    .panel-item.active-item {
        background: rgba(245, 216, 50, 0.2);
        border-left: 3px solid #f5d832;
        padding-left: 21px;
        font-weight: 600;
    }

    .panel-item.active-item .panel-item-icon {
        background: rgba(245, 216, 50, 0.35);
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

    .item-logout {
        color: #c0392b;
    }

    .item-logout .panel-item-icon {
        background: rgba(192, 57, 43, 0.1);
    }

    .item-logout:hover {
        background: rgba(192, 57, 43, 0.06);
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

    .search-bar {
        flex: 1;
        max-width: 700px;
        background: #b5b5b5;
        border-radius: 50px;
        padding: 12px 22px;
        display: flex;
        align-items: center;
        gap: 12px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
    }

    .search-bar input {
        border: none;
        background: transparent;
        font-family: 'Outfit', sans-serif;
        font-size: 16px;
        width: 100%;
        outline: none;
        color: #555;
    }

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
    }

    .avatar:hover {
        border-color: #f5d832;
        transform: scale(1.05);
    }

    /* ── CONTENIDO (vacío, listo para usarse) ── */
    .page-content {
        max-width: 960px;
        margin: 36px auto;
        padding: 0 16px 60px;
    }
    </style>
</head>

<body>

    <!-- OVERLAY -->
    <div class="overlay" id="overlay" onclick="closePanel()"></div>

    <!-- ── PANEL LATERAL ── -->
    <aside class="profile-panel" id="profilePanel">
        <div class="panel-header">
            <button class="panel-close" onclick="closePanel()">✕</button>

            <div class="panel-avatar">
                <?= strtoupper(mb_substr(session()->get('nombre_u') ?? '?', 0, 1)) ?>
            </div>

            <div class="panel-user-info">
                <div class="panel-user-name">
                    <?= esc(session()->get('nombre_u') . ' ' . session()->get('apellido_pa')) ?>
                </div>
                <div class="panel-user-email">
                    <?= esc(session()->get('correo')) ?>
                </div>
                <span class="panel-user-badge">
                    <?= esc(session()->get('tipo_usuario') ?? 'Egresado') ?>
                </span>
            </div>
        </div>

        <div class="panel-body">

            <div class="panel-section">

                <!-- Inicio -->
                <a href="<?= base_url('egresado/aterrizaje') ?>"
                    class="panel-item <?= ($paginaActiva ?? '') === 'inicio' ? 'active-item' : '' ?>">
                    <div class="panel-item-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                            <polyline points="9 22 9 12 15 12 15 22" />
                        </svg>
                    </div>
                    Inicio
                </a>

                <!-- Mi perfil -->
                <a href="<?= base_url('egresado/perfil') ?>"
                    class="panel-item <?= ($paginaActiva ?? '') === 'perfil' ? 'active-item' : '' ?>">
                    <div class="panel-item-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                            <circle cx="12" cy="7" r="4" />
                        </svg>
                    </div>
                    Mi perfil
                </a>

                <!-- Mis postulaciones -->
                <a href="<?= base_url('egresado/postulaciones') ?>"
                    class="panel-item <?= ($paginaActiva ?? '') === 'postulaciones' ? 'active-item' : '' ?>">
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

                <!-- Configuración -->
                <a href="<?= base_url('egresado/configuracion') ?>"
                    class="panel-item <?= ($paginaActiva ?? '') === 'configuracion' ? 'active-item' : '' ?>">
                    <div class="panel-item-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="3" />
                            <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06
                     a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09
                     A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83
                     l.06-.06A1.65 1.65 0 0 0 4.68 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09
                     A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83
                     l.06.06A1.65 1.65 0 0 0 9 4.68a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09
                     a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83
                     l-.06.06A1.65 1.65 0 0 0 19.4 9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09
                     a1.65 1.65 0 0 0-1.51 1z" />
                        </svg>
                    </div>
                    Configuración
                </a>

            </div>


            <!-- Cerrar sesión -->
            <div class="panel-section">
                <a href="<?= base_url('LoginController/logOut') ?>" class="panel-item item-logout">
                    <div class="panel-item-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#c0392b" stroke-width="2.2"
                            stroke-linecap="round" stroke-linejoin="round">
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

    <!-- ── NAVBAR ── -->
    <nav class="navbar">
        <div class="logo">
            <svg viewBox="0 0 80 80" fill="none" xmlns="http://www.w3.org/2000/svg">
                <rect width="80" height="80" rx="12" fill="white" />
            </svg>
        </div>

        <div class="search-bar">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#b8a200" stroke-width="2.5"
                stroke-linecap="round" stroke-linejoin="round">
                <circle cx="11" cy="11" r="8" />
                <line x1="21" y1="21" x2="16.65" y2="16.65" />
            </svg>
            <input type="text" placeholder="Buscar ofertas...">
        </div>

        <div class="avatar" id="avatarBtn" onclick="openPanel()" title="Ver perfil">
            <?php if (!empty($egresado['foto_perfil'])): ?>
            <img src="<?= base_url('uploads/fotos/' . esc($egresado['foto_perfil'])) ?>" alt="Foto de perfil"
                style="width:100%; height:100%; object-fit:cover; border-radius:50%;">
            <?php else: ?>
            <?php
      $nombre = session()->get('nombre_u') ?? '';
      echo $nombre ? strtoupper(mb_substr($nombre, 0, 1)) : '?';
    ?>
            <?php endif; ?>
        </div>
    </nav>

    <!-- ── CONTENIDO DE LA PÁGINA ── -->
    <div class="page-content">
        <?= $contenido ?? '' ?>
    </div>

    <script>
    function openPanel() {
        document.getElementById('profilePanel').classList.add('active');
        document.getElementById('overlay').classList.add('active');
        document.body.style.overflow = 'hidden'; // evita scroll del fondo
    }

    function closePannel() {
        document.getElementById('profilePanel').classList.remove('active');
        document.getElementById('overlay').classList.remove('active');
        document.body.style.overflow = '';
    }

    // Cierra el panel con la tecla Escape
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closePannel();
    });
    </script>

</body>

</html>