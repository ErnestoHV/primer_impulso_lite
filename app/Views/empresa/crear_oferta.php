<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Oferta</title>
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
     SIDEBAR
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

    /* ── Cabecera ── */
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

    /* ── Navegación ── */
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

    /* ── Pie de Sidebar ── */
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

    .navbar-title {
        font-size: 20px;
        font-weight: 700;
        color: #fff;
        white-space: nowrap;
    }

    /* ── CONTENIDO ── */
    .content {
        flex: 1;
        padding: 32px 24px 80px;
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .form-container {
        width: 100%;
        max-width: 680px;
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
        margin-bottom: 24px;
        border-bottom: 2px solid rgba(0, 0, 0, 0.05);
        padding-bottom: 12px;
    }

    /* Elementos de Formulario */
    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        font-size: 14px;
        font-weight: 600;
        color: #333;
        margin-bottom: 8px;
    }

    .form-group input,
    .form-group textarea {
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #ccc;
        border-radius: 8px;
        background: #fff;
        font-family: 'Outfit', sans-serif;
        font-size: 15px;
        color: #333;
        outline: none;
        transition: border-color 0.2s;
    }

    .form-group input:focus,
    .form-group textarea:focus {
        border-color: #2a5bd4;
    }

    .form-group textarea {
        resize: vertical;
        min-height: 120px;
    }

    .form-group select {
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #ccc;
        border-radius: 8px;
        background: #fff;
        font-family: 'Outfit', sans-serif;
        font-size: 15px;
        color: #333;
        outline: none;
        transition: border-color 0.2s;
        appearance: none;
    }

    .form-group select:focus {
        border-color: #f5d832;
    }

    .btn-submit {
        width: 100%;
        padding: 14px;
        border-radius: 8px;
        border: none;
        font-family: 'Outfit', sans-serif;
        font-size: 16px;
        font-weight: 700;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: transform 0.15s, box-shadow 0.15s;
        background: #13BD92;
        color: #fff;
        margin-top: 12px;
    }

    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 14px rgba(19, 189, 146, 0.4);
    }

    .btn-cancel {
        display: block;
        text-align: center;
        margin-top: 16px;
        font-size: 14px;
        color: #666;
        text-decoration: none;
        font-weight: 600;
    }

    .btn-cancel:hover {
        color: #333;
        text-decoration: underline;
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

            <a href="<?= base_url('empresa/oferta/crear') ?>" class="nav-item active" data-tooltip="Crear oferta">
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

            <a href="<?= base_url('empresa/aterrizaje') ?>" class="nav-item" data-tooltip="Mis ofertas">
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
            <span class="navbar-title">Nueva Oferta de Trabajo</span>
        </nav>

        <div class="content">
            <div class="form-container">
                <div class="card">
                    <h2>Crear una nueva oferta</h2>
                    <form action="<?= base_url('empresa/oferta/guardar') ?>" method="POST">
                        <div class="form-group">
                            <label for="titulo">Título del Puesto</label>
                            <input type="text" id="titulo" name="titulo" required
                                placeholder="Ej. Desarrollador Web Semi-Senior">
                        </div>

                        <div class="form-group">
                            <label for="salario">Salario Mensual (MXN)</label>
                            <input type="number" id="salario" name="salario" required placeholder="Ej. 15000" min="0">
                        </div>

                        <div class="form-group">
                            <label for="ubicacion">Ubicación</label>
                            <input type="text" id="ubicacion" name="ubicacion" required
                                placeholder="Ej. Ciudad de México, Presencial / Remoto">
                        </div>

                        <div class="form-group">
                            <label for="descripcion">Descripción de la Oferta</label>
                            <textarea id="descripcion" name="descripcion" required
                                placeholder="Describe las responsabilidades, tareas diarias..."></textarea>
                        </div>

                        <div class="form-group">
                            <label for="requisitos">Requisitos (Uno por línea)</label>
                            <textarea id="requisitos" name="requisitos"
                                placeholder="Escribe un requisito en cada línea para que aparezcan como una lista..."></textarea>
                        </div>

                        <div class="form-group">
                            <label for="beneficios">Beneficios (Uno por línea)</label>
                            <textarea id="beneficios" name="beneficios"
                                placeholder="Escribe un beneficio en cada línea (ej: Seguro médico, Home Office...)"></textarea>
                        </div>

                        <div class="form-group">
                            <label for="estado_oferta">Estado de la oferta</label>
                            <select id="estado_oferta" name="estado_oferta" required>
                                <option value="Activa">Activa</option>
                                <option value="Cerrada">Cerrada</option>
                                <option value="Pausada">Pausada</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="jornada">Jornada</label>
                            <select id="jornada" name="jornada" required style="width:100%; padding:12px 14px; border:1px solid #ccc;
                          border-radius:8px; font-family:'Outfit',sans-serif;
                          font-size:15px; background:#fff; outline:none;">
                                <option value="">-- Selecciona --</option>
                                <option value="Tiempo completo">Tiempo completo</option>
                                <option value="Medio tiempo">Medio tiempo</option>
                                <option value="Por proyecto">Por proyecto</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="modalidad">Modalidad</label>
                            <select id="modalidad" name="modalidad" required style="width:100%; padding:12px 14px; border:1px solid #ccc;
                          border-radius:8px; font-family:'Outfit',sans-serif;
                          font-size:15px; background:#fff; outline:none;">
                                <option value="">-- Selecciona --</option>
                                <option value="Presencial">Presencial</option>
                                <option value="Remoto">Remoto</option>
                                <option value="Híbrido">Híbrido</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="requisitos">Requisitos <span style="color:#999; font-weight:400;">(uno por
                                    línea)</span></label>
                            <textarea id="requisitos" name="requisitos" required
                                placeholder="Ej.&#10;Egresado de Ingeniería en Sistemas&#10;Conocimientos en JavaScript&#10;Manejo de Git"></textarea>
                        </div>

                        <div class="form-group">
                            <label for="beneficios">Beneficios <span style="color:#999; font-weight:400;">(uno por
                                    línea)</span></label>
                            <textarea id="beneficios" name="beneficios"
                                placeholder="Ej.&#10;Prestaciones de ley&#10;Home office los viernes&#10;Capacitaciones pagadas"></textarea>
                        </div>

                        <button type="submit" class="btn-submit">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z" />
                                <polyline points="17 21 17 13 7 13 7 21" />
                                <polyline points="7 3 7 8 15 8" />
                            </svg>
                            Publicar Oferta
                        </button>

                        <a href="<?= base_url('empresa/aterrizaje') ?>" class="btn-cancel">Cancelar</a>
                    </form>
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