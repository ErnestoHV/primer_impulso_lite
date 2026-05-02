<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear cuenta — Primer Impulso</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <style>
    *,
    *::before,
    *::after {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    :root {
        --card: #f0f0e8;
        --accent: #f5d832;
        --accent-dk: #d4b800;
        --text: #1a1a1a;
        --muted: #666;
        --border: rgba(0, 0, 0, 0.10);
        --blue: #2a5bd4;
        --purple: #361e85;
    }

    html {
        height: 100%;
    }

    /* ONE seamless gradient for the whole page */
    body {
        font-family: 'Outfit', sans-serif;
        min-height: 100vh;
        background: linear-gradient(135deg, #13BD92 0%, #2a5bd4 60%, #361e85 100%);
        background-attachment: fixed;
        display: flex;
        flex-direction: column;
    }

    /* Transparent header */
    .top-bar {
        padding: 16px 32px;
        display: flex;
        align-items: center;
        gap: 14px;
        flex-shrink: 0;
    }

    .logo-square {
        width: 42px;
        height: 42px;
        background: rgba(255, 255, 255, 0.18);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 1.5px solid rgba(255, 255, 255, 0.30);
        flex-shrink: 0;
    }

    .brand-name {
        font-size: 18px;
        font-weight: 700;
        color: #fff;
        letter-spacing: 0.3px;
    }

    /* Scrollable content area */
    .page-body {
        flex: 1;
        display: flex;
        justify-content: center;
        padding: 16px 16px 56px;
    }

    .register-wrapper {
        width: 100%;
        max-width: 560px;
    }

    /* Glassmorphism header block */
    .page-header {
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(255, 255, 255, 0.22);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border-radius: 16px 16px 0 0;
        padding: 28px 36px 24px;
        color: #fff;
        position: relative;
        overflow: hidden;
    }

    .page-header::before {
        content: '';
        position: absolute;
        top: -50px;
        right: -30px;
        width: 160px;
        height: 160px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.06);
        pointer-events: none;
    }

    .page-header-label {
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 2.5px;
        text-transform: uppercase;
        color: var(--accent);
        margin-bottom: 4px;
    }

    .page-header h1 {
        font-size: 26px;
        font-weight: 800;
        line-height: 1.2;
    }

    .page-header p {
        font-size: 14px;
        color: rgba(255, 255, 255, 0.68);
        margin-top: 5px;
    }

    /* Cream form card */
    .register-card {
        background: var(--card);
        border-radius: 0 0 16px 16px;
        padding: 32px 36px 40px;
        box-shadow: 0 24px 64px rgba(0, 0, 0, 0.28);
    }

    .flash-error {
        background: rgba(192, 57, 43, 0.10);
        border: 1.5px solid rgba(192, 57, 43, 0.28);
        color: #c0392b;
        border-radius: 8px;
        padding: 12px 16px;
        font-size: 14px;
        line-height: 1.5;
        margin-bottom: 24px;
        font-weight: 500;
    }

    /* Section divider */
    .section-divider {
        display: flex;
        align-items: center;
        gap: 12px;
        margin: 28px 0 20px;
    }

    .section-divider:first-of-type {
        margin-top: 0;
    }

    .section-divider::before,
    .section-divider::after {
        content: '';
        flex: 1;
        height: 1px;
        background: rgba(0, 0, 0, 0.09);
    }

    .section-divider span {
        font-size: 11px;
        font-weight: 700;
        color: #999;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        white-space: nowrap;
    }

    /* Field layout */
    .row {
        display: flex;
        gap: 14px;
    }

    .row .field-group {
        flex: 1;
        min-width: 0;
    }

    .field-group {
        margin-bottom: 18px;
    }

    .field-group label {
        display: block;
        font-size: 12px;
        font-weight: 700;
        color: var(--muted);
        margin-bottom: 6px;
        letter-spacing: 0.5px;
        text-transform: uppercase;
    }

    .field-group input,
    .field-group select {
        width: 100%;
        padding: 12px 14px;
        background: #fff;
        border: 2px solid var(--border);
        border-radius: 10px;
        font-family: 'Outfit', sans-serif;
        font-size: 15px;
        color: var(--text);
        outline: none;
        transition: border-color 0.2s, box-shadow 0.2s;
        appearance: none;
    }

    .field-group select {
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%23999' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 14px center;
        padding-right: 40px;
        cursor: pointer;
    }

    .field-group input:focus,
    .field-group select:focus {
        border-color: var(--accent);
        box-shadow: 0 0 0 3px rgba(245, 216, 50, 0.18);
    }

    .field-group input::placeholder {
        color: #c0c0b8;
    }

    /* Account type tabs */
    .type-tabs {
        display: flex;
        gap: 10px;
        margin-bottom: 24px;
    }

    .type-tab {
        flex: 1;
        padding: 13px 16px;
        border: 2px solid var(--border);
        border-radius: 10px;
        background: #fff;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 10px;
        font-family: 'Outfit', sans-serif;
        font-size: 14px;
        font-weight: 600;
        color: var(--muted);
        transition: all 0.2s;
    }

    .type-tab:hover {
        border-color: rgba(245, 216, 50, 0.5);
        background: rgba(245, 216, 50, 0.06);
        color: var(--text);
    }

    .type-tab.selected {
        border-color: var(--accent);
        background: rgba(245, 216, 50, 0.12);
        color: var(--text);
        box-shadow: 0 0 0 2px rgba(245, 216, 50, 0.3);
    }

    .tab-icon {
        width: 30px;
        height: 30px;
        border-radius: 8px;
        background: rgba(0, 0, 0, 0.06);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        transition: background 0.2s;
    }

    .type-tab.selected .tab-icon {
        background: var(--accent);
    }

    /* Extra fields */
    .extra-fields {
        display: none;
        animation: slideDown 0.25s ease;
    }

    .extra-fields.visible {
        display: block;
    }

    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-8px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .extra-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        background: linear-gradient(135deg, #13BD92 0%, #2a5bd4 60%, #361e85 100%);
        color: #fff;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1px;
        text-transform: uppercase;
        padding: 5px 12px;
        border-radius: 50px;
        margin-bottom: 18px;
    }

    /* Submit button */
    .btn-submit {
        width: 100%;
        margin-top: 10px;
        padding: 14px;
        background: var(--accent);
        color: var(--text);
        border: none;
        border-radius: 10px;
        font-family: 'Outfit', sans-serif;
        font-size: 16px;
        font-weight: 700;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: background 0.2s, transform 0.15s, box-shadow 0.2s;
        box-shadow: 0 3px 12px rgba(245, 216, 50, 0.35);
        letter-spacing: 0.3px;
    }

    .btn-submit:hover {
        background: var(--accent-dk);
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(245, 216, 50, 0.45);
    }

    .btn-submit:active {
        transform: translateY(0);
    }

    .login-link-row {
        text-align: center;
        margin-top: 24px;
        padding-top: 20px;
        border-top: 1px solid var(--border);
        font-size: 14px;
        color: var(--muted);
    }

    .login-link-row a {
        color: var(--blue);
        font-weight: 700;
        text-decoration: none;
        transition: color 0.2s;
    }

    .login-link-row a:hover {
        color: var(--purple);
        text-decoration: underline;
    }

    /* Footer on gradient */
    footer {
        text-align: center;
        padding: 20px 16px;
        font-size: 12px;
        color: rgba(255, 255, 255, 0.40);
    }

    @media (max-width: 520px) {

        .page-header,
        .register-card {
            padding-left: 22px;
            padding-right: 22px;
        }

        .row {
            flex-direction: column;
            gap: 0;
        }

        .type-tabs {
            flex-direction: column;
        }
    }
    </style>
</head>

<body>

    <header class="top-bar">
        <div class="logo-square">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.2"
                stroke-linecap="round" stroke-linejoin="round">
                <polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2" />
            </svg>
        </div>
        <span class="brand-name">Primer Impulso</span>
    </header>

    <main class="page-body">
        <div class="register-wrapper">

            <div class="page-header">
                <div class="page-header-label">Únete a la plataforma</div>
                <h1>Crear una cuenta</h1>
                <p>Conecta tu talento con las mejores oportunidades</p>
            </div>

            <div class="register-card">

                <?php if (session()->getFlashdata('error')): ?>
                <div class="flash-error"><?= session()->getFlashdata('error') ?></div>
                <?php endif; ?>

                <form method="POST" action="<?= base_url('registro/guardar') ?>" id="registerForm">
                    <?= csrf_field() ?>

                    <div class="section-divider" style="margin-top:0">
                        <span>Datos personales</span>
                    </div>

                    <div class="row">
                        <div class="field-group">
                            <label>Nombre</label>
                            <input type="text" name="nombre_u" value="<?= old('nombre_u') ?>" placeholder="Tu nombre"
                                required>
                        </div>
                        <div class="field-group">
                            <label>Apellido paterno</label>
                            <input type="text" name="apellido_pa" value="<?= old('apellido_pa') ?>"
                                placeholder="Paterno" required>
                        </div>
                    </div>

                    <div class="field-group">
                        <label>Apellido materno</label>
                        <input type="text" name="apellido_ma" value="<?= old('apellido_ma') ?>" placeholder="Materno"
                            required>
                    </div>

                    <div class="field-group">
                        <label>Teléfono</label>
                        <input type="tel" name="telefono_u" value="<?= old('telefono_u') ?>"
                            placeholder="+52 000 000 0000">
                    </div>

                    <div class="field-group">
                        <label>Correo electrónico</label>
                        <input type="email" name="correo" value="<?= old('correo') ?>"
                            placeholder="tucorreo@ejemplo.com" required>
                    </div>

                    <div class="row">
                        <div class="field-group">
                            <label>Contraseña</label>
                            <input type="password" name="passwork" id="passwork" placeholder="Mínimo 6 caracteres"
                                required>
                        </div>
                        <div class="field-group">
                            <label>Confirmar contraseña</label>
                            <input type="password" name="passwork_confirm" id="passwork_confirm"
                                placeholder="Repite la contraseña" required>
                        </div>
                    </div>

                    <div class="section-divider">
                        <span>Tipo de cuenta</span>
                    </div>

                    <!-- Hidden select submitted to server -->
                    <select name="tipo_usuario" id="tipoUsuario" style="display:none" required>
                        <option value="">-- Selecciona --</option>
                        <option value="Egresado" <?= old('tipo_usuario') === 'Egresado' ? 'selected' : '' ?>>Egresado
                        </option>
                        <option value="Empresa" <?= old('tipo_usuario') === 'Empresa'  ? 'selected' : '' ?>>Empresa
                        </option>
                    </select>

                    <div class="type-tabs">
                        <button type="button"
                            class="type-tab <?= old('tipo_usuario') === 'Egresado' ? 'selected' : '' ?>"
                            id="tabEgresado" onclick="selectTipo('Egresado')">
                            <div class="tab-icon">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                                    <circle cx="12" cy="7" r="4" />
                                </svg>
                            </div>
                            Soy Egresado
                        </button>

                        <button type="button"
                            class="type-tab <?= old('tipo_usuario') === 'Empresa' ? 'selected' : '' ?>" id="tabEmpresa"
                            onclick="selectTipo('Empresa')">
                            <div class="tab-icon">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="2" y="7" width="20" height="14" rx="2" ry="2" />
                                    <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16" />
                                </svg>
                            </div>
                            Soy Empresa
                        </button>
                    </div>

                    <!-- EGRESADO extra fields -->
                    <div class="extra-fields <?= old('tipo_usuario') === 'Egresado' ? 'visible' : '' ?>"
                        id="camposEgresado">
                        <div class="extra-badge">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M22 10v6M2 10l10-5 10 5-10 5z" />
                                <path d="M6 12v5c3 3 9 3 12 0v-5" />
                            </svg>
                            Datos académicos
                        </div>

                        <div class="field-group">
                            <label>Universidad</label>
                            <input type="text" name="universidad" value="<?= old('universidad') ?>"
                                placeholder="Nombre de tu institución">
                        </div>

                        <div class="row">
                            <div class="field-group">
                                <label>Año de egreso</label>
                                <input type="number" name="anio_egreso" min="1970" max="<?= date('Y') ?>"
                                    value="<?= old('anio_egreso') ?>" placeholder="<?= date('Y') ?>">
                            </div>
                            <div class="field-group">
                                <label>Carrera</label>
                                <select name="carrera_id_carrera">
                                    <option value="">-- Selecciona --</option>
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

                    <!-- EMPRESA extra fields -->
                    <div class="extra-fields <?= old('tipo_usuario') === 'Empresa' ? 'visible' : '' ?>"
                        id="camposEmpresa">
                        <div class="extra-badge">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="2" y="7" width="20" height="14" rx="2" ry="2" />
                                <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16" />
                            </svg>
                            Datos de empresa
                        </div>

                        <div class="field-group">
                            <label>Nombre de la empresa</label>
                            <input type="text" name="nombre_e" value="<?= old('nombre_e') ?>"
                                placeholder="Razón social o nombre comercial">
                        </div>

                        <div class="field-group">
                            <label>Descripción</label>
                            <input type="text" name="descripcion" value="<?= old('descripcion') ?>"
                                placeholder="Breve descripción de la empresa">
                        </div>

                        <div class="row">
                            <div class="field-group">
                                <label>Sitio web</label>
                                <input type="url" name="sitio_web" value="<?= old('sitio_web') ?>"
                                    placeholder="https://empresa.com">
                            </div>
                            <div class="field-group">
                                <label>Teléfono empresa</label>
                                <input type="tel" name="telefono_empresa" value="<?= old('telefono_empresa') ?>"
                                    placeholder="+52 000 000 0000">
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn-submit">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                            <circle cx="9" cy="7" r="4" />
                            <line x1="19" y1="8" x2="19" y2="14" />
                            <line x1="22" y1="11" x2="16" y2="11" />
                        </svg>
                        Crear mi cuenta
                    </button>

                    <div class="login-link-row">
                        ¿Ya tienes cuenta?
                        <a href="<?= base_url('login') ?>">Inicia sesión aquí</a>
                    </div>

                </form>
            </div>

        </div>
    </main>

    <footer>
        &copy; <?= date('Y') ?> Primer Impulso · Todos los derechos reservados
    </footer>

    <script>
    function selectTipo(tipo) {
        document.getElementById('tipoUsuario').value = tipo;
        document.getElementById('tabEgresado').classList.toggle('selected', tipo === 'Egresado');
        document.getElementById('tabEmpresa').classList.toggle('selected', tipo === 'Empresa');
        document.getElementById('camposEgresado').classList.toggle('visible', tipo === 'Egresado');
        document.getElementById('camposEmpresa').classList.toggle('visible', tipo === 'Empresa');
    }

    (function() {
        const tipo = document.getElementById('tipoUsuario').value;
        if (tipo) selectTipo(tipo);
    })();

    document.getElementById('registerForm').addEventListener('submit', function(e) {
        const p1 = document.getElementById('passwork').value;
        const p2 = document.getElementById('passwork_confirm').value;
        if (p1 !== p2) {
            e.preventDefault();
            alert('Las contraseñas no coinciden.');
            return;
        }
        if (!document.getElementById('tipoUsuario').value) {
            e.preventDefault();
            alert('Selecciona un tipo de cuenta.');
        }
    });
    </script>

</body>

</html>