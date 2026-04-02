<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Crear cuenta</title>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
  * { margin: 0; padding: 0; box-sizing: border-box; }

  body {
    font-family: 'Outfit', sans-serif;
    min-height: 100vh;
    background: linear-gradient(135deg, #ffffff 0%, #ffec5d 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 40px 16px;
  }

  .register-box {
    width: 100%;
    max-width: 520px;
    background: rgba(0,0,0,0.55);
    border-radius: 14px;
    padding: 40px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.35);
  }

  .register-box h2 {
    color: #fff;
    text-align: center;
    font-size: 26px;
    font-weight: 700;
    margin-bottom: 32px;
  }

  /* ── Flash ── */
  .flash-error {
    background: rgba(192,57,43,0.75);
    color: #fff;
    padding: 10px 14px;
    border-radius: 8px;
    margin-bottom: 22px;
    font-size: 14px;
    line-height: 1.5;
  }

  /* ── Campos ── */
  .row { display: flex; gap: 16px; }

  .field {
    position: relative;
    margin-bottom: 28px;
    flex: 1;
  }

  .field input,
  .field select {
    width: 100%;
    padding: 10px 0;
    font-size: 16px;
    font-family: 'Outfit', sans-serif;
    color: #fff;
    background: transparent;
    border: none;
    border-bottom: 1px solid rgba(255,255,255,0.6);
    outline: none;
    transition: border-color 0.3s;
  }

  .field input:focus,
  .field select:focus { border-bottom-color: #f5d832; }

  .field select option { background: #2a2a2a; color: #fff; }

  .field label {
    position: absolute;
    top: 10px;
    left: 0;
    font-size: 15px;
    color: rgba(255,255,255,0.75);
    pointer-events: none;
    transition: 0.3s;
  }

  .field input:focus ~ label,
  .field input:valid ~ label {
    top: -16px;
    font-size: 11px;
    color: #f5d832;
  }

  /* Label siempre flotante para selects */
  .field.select-field label {
    top: -16px;
    font-size: 11px;
    color: #f5d832;
  }

  /* ── Separador de sección ── */
  .section-divider {
    display: flex;
    align-items: center;
    gap: 12px;
    margin: 4px 0 24px;
  }

  .section-divider span {
    font-size: 12px;
    font-weight: 600;
    color: #f5d832;
    text-transform: uppercase;
    letter-spacing: 1px;
    white-space: nowrap;
  }

  .section-divider::before,
  .section-divider::after {
    content: '';
    flex: 1;
    height: 1px;
    background: rgba(245,216,50,0.35);
  }

  /* ── Campos extra (ocultos por defecto) ── */
  .extra-fields { display: none; animation: fadeIn 0.3s ease; }
  .extra-fields.visible { display: block; }

  @keyframes fadeIn {
    from { opacity: 0; transform: translateY(-8px); }
    to   { opacity: 1; transform: translateY(0); }
  }

  /* ── Botón ── */
  .btn-submit {
    width: 100%;
    margin-top: 8px;
    padding: 13px;
    background: transparent;
    border: 2px solid #f5d832;
    color: #f5d832;
    font-family: 'Outfit', sans-serif;
    font-size: 15px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 2px;
    border-radius: 8px;
    cursor: pointer;
    transition: background 0.25s, color 0.25s, box-shadow 0.25s;
  }

  .btn-submit:hover {
    background: #f5d832;
    color: #1a1a1a;
    box-shadow: 0 0 18px rgba(245,216,50,0.5);
  }

  .login-link {
    text-align: center;
    margin-top: 22px;
    color: rgba(255,255,255,0.65);
    font-size: 14px;
  }

  .login-link a { color: #f5d832; font-weight: 600; text-decoration: none; }
  .login-link a:hover { text-decoration: underline; }
</style>
</head>
<body>

<div class="register-box">
  <h2>Crear cuenta</h2>

  <?php if (session()->getFlashdata('error')): ?>
    <div class="flash-error"><?= session()->getFlashdata('error') ?></div>
  <?php endif; ?>

  <form method="POST" action="<?= base_url('registro/guardar') ?>" id="registerForm">
    <?= csrf_field() ?>

    <!-- ── Datos generales ── -->
    <div class="row">
      <div class="field">
        <input type="text" name="nombre_u"
               value="<?= old('nombre_u') ?>" required>
        <label>Nombre</label>
      </div>
      <div class="field">
        <input type="text" name="apellido_pa"
               value="<?= old('apellido_pa') ?>" required>
        <label>Apellido paterno</label>
      </div>
    </div>

    <div class="field">
      <input type="text" name="apellido_ma"
             value="<?= old('apellido_ma') ?>" required>
      <label>Apellido materno</label>
    </div>

    <div class="field">
      <input type="tel" name="telefono_u"
             value="<?= old('telefono_u') ?>">
      <label>Teléfono</label>
    </div>

    <div class="field">
      <input type="email" name="correo"
             value="<?= old('correo') ?>" required>
      <label>Correo electrónico</label>
    </div>

    <div class="field">
      <input type="password" name="passwork" id="passwork" required>
      <label>Contraseña</label>
    </div>

    <div class="field">
      <input type="password" name="passwork_confirm" id="passwork_confirm" required>
      <label>Confirmar contraseña</label>
    </div>

    <!-- ── Tipo de usuario ── -->
    <div class="field select-field">
      <label>Tipo de usuario</label>
      <select name="tipo_usuario" id="tipoUsuario" required
              onchange="mostrarCampos(this.value)">
        <option value="">-- Selecciona --</option>
        <option value="Egresado" <?= old('tipo_usuario') === 'Egresado' ? 'selected' : '' ?>>Egresado</option>
        <option value="Empresa"  <?= old('tipo_usuario') === 'Empresa'  ? 'selected' : '' ?>>Empresa</option>
      </select>
    </div>

    <!-- ═══════════════════════════════
         CAMPOS EXTRA — EGRESADO
    ════════════════════════════════ -->
    <div class="extra-fields" id="camposEgresado">
      <div class="section-divider"><span>Datos de egresado</span></div>

      <div class="field">
        <input type="text" name="universidad"
               value="<?= old('universidad') ?>">
        <label>Universidad</label>
      </div>

      <div class="row">
        <div class="field">
          <input type="number" name="anio_egreso"
                 min="1970" max="<?= date('Y') ?>"
                 value="<?= old('anio_egreso') ?>">
          <label>Año de egreso</label>
        </div>

        <div class="field select-field">
          <label>Carrera</label>
          <select name="carrera_id_carrera">
            <option value="">-- Carrera --</option>
            <?php foreach ($carreras as $c): ?>
              <option value="<?= $c['id_carrera'] ?>"
                      <?= old('carrera_id_carrera') == $c['id_carrera'] ? 'selected' : '' ?>>
                <?= esc($c['nombre']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>
    </div>

    <!-- ═══════════════════════════════
         CAMPOS EXTRA — EMPRESA
    ════════════════════════════════ -->
    <div class="extra-fields" id="camposEmpresa">
      <div class="section-divider"><span>Datos de empresa</span></div>

      <div class="field">
        <input type="text" name="nombre_e"
               value="<?= old('nombre_e') ?>">
        <label>Nombre de la empresa</label>
      </div>

      <div class="field">
        <input type="text" name="descripcion"
               value="<?= old('descripcion') ?>">
        <label>Descripción</label>
      </div>

      <div class="row">
        <div class="field">
          <input type="url" name="sitio_web"
                 value="<?= old('sitio_web') ?>"
                 placeholder=" ">
          <label>Sitio web</label>
        </div>
        <div class="field">
          <input type="tel" name="telefono_empresa"
                 value="<?= old('telefono_empresa') ?>">
          <label>Teléfono empresa</label>
        </div>
      </div>
    </div>

    <button type="submit" class="btn-submit">Registrarse</button>
  </form>

  <div class="login-link">
    ¿Ya tienes cuenta? <a href="<?= base_url('login') ?>">Inicia sesión</a>
  </div>
</div>

<script>
  function mostrarCampos(tipo) {
    document.getElementById('camposEgresado').classList.remove('visible');
    document.getElementById('camposEmpresa').classList.remove('visible');
    if (tipo === 'Egresado') document.getElementById('camposEgresado').classList.add('visible');
    if (tipo === 'Empresa')  document.getElementById('camposEmpresa').classList.add('visible');
  }

  // Restaurar visibilidad si la página recargó con errores (old())
  (function () {
    const tipo = document.getElementById('tipoUsuario').value;
    if (tipo) mostrarCampos(tipo);
  })();

  // Validación cliente: contraseñas coinciden
  document.getElementById('registerForm').addEventListener('submit', function (e) {
    const p1 = document.getElementById('passwork').value;
    const p2 = document.getElementById('passwork_confirm').value;
    if (p1 !== p2) {
      e.preventDefault();
      alert('Las contraseñas no coinciden.');
    }
  });
</script>

</body>
</html>