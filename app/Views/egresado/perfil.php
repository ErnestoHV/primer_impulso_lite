<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Mi Perfil</title>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
  * { margin: 0; padding: 0; box-sizing: border-box; }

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
    gap: 16px;
  }

  .nav-back {
    background: rgba(255,255,255,0.15);
    border: none;
    border-radius: 50px;
    padding: 8px 16px;
    color: white;
    font-family: 'Outfit', sans-serif;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 6px;
    text-decoration: none;
    transition: background 0.2s;
    flex-shrink: 0;
  }
  .nav-back:hover { background: rgba(255,255,255,0.28); }

  .nav-title-pill {
    flex: 1;
    display: flex;
    justify-content: center;
  }

  .nav-title-pill span {
    background: #f5d832;
    color: #1a1a1a;
    font-size: 18px;
    font-weight: 700;
    padding: 10px 60px;
    border-radius: 50px;
    letter-spacing: 0.5px;
  }

  .nav-spacer { width: 110px; flex-shrink: 0; }

  /* ── CONTENIDO ── */
  .page-content {
    max-width: 960px;
    margin: 36px auto;
    padding: 0 16px 60px;
  }

  /* ── CARD PRINCIPAL ── */
  .profile-card {
    background: #f0f0e8;
    border-radius: 16px;
    padding: 36px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.09);
    display: flex;
    gap: 40px;
    flex-wrap: wrap;
  }

  /* ── COLUMNA IZQUIERDA: foto ── */
  .photo-col {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 16px;
    flex-shrink: 0;
  }

  .avatar-circle {
    width: 200px;
    height: 200px;
    border-radius: 50%;
    background: linear-gradient(135deg, #13BD92, #2a5bd4);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 72px;
    font-weight: 700;
    color: rgba(255,255,255,0.85);
    overflow: hidden;
    border: 4px solid #f5d832;
  }

  .avatar-circle img {
    width: 100%;
    height: 100%;
    object-fit: cover;
  }

  .btn-change-photo {
    background: #f0f0e8;
    border: 2px solid #1a1a1a;
    border-radius: 8px;
    padding: 9px 22px;
    font-family: 'Outfit', sans-serif;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.2s, border-color 0.2s;
  }
  .btn-change-photo:hover { background: #f5d832; border-color: #f5d832; }

  #fotoInput { display: none; }

  /* ── COLUMNA DERECHA: formulario ── */
  .form-col { flex: 1; min-width: 280px; }

  .form-row {
    display: flex;
    gap: 20px;
    margin-bottom: 22px;
    flex-wrap: wrap;
  }

  .form-group {
    display: flex;
    flex-direction: column;
    gap: 6px;
    flex: 1;
    min-width: 180px;
  }

  .form-group label {
    font-size: 13px;
    font-weight: 600;
    color: #444;
    letter-spacing: 0.3px;
  }

  .form-group input {
    padding: 11px 14px;
    border: 2px solid #ddd;
    border-radius: 8px;
    font-family: 'Outfit', sans-serif;
    font-size: 15px;
    color: #1a1a1a;
    background: #fff;
    outline: none;
    transition: border-color 0.2s;
  }

  .form-group input:focus {
    border-color: #f5d832;
    box-shadow: 0 0 0 3px rgba(245,216,50,0.2);
  }

  /* ── CV ── */
  .cv-section-label {
    font-size: 13px;
    font-weight: 600;
    color: #444;
    margin-bottom: 8px;
    display: block;
  }

  /* CV ya subido */
  .cv-current {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 16px;
    background: rgba(19,189,146,0.08);
    border: 1.5px solid #13BD92;
    border-radius: 8px;
    margin-bottom: 12px;
  }

  .cv-current-name {
    flex: 1;
    font-size: 14px;
    font-weight: 500;
    color: #0e8a6a;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }

  /* Botón de descarga — pasa por el controlador */
  .cv-download-btn {
    display: flex;
    align-items: center;
    gap: 6px;
    padding: 7px 14px;
    background: #13BD92;
    color: #fff;
    border: none;
    border-radius: 6px;
    font-family: 'Outfit', sans-serif;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
    transition: background 0.2s;
    flex-shrink: 0;
  }
  .cv-download-btn:hover { background: #0fa57e; }

  /* Zona drag & drop */
  .cv-drop {
    border: 2px dashed #bbb;
    border-radius: 8px;
    padding: 20px;
    text-align: center;
    cursor: pointer;
    background: #fff;
    transition: border-color 0.2s, background 0.2s;
    font-size: 14px;
    color: #777;
  }
  .cv-drop:hover, .cv-drop.dragover {
    border-color: #f5d832;
    background: rgba(245,216,50,0.06);
    color: #555;
  }
  .cv-drop svg { margin-bottom: 6px; }

  .cv-selected {
    margin-top: 8px;
    font-size: 13px;
    font-weight: 600;
    color: #13BD92;
  }

  #cvInput { display: none; }

  /* Nota de privacidad */
  .privacy-note {
    display: flex;
    align-items: flex-start;
    gap: 8px;
    background: rgba(42,91,212,0.07);
    border-left: 3px solid #2a5bd4;
    border-radius: 0 6px 6px 0;
    padding: 10px 14px;
    margin-top: 10px;
    font-size: 12px;
    color: #2a5bd4;
    line-height: 1.5;
  }

  /* ── BOTONES ── */
  .action-row {
    display: flex;
    gap: 14px;
    margin-top: 28px;
    flex-wrap: wrap;
  }

  .btn {
    flex: 1;
    min-width: 120px;
    padding: 13px 20px;
    border-radius: 8px;
    border: none;
    font-family: 'Outfit', sans-serif;
    font-size: 15px;
    font-weight: 600;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    transition: transform 0.15s, box-shadow 0.15s;
  }
  .btn:hover  { transform: translateY(-2px); }
  .btn:active { transform: translateY(0); }

  .btn-primary {
    background: linear-gradient(135deg, #13BD92, #2a5bd4);
    color: #fff;
    box-shadow: 0 3px 10px rgba(19,189,146,0.25);
  }
  .btn-primary:hover { box-shadow: 0 6px 16px rgba(19,189,146,0.35); }

  .btn-danger {
    background: #fff;
    color: #c0392b;
    border: 2px solid #c0392b;
  }
  .btn-danger:hover { background: #c0392b; color: #fff; }

  /* ── FLASH ── */
  .flash {
    padding: 12px 18px;
    border-radius: 8px;
    margin-bottom: 24px;
    font-size: 14px;
    font-weight: 500;
  }
  .flash-success { background: rgba(19,189,146,0.12); border: 1.5px solid #13BD92; color: #0e8a6a; }
  .flash-error   { background: rgba(192,57,43,0.10);  border: 1.5px solid #c0392b; color: #922b21; }

  /* ── RESPONSIVE ── */
  @media (max-width: 640px) {
    .profile-card { flex-direction: column; align-items: center; padding: 24px; }
    .photo-col    { width: 100%; }
    .nav-spacer   { display: none; }
    .nav-title-pill span { padding: 10px 32px; font-size: 16px; }
  }
</style>
</head>
<body>

<!-- ══════════════ NAVBAR ══════════════ -->
<nav class="navbar">
  <a href="<?= base_url('egresado/aterrizaje') ?>" class="nav-back">
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
         stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
      <polyline points="15 18 9 12 15 6"/>
    </svg>
    Volver
  </a>
  <div class="nav-title-pill"><span>Perfil</span></div>
  <div class="nav-spacer"></div>
</nav>

<!-- ══════════════ CONTENIDO ══════════════ -->
<div class="page-content">

  <?php if (session()->getFlashdata('success')): ?>
    <div class="flash flash-success"><?= session()->getFlashdata('success') ?></div>
  <?php endif; ?>
  <?php if (session()->getFlashdata('error')): ?>
    <div class="flash flash-error"><?= session()->getFlashdata('error') ?></div>
  <?php endif; ?>

  <div class="profile-card">

    <!-- ── FOTO ─────────────────────────────────────────────────
         Las fotos SÍ viven en public/uploads/fotos/
         porque son recursos que pueden ser públicos.
    ─────────────────────────────────────────────────────────── -->
    <div class="photo-col">
      <div class="avatar-circle">
        <?php if (!empty($egresado['foto_perfil'])): ?>
          <img id="avatarImg"
               src="<?= base_url('uploads/fotos/' . esc($egresado['foto_perfil'])) ?>"
               alt="Foto de perfil">
        <?php else: ?>
          <img id="avatarImg" alt="Foto de perfil" style="display:none">
          <span id="avatarInitial">
            <?= strtoupper(mb_substr(session()->get('nombre_u') ?? '?', 0, 1)) ?>
          </span>
        <?php endif; ?>
      </div>

      <button class="btn-change-photo"
              onclick="document.getElementById('fotoInput').click()">
        Cambiar foto
      </button>
      <input type="file" id="fotoInput" accept="image/jpeg, image/png, image/webp">
    </div>

    <!-- ── FORMULARIO ── -->
    <div class="form-col">
      <form method="POST"
            action="<?= base_url('egresado/perfil/actualizar') ?>"
            enctype="multipart/form-data"
            id="profileForm">
        <?= csrf_field() ?>

        <!--
          fotoHidden y cvHidden son los inputs que realmente
          envían los archivos al servidor. Los inputs visibles
          (fotoInput / cvInput) solo sirven para la vista previa
          y el nombre mostrado; su contenido se copia aquí via JS.
        -->
        <input type="file" name="foto_perfil" id="fotoHidden" style="display:none">
        <input type="file" name="cv"           id="cvHidden"   style="display:none">

        <!-- Nombre y apellidos -->
        <div class="form-row">
          <div class="form-group">
            <label>Nombre(s)</label>
            <input type="text" name="nombre_u"
                   value="<?= esc($usuario['nombre_u'] ?? '') ?>" required>
          </div>
          <div class="form-group">
            <label>Apellidos</label>
            <input type="text" name="apellidos"
                   value="<?= esc(trim(($usuario['apellido_pa'] ?? '') . ' ' . ($usuario['apellido_ma'] ?? ''))) ?>"
                   placeholder="Paterno Materno" required>
          </div>
        </div>

        <!-- Teléfono y correo -->
        <div class="form-row">
          <div class="form-group">
            <label>Teléfono</label>
            <input type="tel" name="telefono_u"
                   value="<?= esc($usuario['telefono_u'] ?? '') ?>"
                   placeholder="+52-000-000-0000">
          </div>
          <div class="form-group">
            <label>Correo electrónico</label>
            <input type="email" name="correo"
                   value="<?= esc($usuario['correo'] ?? '') ?>" required>
          </div>
        </div>

        <!-- CV ─────────────────────────────────────────────────
             El CV vive en writable/uploads/cvs/ (fuera de public/)
             y se descarga a través del controlador, no por URL directa.
        ─────────────────────────────────────────────────────── -->
        <div>
          <span class="cv-section-label">
            CV
            <span style="font-weight:400; color:#888;">(PDF, DOC, DOCX)</span>
          </span>

          <!-- CV ya guardado -->
          <?php if (!empty($egresado['cv'])): ?>
            <div class="cv-current">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none"
                   stroke="#13BD92" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                <polyline points="14 2 14 8 20 8"/>
              </svg>
              <span class="cv-current-name"><?= esc($egresado['cv']) ?></span>

              <!--
                La descarga pasa por EgresadoController::descargarCV(),
                que verifica la sesión antes de servir el archivo.
                El archivo NO tiene una URL pública directa.
              -->
              <a href="<?= base_url('egresado/descargar-cv') ?>"
                 class="cv-download-btn">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                  <polyline points="7 10 12 15 17 10"/>
                  <line x1="12" y1="15" x2="12" y2="3"/>
                </svg>
                Descargar
              </a>
            </div>
          <?php endif; ?>

          <!-- Zona de carga de nuevo CV -->
          <div class="cv-drop" id="cvDrop"
               onclick="document.getElementById('cvInput').click()"
               ondragover="event.preventDefault(); this.classList.add('dragover')"
               ondragleave="this.classList.remove('dragover')"
               ondrop="handleCvDrop(event)">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
              <polyline points="17 8 12 3 7 8"/>
              <line x1="12" y1="3" x2="12" y2="15"/>
            </svg>
            <div>
              <?= !empty($egresado['cv'])
                    ? 'Subir nuevo CV (reemplazará el actual)'
                    : 'Haz clic o arrastra tu CV aquí' ?>
            </div>
            <div class="cv-selected" id="cvSelected"></div>
          </div>

          <input type="file" id="cvInput" accept=".pdf,.doc,.docx">

          <div class="privacy-note">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"
                 style="flex-shrink:0; margin-top:1px;">
              <circle cx="12" cy="12" r="10"/>
              <line x1="12" y1="8"  x2="12" y2="12"/>
              <line x1="12" y1="16" x2="12.01" y2="16"/>
            </svg>
            Tu CV se guarda fuera de la carpeta pública del servidor.
            Solo tú puedes descargarlo; no es accesible directamente por URL.
          </div>
        </div>

        <!-- Botones de acción -->
        <div class="action-row">
          <button type="submit" name="accion" value="actualizar" class="btn btn-primary">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                 stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
              <polyline points="20 6 9 17 4 12"/>
            </svg>
            Actualizar
          </button>

          <button type="submit" name="accion" value="borrar"
                  class="btn btn-danger"
                  onclick="return confirm('¿Seguro que deseas borrar tu cuenta? Esta acción no se puede deshacer.')">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                 stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
              <polyline points="3 6 5 6 21 6"/>
              <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/>
              <path d="M10 11v6"/><path d="M14 11v6"/>
              <path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/>
            </svg>
            Borrar cuenta
          </button>
        </div>

      </form>
    </div><!-- /form-col -->
  </div><!-- /profile-card -->
</div>

<script>
  // ── Vista previa de foto ─────────────────────────────────
  document.getElementById('fotoInput').addEventListener('change', function () {
    const file = this.files[0];
    if (!file) return;
    transferFile(this, document.getElementById('fotoHidden'));

    const reader = new FileReader();
    reader.onload = function (e) {
      const img     = document.getElementById('avatarImg');
      const initial = document.getElementById('avatarInitial');
      img.src           = e.target.result;
      img.style.display = 'block';
      if (initial) initial.style.display = 'none';
    };
    reader.readAsDataURL(file);
  });

  // ── Selección manual de CV ───────────────────────────────
  document.getElementById('cvInput').addEventListener('change', function () {
    mostrarCV(this.files[0]);
    transferFile(this, document.getElementById('cvHidden'));
  });

  // ── CV por drag & drop ───────────────────────────────────
  function handleCvDrop(e) {
    e.preventDefault();
    document.getElementById('cvDrop').classList.remove('dragover');
    const file = e.dataTransfer.files[0];
    if (!file) return;
    mostrarCV(file);
    const dt = new DataTransfer();
    dt.items.add(file);
    document.getElementById('cvHidden').files = dt.files;
  }

  function mostrarCV(file) {
    if (!file) return;
    document.getElementById('cvSelected').textContent = '✔ ' + file.name;
  }

  // Copia el archivo de un input a otro
  function transferFile(origen, destino) {
    if (!origen.files[0]) return;
    const dt = new DataTransfer();
    dt.items.add(origen.files[0]);
    destino.files = dt.files;
  }
</script>

</body>
</html>