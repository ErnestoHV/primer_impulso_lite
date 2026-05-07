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
    }

    .search-bar {
        flex: 1;
        max-width: 700px;
        background: #b5b5b5;
        border-radius: 50px;
        padding: 12px 22px;
    }

    .search-bar input {
        border: none;
        background: transparent;
        width: 100%;
        outline: none;
    }

    .avatar {
        width: 52px;
        height: 52px;
        background: #ebebeb;
        border-radius: 50%;
    }

    .back-button {
        background: #f5d832;
        border-radius: 50px;
        padding: 8px 16px;
        text-decoration: none;
        color: black;
        font-weight: 600;
    }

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

    .company-logo img {
        width: 64px;
        height: 64px;
        border-radius: 12px;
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

    <nav class="navbar">
        <a href="<?= base_url('egresado/aterrizaje') ?>" class="back-button">Volver</a>
        <div class="search-bar">
            <input type="text" placeholder="Buscar ofertas...">
        </div>
        <div class="avatar"></div>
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
                    <img src="<?= !empty($oferta['foto_perfil']) 
            ? base_url($oferta['foto_perfil']) 
            : base_url('uploads/default.png') ?>">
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

    <div id="shareToast">¡Enlace copiado al portapapeles!</div>

</body>

</html>