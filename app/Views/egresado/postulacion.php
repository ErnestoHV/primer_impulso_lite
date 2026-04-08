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
}

.navbar {
  background: linear-gradient(135deg, #13BD92 0%, #2a5bd4 60%, #361e85 100%);
  padding: 14px 24px;
}

.content {
  max-width: 600px;
  margin: 32px auto;
}

.apply-card {
  background: #f0f0e8;
  border-radius: 12px;
  padding: 32px;
}

.apply-title {
  font-size: 28px;
  margin-bottom: 24px;
}

.form-group { margin-bottom: 20px; }

.form-label {
  display: block;
  margin-bottom: 8px;
  font-weight: 600;
}

.form-input, .form-textarea, .form-select {
  width: 100%;
  padding: 12px;
  border-radius: 8px;
  border: 2px solid #ddd;
}

.form-textarea { min-height: 120px; }

.file-upload {
  border: 2px dashed #ddd;
  padding: 20px;
  text-align: center;
  cursor: pointer;
}

.submit-btn {
  width: 100%;
  padding: 16px;
  background: linear-gradient(135deg, #13BD92, #2a5bd4);
  color: white;
  border: none;
  border-radius: 8px;
}
</style>
</head>

<body>

<nav class="navbar">
  <a href="<?= base_url('egresado/aterrizaje') ?>" style="color:white;">← Volver</a>
</nav>

<div class="content">
  <div class="apply-card">

    <!-- TÍTULO -->
    <h1 class="apply-title">
      Aplicar a: <?= esc($oferta['titulo'] ?? 'Oferta') ?>
    </h1>

    <form action="<?= base_url('egresado/guardar_postulacion') ?>" method="POST" enctype="multipart/form-data">

      <!-- ID -->
      <input type="hidden" name="oferta_id_oferta" value="<?= esc($oferta['id_oferta'] ?? '') ?>">

      <!-- NOMBRE -->
      <div class="form-group">
        <label class="form-label">Nombre completo *</label>
        <input type="text" name="nombre" class="form-input"
          value="<?= esc(($egresado['nombre_e'] ?? '') . ' ' . ($egresado['apellido_pa'] ?? '')) ?>">
      </div>

      <!-- EMAIL -->
      <div class="form-group">
        <label class="form-label">Email *</label>
        <input type="email" name="email" class="form-input"
          value="<?= esc($egresado['correo'] ?? '') ?>">
      </div>

      <!-- TELÉFONO -->
      <div class="form-group">
        <label class="form-label">Teléfono</label>
        <input type="text" name="telefono" class="form-input"
          value="<?= esc($egresado['telefono'] ?? '') ?>">
      </div>

      <!-- CV ACTUAL -->
      <?php if (!empty($egresado['cv'])): ?>
        <p>
          CV actual:
          <a href="<?= base_url('uploads/cv/'.$egresado['cv']) ?>" target="_blank">
            Ver CV
          </a>
        </p>
      <?php endif; ?>

      <!-- SUBIR CV -->
      <div class="form-group">
        <label class="form-label">Subir nuevo CV</label>

        <div class="file-upload" onclick="document.getElementById('cv').click()">
          <p>Haz clic para subir tu CV</p>
        </div>

        <input type="file" name="cv" id="cv" style="display:none;" accept=".pdf,.doc,.docx">
      </div>

      <!-- CARTA -->
      <div class="form-group">
        <label class="form-label">Carta</label>
        <textarea name="carta_presentacion" class="form-textarea"></textarea>
      </div>

      <!-- BOTÓN -->
      <button type="submit" class="submit-btn">
        Enviar aplicación
      </button>

    </form>

  </div>
</div>

</body>
</html>