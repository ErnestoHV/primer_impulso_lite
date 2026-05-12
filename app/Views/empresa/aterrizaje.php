<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ofertas de Trabajo</title>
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

    /* Al contraer: ocultar etiquetas, centrar íconos, mostrar tooltips */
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

    /* ══════════════════════════════════════
     PIE DE SIDEBAR — corregido
     Mismo comportamiento que perfil.php:
     • Expandido: avatar + nombre empresa
     • Contraído: solo avatar centrado
  ══════════════════════════════════════ */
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

    /* Avatar: cuadrado redondeado con overflow:hidden para mostrar foto */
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

    /* La foto ocupa todo el avatar */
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

    /* Al contraer: ocultar texto, centrar avatar, tooltip */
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

    /* Tooltip del footer al contraer */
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
    /* Contenedor de búsqueda */
    .search-wrapper {
        width: 65%;
        min-width: 280px;
        max-width: 700px;
        position: relative;
    }

    /* Barra de búsqueda principal (siempre visible) */
    .search-bar {
        background: #b5b5b5;
        border-radius: 50px;
        padding: 12px 18px;
        display: flex;
        align-items: center;
        gap: 12px;
        cursor: pointer;
        transition: all 0.2s;
        border: 2px solid transparent;
    }

    .search-bar:hover {
        background: #a8a8a8;
    }

    .search-bar.active {
        border-color: #f5d832;
        background: #b5b5b5;
    }

    .search-bar svg {
        flex-shrink: 0;
    }

    .search-bar input {
        flex: 1;
        border: none;
        background: transparent;
        font-family: 'Outfit', sans-serif;
        font-size: 15px;
        outline: none;
        color: #1a1a1a;
        cursor: pointer;
    }

    .search-bar input::placeholder {
        color: #555;
    }

    /* Panel de filtros desplegable */
    .filtros-panel {
        display: none;
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        margin-top: 12px;
        background: #f0f0e8;
        border-radius: 16px;
        padding: 20px;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
        z-index: 200;
        border: 1px solid rgba(0, 0, 0, 0.08);
        min-width: 280px;
    }

    .filtros-panel.show {
        display: block;
        animation: slideDown 0.25s ease;
    }

    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .filtros-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 15px;
        margin-bottom: 20px;
    }

    /* Para pantallas más pequeñas, que se pongan en columna */
    @media (max-width: 768px) {
        .filtros-grid {
            grid-template-columns: 1fr;
        }
    }

    .filtro-grupo {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .filtro-grupo label {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #666;
    }

    .filtro-grupo input,
    .filtro-grupo select {
        padding: 10px 12px;
        border: 1px solid #ddd;
        border-radius: 10px;
        font-family: 'Outfit', sans-serif;
        font-size: 13px;
        background: white;
        outline: none;
        transition: all 0.2s;
    }

    .filtro-grupo input:focus,
    .filtro-grupo select:focus {
        border-color: #13BD92;
    }

    .rango-salario {
        display: flex;
        gap: 8px;
        align-items: center;
        width: 100%;
    }


    .rango-salario input {
        flex: 1;
        min-width: 0; 
        padding: 10px 8px;
    }
    
    /* Si quieres que el rango de salario ocupe toda la fila */
    .filtro-grupo:has(.rango-salario) {
        grid-column: span 1;
    }

    /* Para que en pantallas grandes, el rango de salario no ocupe toda la fila */
    @media (min-width: 769px) {
        .filtro-grupo:has(.rango-salario) {
            grid-column: span 1;
        }
    }

    .filtros-acciones {
        display: flex;
        gap: 12px;
        justify-content: flex-end;
        border-top: 1px solid #ddd;
        padding-top: 16px;
    }

    .btn-aplicar {
        background: #13BD92;
        color: white;
        border: none;
        padding: 10px 24px;
        border-radius: 30px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
    }

    .btn-aplicar:hover {
        background: #0e9e7a;
        transform: translateY(-1px);
    }

    .btn-limpiar {
        background: transparent;
        border: 1px solid #dc2626;
        color: #dc2626;
        padding: 10px 24px;
        border-radius: 30px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
    }

    .btn-limpiar:hover {
        background: #dc2626;
        color: white;
    }

    .filtros-activos {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 12px;
    }

    .filtro-badge {
        background: rgba(19, 189, 146, 0.15);
        color: #13BD92;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .filtro-badge button {
        background: none;
        border: none;
        cursor: pointer;
        color: #13BD92;
        font-weight: bold;
        font-size: 14px;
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
        justify-content: center;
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

    /* ── CONTENIDO ── */
    .content {
        flex: 1;
        padding: 32px 24px 80px;
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .feed {
        width: 100%;
        max-width: 680px;
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    /* ── CARDS ── */
    .card {
        background: #f0f0e8;
        border-radius: 12px;
        padding: 22px 24px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.07);
    }

    .card-top {
        display: flex;
        align-items: center;
        gap: 14px;
        margin-bottom: 10px;
    }

    .status-dot {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        flex-shrink: 0;
    }

    .dot-green {
        background: #22c55e;
    }

    .dot-blue {
        background: #3b82f6;
    }

    .dot-orange {
        background: #f97316;
    }

    .dot-red {
        background: #c0392b;
    }

    .card h2 {
        font-size: 20px;
        font-weight: 700;
        color: #1a1a1a;
    }

    .card-desc {
        font-size: 14px;
        color: #555;
        line-height: 1.55;
        margin-bottom: 16px;
    }

    .card-actions {
        display: flex;
        gap: 12px;
    }

    .btn {
        flex: 1;
        padding: 10px 16px;
        border-radius: 8px;
        border: none;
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

    .btn:active {
        transform: translateY(0);
    }

    .btn-view {
        background: #dcdccc;
        color: #1a1a1a;
    }

    .btn-view:hover {
        background: #ccccc0;
    }

    .btn-edit {
        background: #f5d832;
        color: #1a1a1a;
        box-shadow: 0 2px 8px rgba(245, 216, 50, 0.3);
    }

    .btn-edit:hover {
        box-shadow: 0 4px 14px rgba(245, 216, 50, 0.45);
    }

    .btn-delete {
        background: #ef4444;
        color: #fff;
        box-shadow: 0 2px 8px rgba(239, 68, 68, 0.25);
    }

    .btn-delete:hover {
        box-shadow: 0 4px 14px rgba(239, 68, 68, 0.4);
    }


    /* .form-group select {
    width: 100%; padding: 12px 14px; border: 1px solid #ccc;
    border-radius: 8px; background: #fff; font-family: 'Outfit', sans-serif;
    font-size: 15px; color: #333; outline: none; transition: border-color 0.2s;
    appearance: none;
  }
  .form-group select:focus { border-color: #f5d832; } */


    /* ── Campana de notificaciones ── */
    .notif-wrapper {
        position: absolute;
        right: 24px;
        top: 50%;
        transform: translateY(-50%);
    }

    .notif-btn {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        border: none;
        background: rgba(255, 255, 255, 0.15);
        color: #fff;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        transition: background 0.2s;
    }

    .notif-btn:hover {
        background: rgba(255, 255, 255, 0.28);
    }

    .notif-badge {
        position: absolute;
        top: 3px;
        right: 3px;
        min-width: 17px;
        height: 17px;
        background: #ef4444;
        color: #fff;
        border-radius: 50px;
        font-size: 10px;
        font-weight: 700;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 0 3px;
        line-height: 1;
    }

    .notif-panel {
        display: none;
        position: absolute;
        top: calc(100% + 12px);
        right: 0;
        width: 320px;
        background: #ffffff;
        border-radius: 14px;
        border: 1px solid rgba(0, 0, 0, 0.1);
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.22);
        z-index: 1000;
        overflow: hidden;
    }

    .notif-panel.open {
        display: block;
    }

    .notif-panel-hdr {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 14px 16px 10px;
        background: #f8f8f8;
        border-bottom: 1px solid rgba(0, 0, 0, 0.1);
    }

    .notif-panel-title {
        font-size: 15px;
        font-weight: 700;
        color: #1a1a1a;
    }

    .notif-leer-btn {
        font-size: 12px;
        font-weight: 600;
        color: #2a5bd4;
        background: none;
        border: none;
        cursor: pointer;
        padding: 0;
        font-family: 'Outfit', sans-serif;
        display: none;
    }

    .notif-leer-btn:hover {
        text-decoration: underline;
    }

    .notif-lista {
        max-height: 340px;
        overflow-y: auto;
    }

    .notif-item {
        display: flex;
        gap: 10px;
        padding: 11px 16px;
        border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        cursor: pointer;
        transition: background 0.15s;
        text-decoration: none;
        color: inherit;
    }

    .notif-item:hover {
        background: rgba(0, 0, 0, 0.04);
    }

    .notif-item.no-leida {
        background: rgba(42, 91, 212, 0.06);
    }

    .notif-item.no-leida:hover {
        background: rgba(42, 91, 212, 0.10);
    }

    .notif-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #2a5bd4;
        flex-shrink: 0;
        margin-top: 5px;
        opacity: 0;
    }

    .notif-item.no-leida .notif-dot {
        opacity: 1;
    }

    .notif-content {
        flex: 1;
        min-width: 0;
    }

    .notif-msg {
        font-size: 13px;
        color: #1a1a1a;
        line-height: 1.4;
        margin-bottom: 3px;
    }

    .notif-time {
        font-size: 11px;
        color: #999;
    }

    .notif-empty {
        text-align: center;
        padding: 32px 16px;
        color: #999;
        font-size: 14px;
    }

    /* ── FAB ── */
    .fab {
        position: fixed;
        bottom: 28px;
        right: 28px;
        width: 56px;
        height: 56px;
        background: #f5d832;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.2);
        cursor: pointer;
        border: none;
        font-size: 28px;
        color: #1a1a1a;
        transition: transform 0.2s, box-shadow 0.2s;
        text-decoration: none;
    }

    .fab:hover {
        transform: scale(1.08);
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.25);
    }
    </style>
    <script>
        const BASE_URL = '<?= base_url() ?>';

        // Abrir/cerrar panel de filtros
        function toggleFiltros(event) {
            event.stopPropagation();
            const panel = document.getElementById('filtrosPanel');
            const overlay = document.getElementById('filtrosOverlay');
            const searchBar = document.getElementById('searchBar');
            
            panel.classList.toggle('show');
            overlay.classList.toggle('show');
            searchBar.classList.toggle('active');
            
            // Si se abre, enfocar el input de búsqueda dentro del panel
            if (panel.classList.contains('show')) {
                document.getElementById('filtroBusqueda').focus();
            }
        }

        function cerrarFiltros() {
            const panel = document.getElementById('filtrosPanel');
            const overlay = document.getElementById('filtrosOverlay');
            const searchBar = document.getElementById('searchBar');
            
            panel.classList.remove('show');
            overlay.classList.remove('show');
            searchBar.classList.remove('active');
        }

        function aplicarFiltros() {
            const params = new URLSearchParams();
            
            const busqueda = document.getElementById('filtroBusqueda').value;
            const estado = document.getElementById('filtroEstado').value;
            const jornada = document.getElementById('filtroJornada').value;
            const modalidad = document.getElementById('filtroModalidad').value;
            const ubicacion = document.getElementById('filtroUbicacion').value;
            const salarioMin = document.getElementById('filtroSalarioMin').value;
            const salarioMax = document.getElementById('filtroSalarioMax').value;
            
            if(busqueda && busqueda.trim() !== '') params.append('busqueda', busqueda.trim());
            if(estado && estado !== '') params.append('estado_oferta', estado);
            if(jornada && jornada !== '') params.append('jornada', jornada);
            if(modalidad && modalidad !== '') params.append('modalidad', modalidad);
            if(ubicacion && ubicacion.trim() !== '') params.append('ubicacion', ubicacion.trim());
            if(salarioMin && salarioMin.trim() !== '') params.append('salario_min', salarioMin.trim());
            if(salarioMax && salarioMax.trim() !== '') params.append('salario_max', salarioMax.trim());
            
            window.location.href = BASE_URL + 'empresa/aterrizaje?' + params.toString();
        }

        function limpiarFiltros() {
            window.location.href = BASE_URL + 'empresa/aterrizaje';
        }

        function removerFiltro(campo) {
            const params = new URLSearchParams(window.location.search);
            params.delete(campo);
            window.location.href = BASE_URL + 'empresa/aterrizaje?' + params.toString();
        }

        // Cerrar filtros con tecla Escape
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                cerrarFiltros();
            }
        });

        // Al hacer clic en el input de búsqueda de la barra, abrir filtros
        document.getElementById('searchInput').addEventListener('click', function(e) {
            e.stopPropagation();
            if (!document.getElementById('filtrosPanel').classList.contains('show')) {
                toggleFiltros(e);
            }
        });

        // Sincronizar el campo de búsqueda del panel con el de la barra
        document.getElementById('filtroBusqueda').addEventListener('input', function() {
            document.getElementById('searchInput').value = this.value;
        });
    </script>
