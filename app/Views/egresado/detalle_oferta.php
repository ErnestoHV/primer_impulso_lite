<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalle de Oferta</title>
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

    .panel-user-info { overflow: hidden; }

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

    .panel-body { flex: 1; overflow-y: auto; padding: 12px 0; }

    .panel-section { padding: 6px 0; }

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

    .panel-item:hover { background: rgba(0, 0, 0, 0.05); }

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

    .active-item .panel-item-icon { background: rgba(245, 216, 50, 0.35); }

    .item-logout .panel-item-icon { background: rgba(192, 57, 43, 0.1); }

    .item-logout { color: #c0392b; }

    .item-logout:hover { background: rgba(192, 57, 43, 0.06); }

    .content {
        max-width: 800px;
        margin: 32px auto;
    }

    .detail-card {
        background: #f0f0e8;
        border-radius: 12px;
        padding: 32px;
    }

    .detail-header {
        display: flex;
        justify-content: space-between;
        margin-bottom: 24px;
    }

    .status-badge {
        padding: 8px 16px;
        border-radius: 50px;
        color: white;
    }

    .status-activa {
        background: #22c55e;
    }

    .status-pronto {
        background: #f97316;
    }

    .status-cerrada {
        background: #c0392b;
    }

    .detail-title {
        font-size: 32px;
        margin-bottom: 16px;
    }

    .offer-desc {
        font-size: 16px;
        line-height: 1.6;
        color: #333;
        margin-bottom: 24px;
        white-space: pre-wrap;
    }

    .company-info {
        display: flex;
        gap: 16px;
        margin-bottom: 24px;
    }

    .company-logo {
        width: 64px;
        height: 64px;
        border-radius: 100px;
        background: linear-gradient(135deg, #13BD92, #2a5bd4);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        font-weight: 700;
        color: #fff;
        flex-shrink: 0;
        overflow: hidden;
    }

    .company-logo img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .job-details-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        margin: 20px 0;
    }

    .section-title {
        margin: 20px 0;
    }

    .requirements-list {
        list-style: none;
    }

    .requirements-list li::before {
        content: "✓ ";
        color: green;
    }

    .btn {
        padding: 12px;
        border-radius: 8px;
        text-decoration: none;
    }

    .btn-primary {
        background: #13BD92;
        color: white;
    }

    .action-buttons {
        margin-top: 32px;
        padding-top: 20px;
        border-top: 2px solid rgba(0, 0, 0, 0.1);
        display: flex;
        gap: 12px;
        align-items: center;
    }

    .btn-primary {
        flex: 1;
        text-align: center;
    }

    /* ── Compartir ── */
    .btn-share {
        flex: 0;
        padding: 12px 16px;
        background: transparent;
        border: 2px solid rgba(0, 0, 0, 0.18);
        color: #555;
        border-radius: 8px;
        font-family: 'Outfit', sans-serif;
        font-size: 15px;
        font-weight: 600;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        transition: background 0.2s, border-color 0.2s;
        white-space: nowrap;
    }

    .btn-share:hover {
        background: rgba(0, 0, 0, 0.05);
        border-color: rgba(0, 0, 0, 0.32);
    }

    /* ── Toast ── */
    #shareToast {
        position: fixed;
        bottom: 28px;
        left: 50%;
        transform: translateX(-50%);
        background: #1a1a1a;
        color: #fff;
        padding: 10px 22px;
        border-radius: 50px;
        font-size: 14px;
        font-weight: 600;
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.3s;
        z-index: 9000;
        white-space: nowrap;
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
                style="<?= !empty($egresado['foto_perfil'] ?? null) ? 'padding:0; overflow:hidden;' : '' ?>">
                <?php if (!empty($egresado['foto_perfil'] ?? null)): ?>
                <img src="<?= base_url('uploads/fotos/' . esc((string)($egresado['foto_perfil']))) ?>"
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
                <a href="<?= base_url('egresado/aterrizaje') ?>" class="panel-item active-item">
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
        <div class="nav-title-pill"><span>Detalle de oferta</span></div>
        <div class="avatar" id="avatarBtn" onclick="openPanel()" title="Ver perfil">
            <?php if (!empty($egresado['foto_perfil'] ?? null)): ?>
            <img src="<?= base_url('uploads/fotos/' . esc((string)($egresado['foto_perfil']))) ?>"
                alt="Foto de perfil" style="width:100%; height:100%; object-fit:cover; border-radius:50%;">
            <?php else: ?>
            <?php $nombre = session()->get('nombre_u') ?? ''; echo $nombre ? strtoupper(mb_substr($nombre, 0, 1)) : '?'; ?>
            <?php endif; ?>
        </div>
    </nav>

    <div class="content">
        <div class="detail-card">

            <div class="detail-header">
                <span class="status-badge status-<?= strtolower($oferta['estado_oferta']) ?>">
                    <?= esc($oferta['estado_oferta']) ?>
                </span>

                <span>
                    <?= date('d M Y', strtotime($oferta['fecha_publicacion'])) ?>
                </span>
            </div>

            <h1 class="detail-title"><?= esc($oferta['titulo']) ?></h1>

            <div class="company-info">
                <div class="company-logo">
                    <?php if (!empty($oferta['foto_perfil'])): ?>
                    <img src="<?= base_url('uploads/fotos/' . esc($oferta['foto_perfil'])) ?>"
                        alt="Logo <?= esc($oferta['nombre_e']) ?>">
                    <?php else: ?>
                    <?= strtoupper(mb_substr($oferta['nombre_e'] ?? '?', 0, 1)) ?>
                    <?php endif; ?>
                </div>

                <div>
                    <div><strong><?= esc($oferta['nombre_e']) ?></strong></div>
                    <div><?= esc($oferta['ubicacion']) ?></div>
                </div>
            </div>

            <div class="job-details-grid">
                <div><strong>Jornada:</strong> <?= esc($oferta['jornada']) ?></div>
                <div><strong>Salario:</strong> <?= esc($oferta['salario']) ?></div>
                <div><strong>Modalidad:</strong> <?= esc($oferta['modalidad']) ?></div>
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
                <li>No especificados.</li>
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
                <li>No especificados.</li>
                <?php endif; ?>
            </ul>

            <div class="action-buttons">
                <a href="<?= base_url('egresado/postulacion/'.$oferta['id_oferta']) ?>" class="btn btn-primary">
                    Aplicar a esta oferta
                </a>
                <button class="btn-share" onclick="compartirOferta(<?= (int)$oferta['id_oferta'] ?>)" title="Compartir oferta">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/>
                        <line x1="8.59" y1="13.51" x2="15.42" y2="17.49"/>
                        <line x1="15.41" y1="6.51" x2="8.59" y2="10.49"/>
                    </svg>
                    Compartir
                </button>
            </div>

        </div>
    </div>

    <!-- ══ MODAL SEMÁFORO (mismo bloque que en aterrizaje.php) ══ -->
    <div id="semaforoBackdrop" style="
    display:none; position:fixed; inset:0;
    background:rgba(0,0,0,0.55); backdrop-filter:blur(4px);
    z-index:9999; align-items:center; justify-content:center;">
        <!-- ... contenido idéntico al de aterrizaje.php ... -->
    </div>

    <style>
    @keyframes smSpin {
        to {
            transform: rotate(360deg);
        }
    }
    </style>

    <script>
    const BASE_URL = '<?= base_url() ?>';
    /* ... funciones abrirSemaforo, mostrarResultado, cerrarSemaforo
           idénticas a las de aterrizaje.php ... */
    </script>

    <script>
    // ── Compartir oferta ──
    function compartirOferta(id) {
        var url = BASE_URL + 'oferta/' + id;
        if (navigator.share) {
            navigator.share({ title: 'Oferta de empleo — Primer Impulso', url: url })
                .catch(function () {}); // Usuario canceló
        } else {
            navigator.clipboard.writeText(url).then(function () {
                var t = document.getElementById('shareToast');
                t.style.opacity = '1';
                clearTimeout(t._timer);
                t._timer = setTimeout(function () { t.style.opacity = '0'; }, 2200);
            }).catch(function () {
                prompt('Copia el enlace:', url);
            });
        }
    }
    </script>

    <script>
    // ── Compartir oferta ──
    function compartirOferta(id) {
        var url = BASE_URL + 'oferta/' + id;
        if (navigator.share) {
            navigator.share({ title: 'Oferta de empleo — Primer Impulso', url: url })
                .catch(function () {}); // Usuario canceló
        } else {
            navigator.clipboard.writeText(url).then(function () {
                var t = document.getElementById('shareToast');
                t.style.opacity = '1';
                clearTimeout(t._timer);
                t._timer = setTimeout(function () { t.style.opacity = '0'; }, 2200);
            }).catch(function () {
                prompt('Copia el enlace:', url);
            });
        }
    }
    </script>

    <div id="shareToast">¡Enlace copiado al portapapeles!</div>

</body>

</html>