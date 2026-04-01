<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Detalle de Oferta</title>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
  * { margin: 0; padding: 0; box-sizing: border-box; }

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
  }

  .logo {
    width: 64px;
    height: 64px;
    flex-shrink: 0;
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
    box-shadow: 0 2px 8px rgba(0,0,0,0.15);
  }

  .search-bar svg {
    color: #000000;
    flex-shrink: 0;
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
    background: #ebebeb;
    border-radius: 50%;
    flex-shrink: 0;
  }

  .back-button {
    background: #f5d832;
    border: none;
    border-radius: 50px;
    padding: 8px 16px;
    font-family: 'Outfit', sans-serif;
    font-weight: 600;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 8px;
    margin-right: 16px;
  }

  .content {
    max-width: 800px;
    margin: 32px auto;
    padding: 0 16px;
  }

  .detail-card {
    background: #f0f0e8;
    border-radius: 12px;
    padding: 32px;
    box-shadow: 0 4px 16px rgba(0,0,0,0.1);
  }

  .detail-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 24px;
  }

  .status-badge {
    padding: 8px 16px;
    border-radius: 50px;
    font-weight: 600;
    font-size: 14px;
  }

  .status-activa { background: #22c55e; color: white; }
  .status-pronto { background: #f97316; color: white; }
  .status-cerrada { background: #c0392b; color: white; }

  .detail-title {
    font-size: 32px;
    font-weight: 700;
    color: #1a1a1a;
    margin-bottom: 16px;
  }

  .company-info {
    display: flex;
    align-items: center;
    gap: 16px;
    margin-bottom: 24px;
    padding: 16px;
    background: rgba(0,0,0,0.03);
    border-radius: 8px;
  }

  .company-logo {
    width: 64px;
    height: 64px;
    background: #ddd;
    border-radius: 12px;
  }

  .company-name {
    font-size: 18px;
    font-weight: 600;
    color: #333;
  }

  .company-location {
    display: flex;
    align-items: center;
    gap: 4px;
    color: #666;
    font-size: 14px;
  }

  .section-title {
    font-size: 20px;
    font-weight: 600;
    color: #1a1a1a;
    margin: 24px 0 16px;
  }

  .description {
    font-size: 16px;
    line-height: 1.6;
    color: #444;
    margin-bottom: 24px;
  }

  .requirements-list {
    list-style: none;
    margin-bottom: 24px;
  }

  .requirements-list li {
    padding: 8px 0 8px 24px;
    position: relative;
  }

  .requirements-list li::before {
    content: "✓";
    color: #13BD92;
    font-weight: bold;
    position: absolute;
    left: 0;
  }

  .job-details-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 16px;
    margin: 24px 0;
    padding: 20px;
    background: rgba(245, 216, 50, 0.1);
    border-radius: 8px;
  }

  .detail-item {
    display: flex;
    flex-direction: column;
    gap: 4px;
  }

  .detail-label {
    font-size: 12px;
    color: #666;
    text-transform: uppercase;
    letter-spacing: 0.5px;
  }

  .detail-value {
    font-size: 16px;
    font-weight: 600;
    color: #1a1a1a;
  }

  .action-buttons {
    display: flex;
    gap: 16px;
    margin-top: 32px;
    padding-top: 24px;
    border-top: 2px solid rgba(0,0,0,0.1);
  }

  .btn {
    flex: 1;
    padding: 14px 24px;
    border-radius: 8px;
    border: none;
    background: #f5d832;
    color: #1a1a1a;
    font-family: 'Outfit', sans-serif;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    transition: all 0.2s;
    text-decoration: none;
  }

  .btn-primary {
    background: linear-gradient(135deg, #13BD92, #2a5bd4);
    color: white;
  }

  .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(19, 189, 146, 0.3); }
  .btn-secondary {
    background: transparent;
    border: 2px solid #f5d832;
  }
  .btn-secondary:hover { background: #f5d832; }

  .btn:active { transform: translateY(0); }
</style>
</head>
<body>

<nav class="navbar">
  <div style="display: flex; align-items: center;">
    <a href="aterrizaje" class="back-button">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
        <polyline points="15 18 9 12 15 6"/>
      </svg>
      Volver
    </a>
  </div>
  
  <div class="search-bar">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#b8a200" stroke-width="2.5">
      <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
    </svg>
    <input type="text" placeholder="Buscar ofertas...">
  </div>

  <div class="avatar"></div>
</nav>

<div class="content">
  <div class="detail-card">
    <div class="detail-header">
      <span class="status-badge status-activa">Activa</span>
      <span>Publicada: 15 Mar 2026</span>
    </div>

    <h1 class="detail-title">Técnico Especializado en XYZ</h1>

    <div class="company-info">
      <div class="company-logo"></div>
      <div>
        <div class="company-name">Empresa Tecnológica XYZ S.A.</div>
        <div class="company-location">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor">
            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
            <circle cx="12" cy="10" r="3"/>
          </svg>
          Madrid, España
        </div>
      </div>
    </div>

    <div class="job-details-grid">
      <div class="detail-item">
        <span class="detail-label">Jornada</span>
        <span class="detail-value">Completa</span>
      </div>
      <div class="detail-item">
        <span class="detail-label">Salario</span>
        <span class="detail-value">28.000€ - 32.000€</span>
      </div>
      <div class="detail-item">
        <span class="detail-label">Experiencia</span>
        <span class="detail-value">2-3 años</span>
      </div>
      <div class="detail-item">
        <span class="detail-label">Modalidad</span>
        <span class="detail-value">Híbrido</span>
      </div>
    </div>

    <h2 class="section-title">Descripción del puesto</h2>
    <p class="description">
      Buscamos un técnico especializado para unirse a nuestro equipo de desarrollo. 
      Textotextotextotextotextotextotextotextotextotextotextotextotextotexto.
      Textotextotextotextotextotextotextotextotextotextotextotextotextotexto.
    </p>

    <h2 class="section-title">Requisitos</h2>
    <ul class="requirements-list">
      <li>Titulación en FP Superior o Grado en Informática</li>
      <li>Experiencia mínima de 2 años en puesto similar</li>
      <li>Conocimientos en PHP, MySQL y JavaScript</li>
      <li>Capacidad de trabajo en equipo</li>
      <li>Nivel de inglés intermedio (B1)</li>
    </ul>

    <h2 class="section-title">Beneficios</h2>
    <ul class="requirements-list">
      <li>Horario flexible</li>
      <li>Teletrabajo 2 días a la semana</li>
      <li>Formación continua</li>
      <li>28 días laborables de vacaciones</li>
    </ul>

    <div class="action-buttons">
      <a href="postulacion" class="btn btn-primary">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
          <polyline points="20 6 9 17 4 12"/>
        </svg>
        Aplicar a esta oferta
      </a>
      <button class="btn btn-secondary" onclick="window.history.back()">
        Cancelar
      </button>
    </div>
  </div>
</div>

</body>
</html>