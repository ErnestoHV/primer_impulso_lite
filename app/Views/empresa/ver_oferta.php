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
        gap: 12px;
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
                        <a href="<?= base_url('empresa/aterrizaje') ?>" class="btn btn-back">Volver a mis ofertas</a>
                    </div>
                </div>
            </div>

            <!-- Postulaciones -->
            <div class="candidates-container">
                <div class="card">
                    <h2>Postulaciones Recibidas (<?= count($postulaciones) ?>)</h2>

                    <?php if (empty($postulaciones)): ?>
                    <p style="color: #666; margin-top:12px;">Ningún egresado se ha postulado a esta oferta todavía.</p>
                    <?php else: ?>
                    <div class="table-wrapper">
                        <table>
                            <thead>
                                <tr>
                                    <th>Nombre del Candidato</th>
                                    <th>Carrera</th>
                                    <th>Contacto</th>
                                    <th>Fecha Postulación</th>
                                    <th>Estado</th>
                                    <th>CV</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($postulaciones as $p): ?>
                                <tr>
                                    <td><?= esc($p['nombre_u'] . ' ' . $p['apellido_pa'] . ' ' . $p['apellido_ma']) ?>
                                    </td>
                                    <td><?= esc($p['carrera_nombre']) ?></td>
                                    <td>
                                        <div><?= esc($p['correo']) ?></div>
                                        <div style="font-size: 12px; color: #888;"><?= esc($p['telefono_u']) ?></div>
                                    </td>
                                    <td><?= date('d/m/Y', strtotime($p['fecha_postulacion'])) ?></td>
                                    <td>
                                        <?php
                        $estadoFormateado = str_replace(' ', '_', $p['estado']);
                      ?>
                                        <span
                                            class="status-badge status-<?= $estadoFormateado ?>"><?= esc($p['estado']) ?></span>
                                    </td>
                                    <td>
                                        <?php if(!empty($p['cv'])): ?>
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
                                        <span style="font-size: 12px; color: #aaa;">Sin CV</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </div>

    <script>
    const sidebar = document.getElementById('sidebar');
    if (localStorage.getItem('sidebar_collapsed') === 'true') {
        sidebar.classList.add('collapsed');
    }

    function toggleSidebar() {
        sidebar.classList.toggle('collapsed');
        localStorage.setItem('sidebar_collapsed', sidebar.classList.contains('collapsed'));
    }
    </script>

</body>

</html>