</head>

<body>

    <!-- ══════════════════════════════════════
     SIDEBAR
══════════════════════════════════════ -->
    <aside class="sidebar" id="sidebar">

        <!-- Cabecera -->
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

        <!-- Navegación -->
        <nav class="sidebar-nav">

            <a href="<?= base_url('empresa/aterrizaje') ?>" class="nav-item active" data-tooltip="Inicio">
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

        <!-- ══════════════════════════════════════
       PIE DE SIDEBAR — foto + nombre empresa
       Redirige a /empresa/perfil al hacer clic
  ══════════════════════════════════════ -->
        <div class="sidebar-footer">
            <a href="<?= base_url('empresa/perfil') ?>" class="company-info"
                data-tooltip="<?= esc((string)($empresa['nombre_e'] ?? session()->get('nombre_u') ?? 'Empresa')) ?>">

                <!-- Avatar: muestra foto si existe, si no la inicial -->
                <div class="company-avatar">
                    <?php if (!empty($empresa['foto_perfil'])): ?>
                    <img src="<?= base_url('uploads/fotos/' . esc((string)($empresa['foto_perfil'] ?? ''))) ?>"
                        alt="Logo empresa">
                    <?php else: ?>
                    <?= strtoupper(mb_substr($empresa['nombre_e'] ?? session()->get('nombre_u') ?? 'E', 0, 1)) ?>
                    <?php endif; ?>
                </div>

                <!-- Texto: nombre y tipo (se oculta al contraer) -->
                <div class="company-text">
                    <span class="company-name">
                        <?= esc((string)($empresa['nombre_e'] ?? session()->get('nombre_u') ?? 'Empresa')) ?>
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
            <!-- Buscador con filtros desplegables -->
            <div class="search-wrapper">
                <div class="search-bar" id="searchBar" onclick="toggleFiltros(event)">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#b8a200" stroke-width="2.5">
                        <circle cx="11" cy="11" r="8" />
                        <line x1="21" y1="21" x2="16.65" y2="16.65" />
                    </svg>
                    <input type="text" id="searchInput" placeholder="Buscar por título o descripción..." 
                        value="<?= esc($_GET['busqueda'] ?? '') ?>"
                        readonly>
                </div>

                <!-- Panel de filtros desplegable -->
                <div class="filtros-panel" id="filtrosPanel">
                    <div class="filtros-grid">
                        <div class="filtro-grupo">
                            <label>🔎 Búsqueda</label>
                            <input type="text" id="filtroBusqueda" placeholder="Título, descripción..." 
                                value="<?= esc($_GET['busqueda'] ?? '') ?>">
                        </div>

                        <div class="filtro-grupo">
                            <label>📊 Estado</label>
                            <select id="filtroEstado">
                                <option value="">Todos</option>
                                <option value="activa" <?= (isset($_GET['estado_oferta']) && $_GET['estado_oferta'] == 'activa') ? 'selected' : '' ?>>Activa</option>
                                <option value="pausada" <?= (isset($_GET['estado_oferta']) && $_GET['estado_oferta'] == 'pausada') ? 'selected' : '' ?>>Pausada</option>
                                <option value="cerrada" <?= (isset($_GET['estado_oferta']) && $_GET['estado_oferta'] == 'cerrada') ? 'selected' : '' ?>>Cerrada</option>
                            </select>
                        </div>

                        <div class="filtro-grupo">
                            <label>⏰ Jornada</label>
                            <select id="filtroJornada">
                                <option value="">Todas</option>
                                <option value="Tiempo Completo" <?= (isset($filtros['jornada']) && $filtros['jornada'] == 'Tiempo Completo') ? 'selected' : '' ?>>Tiempo Completo</option>
                                <option value="Medio Tiempo" <?= (isset($filtros['jornada']) && $filtros['jornada'] == 'Medio tiempo') ? 'selected' : '' ?>>Medio Tiempo</option>
                                <option value="Por Proyecto" <?= (isset($filtros['jornada']) && $filtros['jornada'] == 'Por Proyecto') ? 'selected' : '' ?>>Por Proyecto</option>
                            </select>
                        </div>

                        <div class="filtro-grupo">
                            <label>💻 Modalidad</label>
                            <select id="filtroModalidad">
                                <option value="">Todas</option>
                                <option value="Presencial" <?= (isset($filtros['modalidad']) && $filtros['modalidad'] == 'Presencial') ? 'selected' : '' ?>>Presencial</option>
                                <option value="Remoto" <?= (isset($filtros['modalidad']) && $filtros['modalidad'] == 'Remoto') ? 'selected' : '' ?>>Remoto</option>
                                <option value="Híbrido" <?= (isset($filtros['modalidad']) && $filtros['modalidad'] == 'Híbrido') ? 'selected' : '' ?>>Híbrido</option>
                            </select>
                        </div>

                        <div class="filtro-grupo">
                            <label>📍 Ubicación</label>
                            <input type="text" id="filtroUbicacion" placeholder="Ciudad, estado..." 
                                value="<?= esc($_GET['ubicacion'] ?? '') ?>">
                        </div>

                        <div class="filtro-grupo">
                            <label>💰 Rango de salario</label>
                            <div class="rango-salario">
                                <input type="number" id="filtroSalarioMin" placeholder="Mínimo" 
                                    value="<?= esc($_GET['salario_min'] ?? '') ?>">
                                <input type="number" id="filtroSalarioMax" placeholder="Máximo" 
                                    value="<?= esc($_GET['salario_max'] ?? '') ?>">
                            </div>
                        </div>
                    </div>

                    <div class="filtros-acciones">
                        <button class="btn-limpiar" onclick="limpiarFiltros()">Limpiar filtros</button>
                        <button class="btn-aplicar" onclick="aplicarFiltros()">Aplicar filtros</button>
                    </div>
                </div>

                <!-- Mostrar filtros activos -->
                <?php 
                $filtrosActivos = [];
                if (!empty($_GET['busqueda'])) $filtrosActivos[] = ['label' => 'Buscar: ' . $_GET['busqueda'], 'campo' => 'busqueda'];
                if (!empty($_GET['estado_oferta'])) $filtrosActivos[] = ['label' => 'Estado: ' . ucfirst($_GET['estado_oferta']), 'campo' => 'estado_oferta'];
                if (!empty($_GET['jornada'])) $filtrosActivos[] = ['label' => 'Jornada: ' . $_GET['jornada'], 'campo' => 'jornada'];
                if (!empty($_GET['modalidad'])) $filtrosActivos[] = ['label' => 'Modalidad: ' . $_GET['modalidad'], 'campo' => 'modalidad'];
                if (!empty($_GET['ubicacion'])) $filtrosActivos[] = ['label' => 'Ubicación: ' . $_GET['ubicacion'], 'campo' => 'ubicacion'];
                if (!empty($_GET['salario_min'])) $filtrosActivos[] = ['label' => 'Salario ≥ $' . number_format($_GET['salario_min'], 0, ',', '.'), 'campo' => 'salario_min'];
                if (!empty($_GET['salario_max'])) $filtrosActivos[] = ['label' => 'Salario ≤ $' . number_format($_GET['salario_max'], 0, ',', '.'), 'campo' => 'salario_max'];
                ?>
                <?php if(!empty($filtrosActivos)): ?>
                <div class="filtros-activos">
                    <?php foreach($filtrosActivos as $filtro): ?>
                    <span class="filtro-badge">
                        <?= esc($filtro['label']) ?>
                        <button onclick="removerFiltro('<?= $filtro['campo'] ?>')">✕</button>
                    </span>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>

            <!-- Campana de notificaciones -->
            <div class="notif-wrapper" id="notifWrapper">
                <button class="notif-btn" id="notifBtn" onclick="toggleNotifPanel()" title="Notificaciones" aria-label="Notificaciones">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                        <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
                    </svg>
                    <span class="notif-badge" id="notifBadge"></span>
                </button>
                <div class="notif-panel" id="notifPanel">
                    <div class="notif-panel-hdr">
                        <span class="notif-panel-title">Notificaciones</span>
                        <button class="notif-leer-btn" id="btnLeerTodas" onclick="marcarTodasLeidas()">Marcar todas</button>
                    </div>
                    <div class="notif-lista" id="notifLista">
                        <p class="notif-empty">Sin notificaciones</p>
                    </div>
                </div>
            </div>
        </nav>

        <!-- CONTENIDO -->
        <div class="content">
            <div class="feed">

                <?php if(session()->getFlashdata('success')): ?>
                <div style="background:#d1fae5; color:#065f46; padding:12px; border-radius:8px; margin-bottom:16px;">
                    <?= session()->getFlashdata('success') ?>
                </div>
                <?php endif; ?>
                <?php if(session()->getFlashdata('error')): ?>
                <div style="background:#fee2e2; color:#b91c1c; padding:12px; border-radius:8px; margin-bottom:16px;">
                    <?= session()->getFlashdata('error') ?>
                </div>
                <?php endif; ?>

                <?php if (empty($ofertas)): ?>
                <div class="card">
                    <p style="text-align:center; padding:20px; color:#555;">No has publicado ninguna oferta aún.</p>
                </div>
                <?php else: ?>
                <?php foreach ($ofertas as $oferta): ?>
                <div class="card">

                    <!-- Encabezado: estado + fecha de publicación -->
                    <div class="card-top" style="justify-content:space-between; align-items:center;">
                        <div style="display:flex; align-items:center; gap:10px;">
                            <div class="status-dot dot-blue"></div>
                            <h2 style="font-size:15px; font-weight:700; margin:0;">
                                <?= esc($oferta['titulo']) ?>
                            </h2>
                        </div>
                        <span style="font-size:11px; color:#999; white-space:nowrap;">
                            <?= date('d M Y', strtotime($oferta['fecha_publicacion'])) ?>
                        </span>
                    </div>

                    <!-- Chips de información esencial -->
                    <div style="display:flex; flex-wrap:wrap; gap:6px; margin:8px 0 10px;">
                        <?php if (!empty($oferta['ubicacion'])): ?>
                        <span style="background:#f0f0e8; border:1px solid #ddd; border-radius:20px;
                   padding:3px 10px; font-size:11px; color:#555;">
                            📍 <?= esc($oferta['ubicacion']) ?>
                        </span>
                        <?php endif; ?>
                        <?php if (!empty($oferta['salario'])): ?>
                        <span style="background:#f0f0e8; border:1px solid #ddd; border-radius:20px;
                   padding:3px 10px; font-size:11px; color:#555;">
                            💰 $<?= esc($oferta['salario']) ?> MXN
                        </span>
                        <?php endif; ?>
                        <?php if (!empty($oferta['modalidad'])): ?>
                        <span style="background:#f0f0e8; border:1px solid #ddd; border-radius:20px;
                   padding:3px 10px; font-size:11px; color:#555;">
                            💼 <?= esc($oferta['modalidad']) ?>
                        </span>
                        <?php endif; ?>
                    </div>

                    <!-- ✅ Descripción con máximo 2 líneas (line-clamp, sin truncar en PHP) -->
                    <p class="card-desc" style="font-size:13px; color:#666; line-height:1.5; margin-bottom:12px;
             display:-webkit-box; -webkit-line-clamp:2;
             -webkit-box-orient:vertical; overflow:hidden;">
                        <?= esc($oferta['descripcion']) ?>
                    </p>

                    <!-- Botones existentes sin cambios -->
                    <div class="card-actions">
                        <a href="<?= base_url('empresa/oferta/ver/' . $oferta['id_oferta']) ?>"
                            style="text-decoration:none;" class="btn btn-view">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                                <circle cx="12" cy="12" r="3" />
                            </svg>
                            Ver
                        </a>
                        <a href="<?= base_url('empresa/oferta/editar/' . $oferta['id_oferta']) ?>"
                            style="text-decoration:none;" class="btn btn-edit">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
                                <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z" />
                            </svg>
                            Editar
                        </a>
                        <a href="<?= base_url('empresa/oferta/eliminar/' . $oferta['id_oferta']) ?>"
                            onclick="return confirm('¿Eliminar esta oferta?')" style="text-decoration:none;"
                            class="btn btn-delete">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="3 6 5 6 21 6" />
                                <path d="M19 6l-1 14H6L5 6" />
                                <path d="M10 11v6M14 11v6" />
                            </svg>
                            Eliminar
                        </a>
                    </div>

                </div>
                <?php endforeach; ?>
                <?php endif; ?>

            </div>
        </div>
    </div>

    <!-- FAB -->
    <a href="<?= base_url('empresa/oferta/crear') ?>" class="fab" title="Nueva oferta">+</a>

    <script>
    const BASE_URL = '<?= base_url() ?>';
    const sidebar  = document.getElementById('sidebar');

    // Restaurar estado guardado
    if (localStorage.getItem('sidebar_collapsed') === 'true') {
        sidebar.classList.add('collapsed');
    }

    function toggleSidebar() {
        sidebar.classList.toggle('collapsed');
        localStorage.setItem('sidebar_collapsed', sidebar.classList.contains('collapsed'));
    }
    </script>

    <script>
    // ══════════════════════════════════════════════════════
    // Sistema de notificaciones — campana + polling
    // ══════════════════════════════════════════════════════
    (function () {
        var POLL_MS = 30000;

        function formatTiempo(fechaStr) {
            var fecha = new Date(fechaStr.replace(' ', 'T'));
            var diff  = Math.floor((Date.now() - fecha) / 1000);
            if (diff < 60)     return 'Ahora';
            if (diff < 3600)   return Math.floor(diff / 60) + ' min';
            if (diff < 86400)  return Math.floor(diff / 3600) + 'h';
            if (diff < 604800) return Math.floor(diff / 86400) + 'd';
            return fecha.toLocaleDateString('es-MX', {day:'2-digit', month:'short'});
        }

        function actualizarBadge(count) {
            var badge   = document.getElementById('notifBadge');
            var btnLeer = document.getElementById('btnLeerTodas');
            if (count > 0) {
                badge.textContent   = count > 99 ? '99+' : count;
                badge.style.display = 'flex';
                if (btnLeer) btnLeer.style.display = 'block';
            } else {
                badge.style.display = 'none';
                if (btnLeer) btnLeer.style.display = 'none';
            }
        }

        function renderizarLista(lista) {
            var cont = document.getElementById('notifLista');
            if (!lista || !lista.length) {
                cont.innerHTML = '<p class="notif-empty">Sin notificaciones</p>';
                return;
            }
            cont.innerHTML = lista.map(function (n) {
                var url     = n.url_destino ? BASE_URL + n.url_destino : '#';
                var noLeida = parseInt(n.leida) === 0 ? ' no-leida' : '';
                return '<a href="' + url + '" class="notif-item' + noLeida + '"' +
                       ' onclick="marcarLeida(' + n.id + ', event)">' +
                       '<div class="notif-dot"></div>' +
                       '<div class="notif-content">' +
                       '<div class="notif-msg">' + n.mensaje + '</div>' +
                       '<div class="notif-time">' + formatTiempo(n.fecha_creacion) + '</div>' +
                       '</div></a>';
            }).join('');
        }

        window.cargarNotificaciones = function () {
            fetch(BASE_URL + 'notificaciones/recientes', {
                headers: {'X-Requested-With': 'XMLHttpRequest'}
            })
            .then(function (r) { return r.json(); })
            .then(function (data) {
                actualizarBadge(data.no_leidas || 0);
                renderizarLista(data.notificaciones || []);
            })
            .catch(function () {});
        };

        window.toggleNotifPanel = function () {
            var panel = document.getElementById('notifPanel');
            panel.classList.toggle('open');
            if (panel.classList.contains('open')) {
                cargarNotificaciones();
                setTimeout(function () {
                    document.addEventListener('click', cerrarAfuera);
                }, 0);
            } else {
                document.removeEventListener('click', cerrarAfuera);
            }
        };

        function cerrarAfuera(e) {
            var wrapper = document.getElementById('notifWrapper');
            if (wrapper && !wrapper.contains(e.target)) {
                document.getElementById('notifPanel').classList.remove('open');
                document.removeEventListener('click', cerrarAfuera);
            }
        }

        window.marcarLeida = function (id, event) {
            fetch(BASE_URL + 'notificaciones/leer/' + id, {
                method: 'POST',
                headers: {'X-Requested-With': 'XMLHttpRequest'}
            }).catch(function () {});
            var item = event.currentTarget;
            if (item) item.classList.remove('no-leida');
        };

        window.marcarTodasLeidas = function () {
            fetch(BASE_URL + 'notificaciones/leer-todas', {
                method: 'POST',
                headers: {'X-Requested-With': 'XMLHttpRequest'}
            })
            .then(function () {
                actualizarBadge(0);
                document.querySelectorAll('.notif-item.no-leida')
                    .forEach(function (el) { el.classList.remove('no-leida'); });
            })
            .catch(function () {});
        };

        // Carga inicial + polling
        cargarNotificaciones();
        setInterval(function () {
            fetch(BASE_URL + 'notificaciones/recientes', {
                headers: {'X-Requested-With': 'XMLHttpRequest'}
            })
            .then(function (r) { return r.json(); })
            .then(function (d) { actualizarBadge(d.no_leidas || 0); })
            .catch(function () {});
        }, POLL_MS);
    })();
    </script>

</body>

</html>