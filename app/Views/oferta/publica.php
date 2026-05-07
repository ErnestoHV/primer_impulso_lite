<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($oferta['titulo']) ?> — Primer Impulso</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
    *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

    body {
        font-family: 'Outfit', sans-serif;
        background: #e8e8d8;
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
    }

    .nav-brand {
        display: flex;
        align-items: center;
        gap: 10px;
        text-decoration: none;
    }

    .nav-logo {
        width: 36px;
        height: 36px;
        background: rgba(255,255,255,0.18);
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 1.5px solid rgba(255,255,255,0.28);
    }

    .nav-name {
        font-size: 17px;
        font-weight: 700;
        color: #fff;
    }

    .nav-actions { display: flex; gap: 10px; align-items: center; }

    .btn-nav {
        padding: 8px 18px;
        border-radius: 50px;
        font-family: 'Outfit', sans-serif;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        border: none;
        transition: background 0.2s, transform 0.15s;
    }

    .btn-nav-ghost {
        background: rgba(255,255,255,0.15);
        color: #fff;
    }

    .btn-nav-ghost:hover { background: rgba(255,255,255,0.28); }

    .btn-nav-solid {
        background: #f5d832;
        color: #1a1a1a;
    }

    .btn-nav-solid:hover { background: #e8cc1a; transform: translateY(-1px); }

    /* ── LAYOUT ── */
    .page {
        max-width: 760px;
        margin: 36px auto;
        padding: 0 16px 80px;
    }

    /* ── AVISO OFERTA INACTIVA ── */
    .aviso-inactiva {
        background: rgba(192,57,43,0.10);
        border: 1.5px solid rgba(192,57,43,0.30);
        border-radius: 10px;
        padding: 14px 18px;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 14px;
        font-weight: 600;
        color: #b91c1c;
    }

    /* ── CARD PRINCIPAL ── */
    .detail-card {
        background: #f0f0e8;
        border-radius: 16px;
        padding: 32px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    }

    /* ── CABECERA ── */
    .detail-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 20px;
        flex-wrap: wrap;
        gap: 10px;
    }

    .status-badge {
        padding: 6px 14px;
        border-radius: 50px;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .status-activa   { background: #d1fae5; color: #065f46; }
    .status-próxima  { background: #fef3c7; color: #b45309; }
    .status-cerrada  { background: #fee2e2; color: #991b1b; }

    .detail-fecha { font-size: 13px; color: #999; }

    /* ── EMPRESA ── */
    .company-row {
        display: flex;
        align-items: center;
        gap: 14px;
        margin-bottom: 20px;
    }

    .company-logo {
        width: 56px;
        height: 56px;
        border-radius: 10px;
        background: #ddd;
        overflow: hidden;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .company-logo img { width: 100%; height: 100%; object-fit: cover; }

    .company-name { font-size: 15px; font-weight: 700; color: #1a1a1a; }
    .company-location { font-size: 13px; color: #777; margin-top: 2px; }

    /* ── TÍTULO ── */
    .detail-title {
        font-size: 28px;
        font-weight: 800;
        color: #1a1a1a;
        margin-bottom: 16px;
        line-height: 1.2;
    }

    /* ── CHIPS ── */
    .chips {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 24px;
    }

    .chip {
        background: #e8e8d8;
        border-radius: 20px;
        padding: 5px 12px;
        font-size: 13px;
        color: #444;
    }

    /* ── SECCIONES ── */
    .section-title {
        font-size: 15px;
        font-weight: 700;
        color: #1a1a1a;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin: 24px 0 10px;
    }

    .offer-desc {
        font-size: 15px;
        color: #444;
        line-height: 1.65;
        white-space: pre-wrap;
    }

    .list-items {
        list-style: none;
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .list-items li {
        font-size: 14px;
        color: #444;
        padding-left: 18px;
        position: relative;
    }

    .list-items li::before {
        content: '✓';
        position: absolute;
        left: 0;
        color: #13BD92;
        font-weight: 700;
    }

    .divider {
        height: 1px;
        background: rgba(0,0,0,0.08);
        margin: 28px 0;
    }

    /* ── ACCIONES ── */
    .action-area {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
    }

    .btn-apply {
        flex: 1;
        min-width: 200px;
        padding: 14px 20px;
        background: linear-gradient(135deg, #13BD92, #2a5bd4);
        color: #fff;
        border: none;
        border-radius: 10px;
        font-family: 'Outfit', sans-serif;
        font-size: 16px;
        font-weight: 700;
        text-decoration: none;
        text-align: center;
        cursor: pointer;
        transition: transform 0.15s, box-shadow 0.15s;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }

    .btn-apply:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 18px rgba(19,189,146,0.35);
    }

    .btn-apply:disabled, .btn-apply.disabled {
        background: #ccc;
        color: #888;
        cursor: not-allowed;
        transform: none;
        box-shadow: none;
    }

    .btn-share {
        padding: 14px 20px;
        background: transparent;
        border: 2px solid #1a1a1a;
        border-radius: 10px;
        font-family: 'Outfit', sans-serif;
        font-size: 15px;
        font-weight: 600;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 8px;
        transition: background 0.2s;
        color: #1a1a1a;
    }

    .btn-share:hover { background: rgba(0,0,0,0.05); }

    /* ── NOTA LOGIN ── */
    .nota-login {
        margin-top: 14px;
        font-size: 13px;
        color: #888;
        text-align: center;
    }

    .nota-login a { color: #2a5bd4; font-weight: 600; text-decoration: none; }
    .nota-login a:hover { text-decoration: underline; }

    /* ── TOAST ── */
    .toast {
        position: fixed;
        bottom: 28px;
        left: 50%;
        transform: translateX(-50%) translateY(20px);
        background: #1a1a1a;
        color: #fff;
        padding: 11px 22px;
        border-radius: 50px;
        font-size: 14px;
        font-weight: 600;
        opacity: 0;
        transition: opacity 0.25s, transform 0.25s;
        pointer-events: none;
        z-index: 9999;
    }

    .toast.show {
        opacity: 1;
        transform: translateX(-50%) translateY(0);
    }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar">
        <a href="<?= base_url() ?>" class="nav-brand">
            <div class="nav-logo">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="white"
                    stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/>
                </svg>
            </div>
            <span class="nav-name">Primer Impulso</span>
        </a>

        <div class="nav-actions">
            <?php if ($sesionActiva): ?>
            <?php if ($esEgresado): ?>
            <a href="<?= base_url('egresado/aterrizaje') ?>" class="btn-nav btn-nav-ghost">Ver más ofertas</a>
            <?php else: ?>
            <a href="<?= base_url('empresa/aterrizaje') ?>" class="btn-nav btn-nav-ghost">Mi panel</a>
            <?php endif; ?>
            <?php else: ?>
            <a href="<?= base_url('login') ?>" class="btn-nav btn-nav-ghost">Iniciar sesión</a>
            <a href="<?= base_url('registro') ?>" class="btn-nav btn-nav-solid">Registrarse</a>
            <?php endif; ?>
        </div>
    </nav>

    <div class="page">

        <?php if ($oferta['estado_oferta'] !== 'Activa'): ?>
        <div class="aviso-inactiva">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"/>
                <line x1="12" y1="8" x2="12" y2="12"/>
                <line x1="12" y1="16" x2="12.01" y2="16"/>
            </svg>
            Esta convocatoria ya no está vigente. Puedes explorar otras ofertas disponibles.
        </div>
        <?php endif; ?>

        <div class="detail-card">

            <!-- Cabecera -->
            <div class="detail-header">
                <span class="status-badge status-<?= strtolower(esc($oferta['estado_oferta'])) ?>">
                    <?= esc($oferta['estado_oferta']) ?>
                </span>
                <span class="detail-fecha">
                    <?= date('d M Y', strtotime($oferta['fecha_publicacion'])) ?>
                </span>
            </div>

            <!-- Empresa -->
            <div class="company-row">
                <div class="company-logo">
                    <?php if (!empty($oferta['foto_empresa'])): ?>
                    <img src="<?= base_url('uploads/fotos/' . esc($oferta['foto_empresa'])) ?>"
                         alt="<?= esc($oferta['nombre_e']) ?>">
                    <?php else: ?>
                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#aaa"
                        stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="2" y="7" width="20" height="14" rx="2"/>
                        <path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/>
                    </svg>
                    <?php endif; ?>
                </div>
                <div>
                    <div class="company-name"><?= esc($oferta['nombre_e']) ?></div>
                    <div class="company-location">📍 <?= esc($oferta['ubicacion']) ?></div>
                </div>
            </div>

            <!-- Título -->
            <h1 class="detail-title"><?= esc($oferta['titulo']) ?></h1>

            <!-- Chips -->
            <div class="chips">
                <?php if (!empty($oferta['jornada'])): ?>
                <span class="chip">🕐 <?= esc($oferta['jornada']) ?></span>
                <?php endif; ?>
                <?php if (!empty($oferta['modalidad'])): ?>
                <span class="chip">💻 <?= esc($oferta['modalidad']) ?></span>
                <?php endif; ?>
                <?php if (!empty($oferta['salario'])): ?>
                <span class="chip">💰 <?= esc($oferta['salario']) ?></span>
                <?php endif; ?>
            </div>

            <!-- Descripción -->
            <p class="section-title">Descripción</p>
            <p class="offer-desc"><?= esc($oferta['descripcion']) ?></p>

            <!-- Requisitos -->
            <?php if (!empty($requisitos)): ?>
            <p class="section-title">Requisitos</p>
            <ul class="list-items">
                <?php foreach ($requisitos as $r): ?>
                <li><?= esc(trim($r)) ?></li>
                <?php endforeach; ?>
            </ul>
            <?php endif; ?>

            <!-- Beneficios -->
            <?php if (!empty($beneficios)): ?>
            <p class="section-title">Beneficios</p>
            <ul class="list-items">
                <?php foreach ($beneficios as $b): ?>
                <li><?= esc(trim($b)) ?></li>
                <?php endforeach; ?>
            </ul>
            <?php endif; ?>

            <div class="divider"></div>

            <!-- Botones de acción -->
            <div class="action-area">

                <?php if ($oferta['estado_oferta'] === 'Activa'): ?>
                    <?php if ($sesionActiva && $esEgresado): ?>
                    <a href="<?= base_url('egresado/postulacion/' . (int)$oferta['id_oferta']) ?>"
                       class="btn-apply">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="22" y1="2" x2="11" y2="13"/>
                            <polygon points="22 2 15 22 11 13 2 9 22 2"/>
                        </svg>
                        Aplicar a esta oferta
                    </a>
                    <?php else: ?>
                    <a href="<?= base_url('login?redirect=oferta/' . (int)$oferta['id_oferta']) ?>"
                       class="btn-apply">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="22" y1="2" x2="11" y2="13"/>
                            <polygon points="22 2 15 22 11 13 2 9 22 2"/>
                        </svg>
                        Inicia sesión para aplicar
                    </a>
                    <?php endif; ?>
                <?php else: ?>
                <span class="btn-apply disabled">Convocatoria cerrada</span>
                <?php endif; ?>

                <button class="btn-share" onclick="compartir()">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/>
                        <circle cx="18" cy="19" r="3"/>
                        <line x1="8.59" y1="13.51" x2="15.42" y2="17.49"/>
                        <line x1="15.41" y1="6.51" x2="8.59" y2="10.49"/>
                    </svg>
                    Compartir
                </button>
            </div>

            <?php if ($oferta['estado_oferta'] === 'Activa' && !$sesionActiva): ?>
            <p class="nota-login">
                ¿No tienes cuenta?
                <a href="<?= base_url('registro') ?>">Regístrate gratis</a>
                para aplicar a esta y más ofertas.
            </p>
            <?php endif; ?>

        </div>
    </div>

    <!-- Toast de confirmación -->
    <div class="toast" id="toast">¡Enlace copiado!</div>

    <script>
    const URL_PUBLICA = '<?= base_url('oferta/' . (int)$oferta['id_oferta']) ?>';

    function compartir() {
        if (navigator.share) {
            navigator.share({
                title: '<?= esc($oferta['titulo'], 'js') ?> — Primer Impulso',
                text:  'Te comparto esta oferta de trabajo en Primer Impulso',
                url:   URL_PUBLICA,
            }).catch(() => {});
        } else {
            navigator.clipboard.writeText(URL_PUBLICA)
                .then(() => mostrarToast('¡Enlace copiado!'))
                .catch(() => mostrarToast('No se pudo copiar el enlace'));
        }
    }

    function mostrarToast(msg) {
        const t = document.getElementById('toast');
        t.textContent = msg;
        t.classList.add('show');
        setTimeout(() => t.classList.remove('show'), 2500);
    }
    </script>

</body>
</html>
