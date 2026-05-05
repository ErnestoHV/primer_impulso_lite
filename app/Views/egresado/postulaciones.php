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
        text-decoration: none;
        transition: background 0.2s;
    }

    .nav-back:hover {
        background: rgba(255, 255, 255, 0.28);
    }

    .nav-title {
        color: #f5d832;
        font-size: 18px;
        font-weight: 700;
    }

    /* ── AVATAR NAVBAR ── */
    .avatar {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        background: linear-gradient(135deg, #f5d832, #ffa500);
        border: 2px solid rgba(255, 255, 255, 0.4);
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 16px;
        color: #1a1a1a;
        overflow: hidden;
        flex-shrink: 0;
    }

    .avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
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

    <nav class="navbar">
        <a href="<?= base_url('egresado/aterrizaje') ?>" class="nav-back">← Inicio</a>
        <span class="nav-title">Mis postulaciones</span>
        <div class="avatar">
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

</body>

</html>