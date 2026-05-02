<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplicar — <?= esc($oferta['titulo'] ?? 'Oferta') ?></title>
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

    /* ── LAYOUT ── */
    .page {
        max-width: 720px;
        margin: 36px auto;
        padding: 0 16px 60px;
    }

    /* ── CARD OFERTA (resumen) ── */
    .oferta-banner {
        background: linear-gradient(135deg, #13BD92 0%, #2a5bd4 100%);
        border-radius: 12px;
        padding: 20px 24px;
        margin-bottom: 24px;
        color: white;
    }

    .oferta-banner h2 {
        font-size: 20px;
        font-weight: 700;
        margin-bottom: 6px;
    }

    .oferta-banner p {
        font-size: 14px;
        opacity: 0.85;
    }

    /* ── CARD FORMULARIO ── */
    .apply-card {
        background: #f0f0e8;
        border-radius: 16px;
        padding: 36px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    }

    /* ── SECCIÓN DIVIDER ── */
    .section-divider {
        display: flex;
        align-items: center;
        gap: 12px;
        margin: 8px 0 22px;
    }

    .section-divider span {
        font-size: 11px;
        font-weight: 700;
        color: #888;
        text-transform: uppercase;
        letter-spacing: 1px;
        white-space: nowrap;
    }

    .section-divider::before,
    .section-divider::after {
        content: '';
        flex: 1;
        height: 1px;
        background: rgba(0, 0, 0, 0.1);
    }

    /* ── FORM GROUPS ── */
    .form-row {
        display: flex;
        gap: 20px;
        flex-wrap: wrap;
        margin-bottom: 22px;
    }

    .form-group {
        display: flex;
        flex-direction: column;
        gap: 6px;
        flex: 1;
        min-width: 200px;
        margin-bottom: 22px;
    }

    .form-group label {
        font-size: 13px;
        font-weight: 600;
        color: #444;
    }

    .form-group input,
    .form-group textarea {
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

    .form-group input:focus,
    .form-group textarea:focus {
        border-color: #f5d832;
        box-shadow: 0 0 0 3px rgba(245, 216, 50, 0.2);
    }

    .form-group textarea {
        min-height: 130px;
        resize: vertical;
    }

    /* Readonly */
    .form-group input[readonly] {
        background: rgba(0, 0, 0, 0.04);
        color: #666;
        cursor: not-allowed;
        border-color: #e0e0e0;
    }

    /* ── CV ACTUAL ── */
    .cv-current {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 14px 16px;
        background: rgba(19, 189, 146, 0.08);
        border: 1.5px solid #13BD92;
        border-radius: 10px;
        margin-bottom: 14px;
    }

    .cv-current-icon {
        width: 40px;
        height: 40px;
        border-radius: 8px;
        background: rgba(19, 189, 146, 0.15);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .cv-current-info {
        flex: 1;
    }

    .cv-current-name {
        font-size: 14px;
        font-weight: 600;
        color: #0e8a6a;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .cv-current-sub {
        font-size: 12px;
        color: #888;
        margin-top: 2px;
    }

    .cv-download-btn {
        display: flex;
        align-items: center;
        gap: 6px;
        padding: 8px 14px;
        background: #13BD92;
        color: white;
        border: none;
        border-radius: 8px;
        font-family: 'Outfit', sans-serif;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        flex-shrink: 0;
        transition: background 0.2s;
    }

    .cv-download-btn:hover {
        background: #0fa57e;
    }

    /* ── DROP ZONE ── */
    .cv-drop {
        border: 2px dashed #bbb;
        border-radius: 10px;
        padding: 24px 20px;
        text-align: center;
        cursor: pointer;
        background: #fff;
        transition: border-color 0.2s, background 0.2s;
        color: #777;
        font-size: 14px;
    }

    .cv-drop:hover,
    .cv-drop.dragover {
        border-color: #f5d832;
        background: rgba(245, 216, 50, 0.06);
        color: #555;
    }

    .cv-drop svg {
        margin-bottom: 8px;
    }

    .cv-selected {
        margin-top: 8px;
        font-size: 13px;
        font-weight: 600;
        color: #13BD92;
    }

    /* ── PRIVACIDAD ── */
    .privacy-note {
        display: flex;
        align-items: flex-start;
        gap: 8px;
        background: rgba(42, 91, 212, 0.07);
        border-left: 3px solid #2a5bd4;
        border-radius: 0 6px 6px 0;
        padding: 10px 14px;
        margin-top: 10px;
        font-size: 12px;
        color: #2a5bd4;
        line-height: 1.5;
    }

    /* ── BOTÓN ── */
    .btn-submit {
        width: 100%;
        margin-top: 10px;
        padding: 14px;
        border: none;
        border-radius: 10px;
        background: linear-gradient(135deg, #13BD92, #2a5bd4);
        color: white;
        font-family: 'Outfit', sans-serif;
        font-size: 16px;
        font-weight: 700;
        cursor: pointer;
        transition: transform 0.15s, box-shadow 0.15s;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
    }

    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 18px rgba(19, 189, 146, 0.35);
    }

    .btn-submit:active {
        transform: translateY(0);
    }

    /* Flash */
    .flash-error {
        background: rgba(192, 57, 43, 0.12);
        color: #c0392b;
        padding: 12px 16px;
        border-radius: 8px;
        margin-bottom: 20px;
        font-weight: 600;
    }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar">
        <a href="<?= base_url('egresado/aterrizaje') ?>" class="nav-back">
            ← Volver
        </a>
        <span class="nav-title">Aplicar a oferta</span>
    </nav>

    <div class="page">

        <?php if ($error = session()->getFlashdata('error')): ?>
        <div class="flash-error"><?= esc($error) ?></div>
        <?php endif; ?>

        <!-- Banner con info de la oferta -->
        <div class="oferta-banner">
            <h2><?= esc($oferta['titulo'] ?? '—') ?></h2>
            <p>
                <?= esc($oferta['ubicacion'] ?? '') ?>
                <?php if (!empty($oferta['jornada'])): ?>
                · <?= esc($oferta['jornada']) ?>
                <?php endif; ?>
                <?php if (!empty($oferta['modalidad'])): ?>
                · <?= esc($oferta['modalidad']) ?>
                <?php endif; ?>
                <?php if (!empty($oferta['salario'])): ?>
                · <?= esc($oferta['salario']) ?>
                <?php endif; ?>
            </p>
        </div>

        <!-- Formulario -->
        <div class="apply-card">

            <form action="<?= base_url('egresado/guardar_postulacion') ?>" method="POST" enctype="multipart/form-data"
                id="applyForm">
                <?= csrf_field() ?>

                <input type="hidden" name="oferta_id_oferta" value="<?= esc($oferta['id_oferta'] ?? '') ?>">
                <input type="file" name="cv_nuevo" id="cvHidden" style="display:none" accept=".pdf,.doc,.docx">

                <div class="section-divider"><span>Tus datos</span></div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Nombre(s)</label>
                        <input type="text" value="<?= esc($usuario['nombre_u'] ?? '') ?>" readonly>
                    </div>
                    <div class="form-group">
                        <label>Apellidos</label>
                        <input type="text"
                            value="<?= esc(trim(($usuario['apellido_pa'] ?? '') . ' ' . ($usuario['apellido_ma'] ?? ''))) ?>"
                            readonly>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Correo electrónico</label>
                        <input type="email" value="<?= esc($usuario['correo'] ?? '') ?>" readonly>
                    </div>
                    <div class="form-group">
                        <label>Teléfono</label>
                        <input type="tel" value="<?= esc($usuario['telefono_u'] ?? '') ?>" readonly>
                    </div>
                </div>

                <!-- ── CV ── -->
                <div class="section-divider"><span>Currículum vitae</span></div>

                <?php if (!empty($egresado['cv'])): ?>
                <!-- CV existente -->
                <div class="cv-current">
                    <div class="cv-current-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#13BD92" stroke-width="2.2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12
                                     a2 2 0 0 0 2-2V8z" />
                            <polyline points="14 2 14 8 20 8" />
                        </svg>
                    </div>
                    <div class="cv-current-info">
                        <div class="cv-current-name"><?= esc($egresado['cv']) ?></div>
                        <div class="cv-current-sub">CV guardado en tu perfil</div>
                    </div>
                    <a href="<?= base_url('egresado/descargar-cv') ?>" class="cv-download-btn" target="_blank">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                            <polyline points="7 10 12 15 17 10" />
                            <line x1="12" y1="15" x2="12" y2="3" />
                        </svg>
                        Ver CV
                    </a>
                </div>
                <?php endif; ?>

                <!-- Drop zone para nuevo CV (opcional si ya tiene uno) -->
                <div class="cv-drop" id="cvDrop" onclick="document.getElementById('cvInput').click()"
                    ondragover="event.preventDefault(); this.classList.add('dragover')"
                    ondragleave="this.classList.remove('dragover')" ondrop="handleDrop(event)">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                        <polyline points="17 8 12 3 7 8" />
                        <line x1="12" y1="3" x2="12" y2="15" />
                    </svg>
                    <div>
                        <?= !empty($egresado['cv'])
                        ? 'Subir otro CV (reemplazará el de tu postulación)'
                        : 'Haz clic o arrastra tu CV aquí' ?>
                    </div>
                    <div class="cv-selected" id="cvSelected"></div>
                </div>
                <input type="file" id="cvInput" accept=".pdf,.doc,.docx" style="display:none">

                <div class="privacy-note">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                        stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0; margin-top:1px;">
                        <circle cx="12" cy="12" r="10" />
                        <line x1="12" y1="8" x2="12" y2="12" />
                        <line x1="12" y1="16" x2="12.01" y2="16" />
                    </svg>
                    Si no subes un CV nuevo, se usará el guardado en tu perfil.
                </div>

                <!-- ── Carta de presentación ── -->
                <div class="section-divider" style="margin-top:28px;">
                    <span>Carta de presentación</span>
                </div>

                <div class="form-group">
                    <label>
                        ¿Por qué eres el candidato ideal?
                        <span style="font-weight:400; color:#aaa;">(opcional)</span>
                    </label>
                    <textarea name="carta_presentacion" placeholder="Cuéntale a la empresa tus motivaciones...">
                </textarea>
                </div>

                <!-- BOTÓN -->
                <button type="submit" class="btn-submit">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                        stroke-linecap="round" stroke-linejoin="round">
                        <line x1="22" y1="2" x2="11" y2="13" />
                        <polygon points="22 2 15 22 11 13 2 9 22 2" />
                    </svg>
                    Enviar postulación
                </button>

            </form>
        </div>
    </div>

    <script>
    // CV input visible
    document.getElementById('cvInput').addEventListener('change', function() {
        mostrarCV(this.files[0]);
        transferir(this, document.getElementById('cvHidden'));
    });

    function handleDrop(e) {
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

    function transferir(origen, destino) {
        if (!origen.files[0]) return;
        const dt = new DataTransfer();
        dt.items.add(origen.files[0]);
        destino.files = dt.files;
    }
    </script>

</body>

</html>