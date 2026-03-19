<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Aplicar a Oferta</title>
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
  }

  .content {
    max-width: 600px;
    margin: 32px auto;
    padding: 0 16px;
  }

  .apply-card {
    background: #f0f0e8;
    border-radius: 12px;
    padding: 32px;
    box-shadow: 0 4px 16px rgba(0,0,0,0.1);
  }

  .apply-title {
    font-size: 28px;
    font-weight: 700;
    color: #1a1a1a;
    margin-bottom: 24px;
  }

  .form-group {
    margin-bottom: 20px;
  }

  .form-label {
    display: block;
    font-weight: 600;
    margin-bottom: 8px;
    color: #333;
  }

  .form-input, .form-textarea, .form-select {
    width: 100%;
    padding: 12px;
    border: 2px solid #ddd;
    border-radius: 8px;
    font-family: 'Outfit', sans-serif;
    font-size: 16px;
    transition: border-color 0.2s;
  }

  .form-input:focus, .form-textarea:focus, .form-select:focus {
    outline: none;
    border-color: #f5d832;
  }

  .form-textarea {
    min-height: 120px;
    resize: vertical;
  }

  .file-upload {
    border: 2px dashed #ddd;
    border-radius: 8px;
    padding: 32px;
    text-align: center;
    cursor: pointer;
    transition: border-color 0.2s;
  }

  .file-upload:hover {
    border-color: #f5d832;
  }

  .file-upload svg {
    margin-bottom: 8px;
  }

  .submit-btn {
    width: 100%;
    padding: 16px;
    background: linear-gradient(135deg, #13BD92, #2a5bd4);
    color: white;
    border: none;
    border-radius: 8px;
    font-family: 'Outfit', sans-serif;
    font-size: 18px;
    font-weight: 600;
    cursor: pointer;
    transition: transform 0.2s;
  }

  .submit-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(19, 189, 146, 0.3);
  }

  .back-link {
    display: inline-block;
    margin-top: 16px;
    color: #666;
    text-decoration: none;
  }

  .back-link:hover {
    color: #13BD92;
  }
</style>
</head>
<body>

<nav class="navbar">
  <a href="aterrizaje" style="color: white; text-decoration: none; font-weight: 600;">
    ← Volver a ofertas
  </a>
  <div class="avatar"></div>
</nav>

<div class="content">
  <div class="apply-card">
    <h1 class="apply-title">Aplicar a: Técnico en XYZ</h1>

    <form action="index.php?controller=Ofertas&action=enviarAplicacion" method="POST" enctype="multipart/form-data">
      <input type="hidden" name="oferta_id" value="1">

      <div class="form-group">
        <label class="form-label">Nombre completo *</label>
        <input type="text" name="nombre" class="form-input" required>
      </div>

      <div class="form-group">
        <label class="form-label">Email *</label>
        <input type="email" name="email" class="form-input" required>
      </div>

      <div class="form-group">
        <label class="form-label">Teléfono</label>
        <input type="tel" name="telefono" class="form-input">
      </div>

      <div class="form-group">
        <label class="form-label">CV (PDF, DOC, DOCX) *</label>
        <div class="file-upload" onclick="document.getElementById('cv').click()">
          <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#666" stroke-width="2">
            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
            <polyline points="17 8 12 3 7 8"/>
            <line x1="12" y1="3" x2="12" y2="15"/>
          </svg>
          <p>Haz clic para subir tu CV</p>
        </div>
        <input type="file" name="cv" id="cv" style="display: none;" accept=".pdf,.doc,.docx" required>
      </div>

      <div class="form-group">
        <label class="form-label">Carta de presentación</label>
        <textarea name="carta_presentacion" class="form-textarea" placeholder="Cuéntanos por qué eres el candidato ideal..."></textarea>
      </div>

      <div class="form-group">
        <label class="form-label">¿Cómo te enteraste de esta oferta?</label>
        <select name="fuente" class="form-select">
          <option value="linkedin">LinkedIn</option>
          <option value="infojobs">InfoJobs</option>
          <option value="recomendacion">Recomendación</option>
          <option value="web">Web de la empresa</option>
          <option value="otro">Otro</option>
        </select>
      </div>

      <button type="submit" class="submit-btn">
        Enviar aplicación
      </button>
    </form>

    <a href="javascript:history.back()" class="back-link">← Cancelar y volver</a>
  </div>
</div>

</body>
</html>