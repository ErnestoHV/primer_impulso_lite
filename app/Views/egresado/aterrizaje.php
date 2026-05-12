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
    }

    /* ───── NAVBAR ───── */
    .navbar {
        background: linear-gradient(135deg, #13BD92 0%, #2a5bd4 60%, #361e85 100%);
        padding: 14px 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 16px;
        position: relative;
        z-index: 100;
    }

    .logo {
        position: absolute;
        left: 24px;
        top: 50%;
        transform: translateY(-50%);
        width: 46px;
        height: 46px;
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

    /* Avatar – ahora es clickable */
    .avatar {
        position: absolute;
        right: 24px;
        top: 50%;
        transform: translateY(-50%);
        width: 52px;
        height: 52px;
        background: linear-gradient(135deg, #f5d832, #ffa500);
        border-radius: 50%;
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

    /* ───── OVERLAY ───── */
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

    /* ───── PANEL LATERAL ───── */
    .profile-panel {
        position: fixed;
        top: 0;
        right: -360px;
        /* empieza fuera de pantalla */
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

    /* Cabecera del panel con gradiente igual al navbar */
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

    /* ── Secciones del menú ── */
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
        border-radius: 0;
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

    /* Item activo / resaltado */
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

    /* Icono de cerrar sesión en rojo suave */
    .item-logout .panel-item-icon {
        background: rgba(192, 57, 43, 0.1);
    }

    .item-logout {
        color: #c0392b;
    }

    .item-logout:hover {
        background: rgba(192, 57, 43, 0.06);
    }

    /* ───── CONTENIDO PRINCIPAL ───── */
    .content {
        display: flex;
        justify-content: center;
        padding: 32px 16px 80px;
    }

    .feed {
        width: 100%;
        max-width: 560px;
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    /* ───── CARDS ───── */
    .card {
        background: #f0f0e8;
        border-radius: 12px;
        padding: 20px;
        position: relative;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.07);
    }

    .card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 14px;
    }

    .status-dot {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        overflow: hidden;
        flex-shrink: 0;
        background: linear-gradient(135deg, #13BD92, #2a5bd4);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        font-weight: 700;
        color: #fff;
    }

    .status-dot img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .info-btn {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        border: 2.5px solid #f5d832;
        background: transparent;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        color: #f5d832;
        font-weight: 700;
        font-size: 15px;
    }

    .card h2 {
        font-size: 22px;
        font-weight: 600;
        color: #1a1a1a;
        margin-bottom: 10px;
    }

    .card-body {
        font-size: 13px;
        color: #555;
        line-height: 1.55;
        margin-bottom: 14px;
    }

    .img-placeholder {
        width: 100%;
        height: 220px;
        border-radius: 6px;
        margin-bottom: 16px;
        background: linear-gradient(160deg, #b0bec5 0%, #78909c 40%, #546e7a 100%);
        position: relative;
        overflow: hidden;
    }

    .img-placeholder::before {
        content: '';
        position: absolute;
        inset: 0;
        background:
            repeating-linear-gradient(90deg, rgba(255, 255, 255, 0.08) 0px, rgba(255, 255, 255, 0.08) 1px, transparent 1px, transparent 60px),
            repeating-linear-gradient(180deg, rgba(255, 255, 255, 0.06) 0px, rgba(255, 255, 255, 0.06) 1px, transparent 1px, transparent 60px);
    }

    .action-buttons {
        display: flex;
        justify-content: space-between;
        gap: 12px;
    }

    .btn {
        flex: 1;
        padding: 10px 16px;
        border-radius: 8px;
        border: none;
        background: #f5d832;
        color: #1a1a1a;
        font-family: 'Outfit', sans-serif;
        font-size: 15px;
        font-weight: 600;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: background 0.2s, transform 0.1s;
        text-decoration: none;
    }

    .btn:hover {
        background: #e8cc1a;
        transform: translateY(-1px);
    }

    .card-peek {
        background: #f0f0e8;
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.07);
    }

    .card-peek h2 {
        font-size: 22px;
        font-weight: 600;
        color: #1a1a1a;
        margin-top: 14px;
    }

    /* FAB */
    .fab {
        position: fixed;
        bottom: 28px;
        right: 28px;
        width: 60px;
        height: 60px;
        background: #f5d832;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.2);
        cursor: pointer;
        border: none;
        transition: transform 0.2s;
    }

    .fab:hover {
        transform: scale(1.08);
    }

    /* ── Semáforo: botón en tarjeta ── */
    .btn-semaforo {
        background: #f5d832;
        color: #1a1a1a;
    }

    .btn-semaforo:hover {
        background: #e8cc1a;
        transform: translateY(-1px);
    }

    /* ── Cargar más ── */
    .btn-cargar-mas {
        width: 100%;
        padding: 13px;
        background: transparent;
        border: 2px solid #1a1a1a;
        border-radius: 8px;
        font-family: 'Outfit', sans-serif;
        font-size: 15px;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.2s;
    }

    .btn-cargar-mas:hover {
        background: rgba(0, 0, 0, 0.06);
    }

    .btn-cargar-mas:disabled {
        opacity: 0.45;
        cursor: not-allowed;
    }

    .feed-fin {
        text-align: center;
        font-size: 13px;
        color: #999;
        padding: 8px 0 4px;
    }
    /* Contenedor principal de búsqueda - VERSIÓN DESPLEGABLE */
    .search-container {
        width: 58%;
        min-width: 280px;
        max-width: 700px;
        position: relative;
    }

    /* Barra de búsqueda principal (siempre visible, clickeable) */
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

    .search-btn {
        background: #f5d832;
        border: none;
        padding: 6px 18px;
        border-radius: 30px;
        font-family: 'Outfit', sans-serif;
        font-weight: 600;
        font-size: 13px;
        cursor: pointer;
        transition: all 0.2s;
    }

    .search-btn:hover {
        background: #e8cc1a;
        transform: scale(1.02);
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
    }

    .rango-salario input {
        flex: 1;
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

    /* Badges de filtros activos */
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

    /* Overlay para cerrar filtros al hacer clic fuera */
    .filtros-overlay {
        display: none;
        position: fixed;
        inset: 0;
        z-index: 150;
    }

    .filtros-overlay.show {
        display: block;
    }

    /* Botón toggle para filtros (opcional) */
    .toggle-filtros {
        position: absolute;
        right: 0;
        bottom: -32px;
        font-size: 11px;
        color: rgba(255, 255, 255, 0.7);
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 4px;
        transition: color 0.2s;
    }

    .toggle-filtros:hover {
        color: #f5d832;
    }

    .toggle-filtros svg {
        transition: transform 0.3s;
    }

    .toggle-filtros.rotated svg {
        transform: rotate(180deg);
    }

    /* ── Campana de notificaciones ── */
    .notif-wrapper {
        position: absolute;
        right: 86px;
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

    /* Responsive */
    @media (max-width: 768px) {
        .search-container {
            max-width: 100%;
        }
        
        .filtros-grid {
            grid-template-columns: 1fr;
        }
        
        .filtros-acciones {
            flex-direction: column;
        }
        
        .toggle-filtros {
            bottom: -28px;
        }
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
        const jornada = document.getElementById('filtroJornada').value;
        const modalidad = document.getElementById('filtroModalidad').value;
        const ubicacion = document.getElementById('filtroUbicacion').value;
        const salarioMin = document.getElementById('filtroSalarioMin').value;
        const salarioMax = document.getElementById('filtroSalarioMax').value;
        
        if(busqueda && busqueda.trim() !== '') params.append('busqueda', busqueda.trim());
        if(jornada && jornada !== '') params.append('jornada', jornada);
        if(modalidad && modalidad !== '') params.append('modalidad', modalidad);
        if(ubicacion && ubicacion.trim() !== '') params.append('ubicacion', ubicacion.trim());
        if(salarioMin && salarioMin.trim() !== '') params.append('salario_min', salarioMin.trim());
        if(salarioMax && salarioMax.trim() !== '') params.append('salario_max', salarioMax.trim());
        
        window.location.href = BASE_URL + 'egresado/aterrizaje?' + params.toString();
    }

    function limpiarFiltros() {
        window.location.href = BASE_URL + 'egresado/aterrizaje';
    }

    function removerFiltro(campo) {
        const params = new URLSearchParams(window.location.search);
        params.delete(campo);
        window.location.href = BASE_URL + 'egresado/aterrizaje?' + params.toString();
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

    // También sincronizar los demás filtros con la vista previa (opcional)
    function actualizarVistaPrevia() {
        const busqueda = document.getElementById('filtroBusqueda').value;
        document.getElementById('searchInput').value = busqueda;
    }

    document.getElementById('filtroBusqueda').addEventListener('input', actualizarVistaPrevia);
    </script>
</head>

<body>

    <!-- ═══════════════════════════════════════════
     OVERLAY (fondo oscuro al abrir el panel)
════════════════════════════════════════════ -->
    <div class="overlay" id="overlay" onclick="closePannel()"></div>

    <!-- ═══════════════════════════════════════════
     PANEL LATERAL DE PERFIL
════════════════════════════════════════════ -->
    <aside class="profile-panel" id="profilePanel">

        <!-- Cabecera -->
        <div class="panel-header">
            <button class="panel-close" onclick="closePannel()" aria-label="Cerrar">✕</button>

            <div class="panel-avatar"
                style="<?= !empty($egresado['foto_perfil']) ? 'padding:0; overflow:hidden;' : '' ?>">
                <?php if (!empty($egresado['foto_perfil'])): ?>
                <img src="<?= base_url('uploads/fotos/' . esc((string)($egresado['foto_perfil'] ?? ''))) ?>"
                    alt="Foto de perfil" style="width:100%; height:100%; object-fit:cover;">
                <?php else: ?>
                <?php
          $nombre = session()->get('nombre_u') ?? '';
          echo $nombre ? strtoupper(mb_substr($nombre, 0, 1)) : '?';
        ?>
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

        <!-- Cuerpo del menú -->
        <div class="panel-body">

            <!-- Sección principal -->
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

                <a href="perfil" class="panel-item">
                    <div class="panel-item-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                            <circle cx="12" cy="7" r="4" />
                        </svg>
                    </div>
                    Mi perfil
                </a>

                <a href="postulaciones" class="panel-item">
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


            <!-- Sección cerrar sesión -->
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

        </div><!-- /panel-body -->
    </aside>

    <!-- ═══════════════════════════════════════════
     NAVBAR
════════════════════════════════════════════ -->
    <nav class="navbar">
        <div class="logo">
            <svg viewBox="0 0 80 80" fill="none" xmlns="http://www.w3.org/2000/svg">
                <rect width="80" height="80" rx="12" fill="white" />
            </svg>
        </div>

        <!-- Overlay para cerrar filtros -->
        <div class="filtros-overlay" id="filtrosOverlay" onclick="cerrarFiltros()"></div>

        <!-- Barra de búsqueda con filtros desplegables -->
        <div class="search-container">
            <div class="search-bar" id="searchBar" onclick="toggleFiltros(event)">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#b8a200" stroke-width="2.5"
                    stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="8" />
                    <line x1="21" y1="21" x2="16.65" y2="16.65" />
                </svg>
                <input type="text" id="searchInput" placeholder="Buscar por título, empresa o descripción..." 
                    value="<?= esc($filtros['busqueda'] ?? '') ?>"
                    readonly>
                <button class="search-btn" onclick="aplicarFiltros()">Buscar</button>
            </div>

            <!-- Panel de filtros desplegable -->
            <div class="filtros-panel" id="filtrosPanel">
                <div class="filtros-grid">
                    <div class="filtro-grupo">
                        <label>🔎 Buscar</label>
                        <input type="text" id="filtroBusqueda" placeholder="Título, empresa o descripción..." 
                            value="<?= esc($filtros['busqueda'] ?? '') ?>">
                    </div>

                    <div class="filtro-grupo">
                        <label>⏰ Jornada</label>
                        <select id="filtroJornada">
                            <option value="">Todas</option>
                            <option value="Tiempo Completo" <?= (isset($filtros['jornada']) && $filtros['jornada'] == 'Tiempo Completo') ? 'selected' : '' ?>>Tiempo Completo</option>
                            <option value="Medio Tiempo" <?= (isset($filtros['jornada']) && $filtros['jornada'] == 'Medio Tiempo') ? 'selected' : '' ?>>Medio Tiempo</option>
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
                            value="<?= esc($filtros['ubicacion'] ?? '') ?>">
                    </div>

                    <div class="filtro-grupo">
                        <label>💰 Rango de salario</label>
                        <div class="rango-salario">
                            <input type="number" id="filtroSalarioMin" placeholder="Mínimo" 
                                value="<?= esc($filtros['salario_min'] ?? '') ?>">
                            <input type="number" id="filtroSalarioMax" placeholder="Máximo" 
                                value="<?= esc($filtros['salario_max'] ?? '') ?>">
                        </div>
                    </div>
                </div>

                <div class="filtros-acciones">
                    <button class="btn-limpiar" onclick="limpiarFiltros()">Limpiar filtros</button>
                    <button class="btn-aplicar" onclick="aplicarFiltros()">Aplicar filtros</button>
                </div>
            </div>

            <!-- Mostrar filtros activos como badges -->
            <?php 
            $filtrosActivos = [];
            if (!empty($filtros['busqueda'])) $filtrosActivos[] = ['label' => 'Buscar: ' . $filtros['busqueda'], 'campo' => 'busqueda'];
            if (!empty($filtros['jornada'])) $filtrosActivos[] = ['label' => 'Jornada: ' . $filtros['jornada'], 'campo' => 'jornada'];
            if (!empty($filtros['modalidad'])) $filtrosActivos[] = ['label' => 'Modalidad: ' . $filtros['modalidad'], 'campo' => 'modalidad'];
            if (!empty($filtros['ubicacion'])) $filtrosActivos[] = ['label' => 'Ubicación: ' . $filtros['ubicacion'], 'campo' => 'ubicacion'];
            if (!empty($filtros['salario_min'])) $filtrosActivos[] = ['label' => 'Salario ≥ $' . number_format($filtros['salario_min'], 0, ',', '.'), 'campo' => 'salario_min'];
            if (!empty($filtros['salario_max'])) $filtrosActivos[] = ['label' => 'Salario ≤ $' . number_format($filtros['salario_max'], 0, ',', '.'), 'campo' => 'salario_max'];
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

        <!-- Avatar clickable -->
        <div class="avatar" id="avatarBtn" onclick="openPanel()" title="Ver perfil">
            <?php if (!empty($egresado['foto_perfil'])): ?>
            <img src="<?= base_url('uploads/fotos/' . esc((string)($egresado['foto_perfil'] ?? ''))) ?>"
                alt="Foto de perfil" style="width:100%; height:100%; object-fit:cover; border-radius:50%;">
            <?php else: ?>
            <?php
        $nombre = session()->get('nombre_u') ?? '';
        echo $nombre ? strtoupper(mb_substr($nombre, 0, 1)) : '?';
      ?>
            <?php endif; ?>
        </div>
    </nav>

    <!-- ═══════════════════════════════════════════
     CONTENIDO PRINCIPAL
════════════════════════════════════════════ -->
    <div class="content">
        <div class="feed">
            <?php $ofertas = $ofertas ?? []; ?>
            <?php foreach($ofertas as $oferta): ?>

            <div class="card"
                data-id="<?= (int)$oferta['id_oferta'] ?>"
                data-fecha="<?= esc($oferta['fecha_publicacion']) ?>">

                <!-- Encabezado compacto: logo empresa + fecha -->
                <div class="card-header"
                    style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px;">
                    <div class="status-dot">
                        <?php if (!empty($oferta['foto_empresa'])): ?>
                        <img src="<?= base_url('uploads/fotos/' . esc($oferta['foto_empresa'])) ?>"
                            alt="<?= esc($oferta['nombre_e'] ?? '') ?>">
                        <?php else: ?>
                        <?= strtoupper(mb_substr($oferta['nombre_e'] ?? '?', 0, 1)) ?>
                        <?php endif; ?>
                    </div>
                    <span style="font-size:12px; color:#888;">
                        <?= date('d M Y', strtotime($oferta['fecha_publicacion'])) ?>
                    </span>
                </div>

                <!-- Empresa -->
                <p style="font-size:12px; color:#888; font-weight:600; text-transform:uppercase;
                           letter-spacing:0.5px; margin-bottom:4px;">
                    <?= esc($oferta['nombre_e'] ?? '') ?>
                </p>

                <!-- Título -->
                <h2 style="font-size:16px; font-weight:700; margin-bottom:6px;">
                    <?= esc($oferta['titulo']) ?>
                </h2>

                <!-- Chips de info esencial -->
                <div style="display:flex; flex-wrap:wrap; gap:6px; margin-bottom:10px;">
                    <?php if (!empty($oferta['ubicacion'])): ?>
                    <span style="background:#e8e8d8; border-radius:20px; padding:3px 10px; font-size:12px;">
                        📍 <?= esc($oferta['ubicacion']) ?>
                    </span>
                    <?php endif; ?>
                    <?php if (!empty($oferta['modalidad'])): ?>
                    <span style="background:#e8e8d8; border-radius:20px; padding:3px 10px; font-size:12px;">
                        💼 <?= esc($oferta['modalidad']) ?>
                    </span>
                    <?php endif; ?>
                    <?php if (!empty($oferta['salario'])): ?>
                    <span style="background:#e8e8d8; border-radius:20px; padding:3px 10px; font-size:12px;">
                        💰 $<?= esc($oferta['salario']) ?> MXN
                    </span>
                    <?php endif; ?>
                </div>

                <!-- Descripción corta con line-clamp (máx 2 líneas) -->
                <p style="font-size:13px; color:#555; line-height:1.5;
            display:-webkit-box; -webkit-line-clamp:2;
            -webkit-box-orient:vertical; overflow:hidden;">
                    <?= esc($oferta['descripcion']) ?>
                </p>

                <!-- Botones -->
                <div class="action-buttons" style="margin-top:12px;">
                    <a href="<?= base_url('egresado/detalle_oferta/'.$oferta['id_oferta']) ?>" class="btn">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8" />
                            <line x1="21" y1="21" x2="16.65" y2="16.65" />
                        </svg>
                        Aplicar
                    </a>
                    <button class="btn btn-semaforo"
                        onclick="abrirSemaforo(<?= (int)$oferta['id_oferta'] ?>, '<?= esc((string)($oferta['titulo'] ?? ''), 'js') ?>')">
                        Verificar compatibilidad
                    </button>
                    <button class="btn btn-share" onclick="compartirOferta(<?= (int)$oferta['id_oferta'] ?>)" title="Compartir oferta">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/>
                            <line x1="8.59" y1="13.51" x2="15.42" y2="17.49"/>
                            <line x1="15.41" y1="6.51" x2="8.59" y2="10.49"/>
                        </svg>
                    </button>
                </div>

            </div>

            <?php endforeach; ?>

            <?php if (empty($ofertas)): ?>
            <p style="text-align:center; color:#999; font-size:15px; padding:40px 0;">
                No hay ofertas activas disponibles en este momento.
            </p>
            <?php endif; ?>

            <?php if (!empty($hay_mas)): ?>
            <button id="btnCargarMas" class="btn-cargar-mas">Cargar más</button>
            <?php else: ?>
            <?php if (!empty($ofertas)): ?>
            <p class="feed-fin">Has visto todas las ofertas disponibles.</p>
            <?php endif; ?>
            <?php endif; ?>

            <!-- ══════════════════════════════
     MODAL SEMÁFORO
══════════════════════════════ -->
            <div id="semaforoBackdrop" style="
    display:none; position:fixed; inset:0;
    background:rgba(0,0,0,0.55); backdrop-filter:blur(4px);
    z-index:9999; align-items:flex-start; justify-content:center;
    overflow-y:auto; padding:24px 16px;">

                <div id="semaforoModal" style="
        background:#f0f0e8; border-radius:16px;
        padding:36px 32px 28px; width:100%; max-width:480px;
        margin:auto; box-shadow:0 24px 60px rgba(0,0,0,0.3);
        position:relative;">

                    <button onclick="cerrarSemaforo()" style="
            position:absolute; top:14px; right:14px;
            background:rgba(0,0,0,0.08); border:none;
            border-radius:50%; width:32px; height:32px;
            font-size:16px; cursor:pointer; color:#333;">X</button>

                    <p id="smTituloOferta" style="font-size:12px; font-weight:700; color:#888;
            text-transform:uppercase; letter-spacing:1px; margin-bottom:4px;"></p>
                    <h3 style="font-size:20px; font-weight:700; color:#1a1a1a; margin-bottom:24px;">
                        Semaforo de Compatibilidad
                    </h3>

                    <div id="smCargando" style="text-align:center; padding:24px 0;">
                        <div style="width:56px; height:56px; border:5px solid #e0e0e0;
                        border-top-color:#f5d832; border-radius:50%;
                        animation:smSpin 0.9s linear infinite;
                        margin:0 auto 16px;"></div>
                        <p style="color:#555; font-size:15px;">Analizando tu perfil con la oferta...</p>
                    </div>

                    <div id="smResultado" style="display:none;">
                        <div style="text-align:center; margin-bottom:20px;">
                            <div id="smCirculo" style="width:110px; height:110px; border-radius:50%;
                    display:flex; flex-direction:column; align-items:center;
                    justify-content:center; margin:0 auto; border:6px solid transparent;
                    box-shadow:0 4px 20px rgba(0,0,0,0.15);">
                                <span id="smPorcentaje" style="font-size:30px; font-weight:800;"></span>
                                <span
                                    style="font-size:11px; font-weight:600; color:#fff; opacity:0.85;">compatibilidad</span>
                            </div>
                            <p id="smTituloRes" style="font-size:16px; font-weight:700;
                    color:#1a1a1a; margin-top:14px;"></p>
                        </div>

                        <p id="smResumen" style="font-size:14px; color:#555; line-height:1.6;
                background:rgba(0,0,0,0.04); border-radius:8px;
                padding:12px 14px; margin-bottom:18px;"></p>

                        <div style="margin-bottom:14px;">
                            <p style="font-size:12px; font-weight:700; color:#0a6640;
                    text-transform:uppercase; letter-spacing:0.5px; margin-bottom:8px;">
                                A tu favor
                            </p>
                            <ul id="smFavor" style="list-style:none; padding:0; margin:0;
                    display:flex; flex-direction:column; gap:6px;"></ul>
                        </div>

                        <div>
                            <p style="font-size:12px; font-weight:700; color:#8b3a0f;
                    text-transform:uppercase; letter-spacing:0.5px; margin-bottom:8px;">
                                Areas a fortalecer
                            </p>
                            <ul id="smMejorar" style="list-style:none; padding:0; margin:0;
                    display:flex; flex-direction:column; gap:6px;"></ul>
                        </div>

                        <a id="smBtnPostular" href="#" style="display:block; text-align:center;
                margin-top:22px; padding:13px; border-radius:8px;
                font-size:15px; font-weight:700; text-decoration:none;
                transition:opacity 0.2s;">
                            Ir a postularme
                        </a>
                    </div>

                    <div id="smError" style="display:none; text-align:center; padding:16px 0;">
                        <p style="color:#c0392b; font-size:14px;" id="smErrorMsg"></p>
                        <button onclick="cerrarSemaforo()" style="margin-top:12px; padding:10px 24px;
                background:#1a1a1a; color:white; border:none; border-radius:8px; cursor:pointer;">
                            Cerrar
                        </button>
                    </div>
                </div>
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
            const COLORES = {
                verde: {
                    bg: '#16a34a'
                },
                amarillo: {
                    bg: '#d97706'
                },
                rojo: {
                    bg: '#dc2626'
                },
            };

            function abrirSemaforo(idOferta, tituloOferta) {
                document.getElementById('smTituloOferta').textContent = tituloOferta;
                document.getElementById('smCargando').style.display = 'block';
                document.getElementById('smResultado').style.display = 'none';
                document.getElementById('smError').style.display = 'none';

                const backdrop = document.getElementById('semaforoBackdrop');
                backdrop.style.display = 'flex';
                backdrop.scrollTop = 0;
                document.body.style.overflow = 'hidden';

                fetch(`${BASE_URL}egresado/semaforo/${idOferta}`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                        },
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.error) throw new Error(data.error);
                        mostrarResultado(data, idOferta);
                    })
                    .catch(err => {
                        document.getElementById('smCargando').style.display = 'none';
                        document.getElementById('smError').style.display = 'block';
                        document.getElementById('smErrorMsg').textContent =
                            err.message || 'Ocurrio un error inesperado.';
                    });
            }

            function mostrarResultado(data, idOferta) {
                const nivel = data.nivel || 'rojo';
                const color = COLORES[nivel] || COLORES.rojo;

                const circulo = document.getElementById('smCirculo');
                circulo.style.background = color.bg;
                circulo.style.borderColor = color.bg;

                const pct = document.getElementById('smPorcentaje');
                pct.textContent = data.porcentaje + '%';
                pct.style.color = '#fff';

                document.getElementById('smTituloRes').textContent = data.titulo || '';
                document.getElementById('smResumen').textContent = data.resumen || '';

                const ulFavor = document.getElementById('smFavor');
                ulFavor.innerHTML = '';
                (data.puntos_favor || []).forEach(p => {
                    ulFavor.innerHTML +=
                        `<li style="background:#f0fdf4; border-radius:6px;
                          padding:8px 12px; font-size:13px; color:#14532d;">${p}</li>`;
                });

                const ulMejorar = document.getElementById('smMejorar');
                ulMejorar.innerHTML = '';
                (data.puntos_mejorar || []).forEach(p => {
                    ulMejorar.innerHTML +=
                        `<li style="background:#fff7ed; border-radius:6px;
                          padding:8px 12px; font-size:13px; color:#7c2d12;">${p}</li>`;
                });

                const btn = document.getElementById('smBtnPostular');
                const textos = {
                    verde: 'Postularme ahora',
                    amarillo: 'Postularme de todas formas',
                    rojo: 'Ver como mejorar mi perfil',
                };
                btn.textContent = textos[nivel] || 'Ver mas';
                btn.href = nivel === 'rojo' ?
                    `${BASE_URL}egresado/perfil` :
                    `${BASE_URL}egresado/postulacion/${idOferta}`;
                btn.style.background = color.bg;
                btn.style.color = '#fff';

                document.getElementById('smCargando').style.display = 'none';
                document.getElementById('smResultado').style.display = 'block';
            }

            function cerrarSemaforo() {
                document.getElementById('semaforoBackdrop').style.display = 'none';
                document.body.style.overflow = '';
            }

            document.getElementById('semaforoBackdrop')
                .addEventListener('click', function(e) {
                    if (e.target === this) cerrarSemaforo();
                });

            document.addEventListener('keydown', e => {
                if (e.key === 'Escape') cerrarSemaforo();
            });
            </script>

            <script>
            (function () {
                const feed      = document.querySelector('.feed');
                const btnCargar = document.getElementById('btnCargarMas');

                if (!btnCargar) return;

                function ultimoCursor() {
                    const tarjetas = feed.querySelectorAll('.card[data-id]');
                    if (!tarjetas.length) return null;
                    const ultima = tarjetas[tarjetas.length - 1];
                    return {
                        id:    ultima.dataset.id,
                        fecha: ultima.dataset.fecha,
                    };
                }

                function formatearFecha(fechaStr) {
                    const meses = ['Ene','Feb','Mar','Abr','May','Jun','Jul','Ago','Sep','Oct','Nov','Dic'];
                    const d = new Date(fechaStr);
                    return d.getDate() + ' ' + meses[d.getMonth()] + ' ' + d.getFullYear();
                }

                function construirTarjeta(o) {
                    const chips = [
                        o.ubicacion ? `<span style="background:#e8e8d8;border-radius:20px;padding:3px 10px;font-size:12px;">📍 ${o.ubicacion}</span>` : '',
                        o.modalidad  ? `<span style="background:#e8e8d8;border-radius:20px;padding:3px 10px;font-size:12px;">💼 ${o.modalidad}</span>`  : '',
                        o.salario    ? `<span style="background:#e8e8d8;border-radius:20px;padding:3px 10px;font-size:12px;">💰 ${o.salario}</span>`    : '',
                    ].join('');

                    return `
                    <div class="card" data-id="${o.id_oferta}" data-fecha="${o.fecha_publicacion}">
                        <div class="card-header" style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
                            <div class="status-dot">${o.foto_empresa
                                ? `<img src="${BASE_URL}uploads/fotos/${o.foto_empresa}" alt="${(o.nombre_e ?? '').replace(/"/g,'&quot;')}">`
                                : `${(o.nombre_e ?? '?').charAt(0).toUpperCase()}`
                            }</div>
                            <span style="font-size:12px;color:#888;">${formatearFecha(o.fecha_publicacion)}</span>
                        </div>
                        <p style="font-size:12px;color:#888;font-weight:600;text-transform:uppercase;letter-spacing:0.5px;margin-bottom:4px;">${o.nombre_e ?? ''}</p>
                        <h2 style="font-size:16px;font-weight:700;margin-bottom:6px;">${o.titulo}</h2>
                        <div style="display:flex;flex-wrap:wrap;gap:6px;margin-bottom:10px;">${chips}</div>
                        <p style="font-size:13px;color:#555;line-height:1.5;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">${o.descripcion}</p>
                        <div class="action-buttons" style="margin-top:12px;">
                            <a href="${BASE_URL}egresado/detalle_oferta/${o.id_oferta}" class="btn">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                                </svg>
                                Aplicar
                            </a>
                            <button class="btn btn-semaforo" onclick="abrirSemaforo(${o.id_oferta}, '${o.titulo.replace(/'/g,"\\'")}')">
                                Verificar compatibilidad
                            </button>
                            <button class="btn btn-share" onclick="compartirOferta(${o.id_oferta})" title="Compartir oferta">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/>
                                    <line x1="8.59" y1="13.51" x2="15.42" y2="17.49"/>
                                    <line x1="15.41" y1="6.51" x2="8.59" y2="10.49"/>
                                </svg>
                            </button>
                        </div>
                    </div>`;
                }

                btnCargar.addEventListener('click', function () {
                    const cursor = ultimoCursor();
                    if (!cursor) return;

                    btnCargar.disabled = true;
                    btnCargar.textContent = 'Cargando...';

                    const datos = new URLSearchParams({
                        cursor_fecha: cursor.fecha,
                        cursor_id:    cursor.id,
                    });

                    fetch(`${BASE_URL}egresado/feed/cargar-mas`, {
                        method:  'POST',
                        headers: { 'Content-Type': 'application/x-www-form-urlencoded', 'X-Requested-With': 'XMLHttpRequest' },
                        body:    datos.toString(),
                    })
                    .then(r => r.json())
                    .then(data => {
                        (data.ofertas || []).forEach(o => {
                            btnCargar.insertAdjacentHTML('beforebegin', construirTarjeta(o));
                        });

                        if (data.hay_mas) {
                            btnCargar.disabled    = false;
                            btnCargar.textContent = 'Cargar más';
                        } else {
                            btnCargar.replaceWith(Object.assign(document.createElement('p'), {
                                className:   'feed-fin',
                                textContent: 'Has visto todas las ofertas disponibles.',
                            }));
                        }
                    })
                    .catch(() => {
                        btnCargar.disabled    = false;
                        btnCargar.textContent = 'Cargar más';
                    });
                });
            })();
            </script>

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

            <script>
            // ── Compartir oferta ──
            function compartirOferta(id) {
                const url = BASE_URL + 'oferta/' + id;
                if (navigator.share) {
                    navigator.share({ title: 'Oferta de empleo — Primer Impulso', url: url })
                        .catch(() => {}); // El usuario canceló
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

            <script>
            // ══════════════════════════════════════════════════════
            // Sistema de notificaciones — campana + polling
            // ══════════════════════════════════════════════════════
            (function () {
                const POLL_MS = 30000; // 30 segundos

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
                    var badge = document.getElementById('notifBadge');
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
                        var url       = n.url_destino ? BASE_URL + n.url_destino : '#';
                        var noLeida   = parseInt(n.leida) === 0 ? ' no-leida' : '';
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