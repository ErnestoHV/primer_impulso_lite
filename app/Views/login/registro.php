<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro</title>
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
            padding: 32px 16px;
        }

        .register-box {
            width: 100%;
            max-width: 480px;
            background: rgba(0, 0, 0, 0.55);
            border-radius: 12px;
            padding: 40px;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.4);
        }

        .register-box h2 {
            color: #fff;
            text-align: center;
            font-size: 24px;
            margin-bottom: 28px;
        }

        /* Mensaje flash */
        .flash-error {
            background: rgba(192, 57, 43, 0.8);
            color: #fff;
            padding: 10px 14px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        /* Campos */
        .user-box {
            position: relative;
            margin-bottom: 28px;
        }

        .user-box input,
        .user-box select {
            width: 100%;
            padding: 10px 0;
            font-size: 16px;
            font-family: 'Outfit', sans-serif;
            color: #fff;
            background: transparent;
            border: none;
            border-bottom: 1px solid #fff;
            outline: none;
        }

        /* Opciones del select visibles en el desplegable */
        .user-box select option {
            background: #333;
            color: #fff;
        }

        .user-box label {
            position: absolute;
            top: 0;
            left: 0;
            padding: 10px 0;
            font-size: 16px;
            color: #fff;
            pointer-events: none;
            transition: .4s;
        }

        /* Label animado para inputs */
        .user-box input:focus ~ label,
        .user-box input:valid ~ label {
            top: -20px;
            font-size: 12px;
            color: #fec503;
        }

        /* Label siempre arriba para el select */
        .select-label {
            top: -20px !important;
            font-size: 12px !important;
            color: #fec503 !important;
        }

        /* Fila de dos columnas */
        .row {
            display: flex;
            gap: 16px;
        }

        .row .user-box {
            flex: 1;
        }

        /* Botón */
        .btn-submit {
            width: 100%;
            margin-top: 8px;
            padding: 12px 20px;
            background: transparent;
            border: 2px solid #fec503;
            color: #fec503;
            font-family: 'Outfit', sans-serif;
            font-size: 15px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 2px;
            border-radius: 6px;
            cursor: pointer;
            transition: .3s;
        }

        .btn-submit:hover {
            background: #fec503;
            color: #000;
            box-shadow: 0 0 10px #fec503, 0 0 30px #fec503;
        }

        .login-link {
            text-align: center;
            margin-top: 20px;
            color: #ccc;
            font-size: 14px;
        }

        .login-link a {
            color: #fec503;
            text-decoration: none;
            font-weight: 600;
        }

        .login-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="register-box">
    <h2>Crear cuenta</h2>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="flash-error">
            <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="<?= base_url('registro/guardar') ?>">
        <?= csrf_field() ?>

        <div class="row">
            <div class="user-box">
                <input type="text" name="nombre_u" required>
                <label>Nombre</label>
            </div>
            <div class="user-box">
                <input type="text" name="apellido_pa" required>
                <label>Apellido paterno</label>
            </div>
        </div>

        <div class="user-box">
            <input type="text" name="apellido_ma" required>
            <label>Apellido materno</label>
        </div>

        <div class="user-box">
            <input type="tel" name="telefono_u" required>
            <label>Teléfono</label>
        </div>

        <div class="user-box">
            <input type="email" name="correo" required>
            <label>Correo electrónico</label>
        </div>

        <div class="user-box">
            <input type="password" name="passwork" id="passwork" required>
            <label>Contraseña</label>
        </div>

        <div class="user-box">
            <input type="password" name="passwork_confirm" id="passwork_confirm" required>
            <label>Confirmar contraseña</label>
        </div>

        <div class="user-box">
            <label class="select-label" style="position:relative; display:block; font-size:12px; color:#fec503; margin-bottom:4px;">
                Tipo de usuario
            </label>
            <select name="tipo_usuario" required>
                <option value="">-- Selecciona --</option>
                <option value="Egresado">Egresado</option>
                <option value="Empresa">Empresa</option>
            </select>
        </div>

        <button type="submit" class="btn-submit">Registrarse</button>
    </form>

    <div class="login-link">
        ¿Ya tienes cuenta? <a href="<?= base_url('login') ?>">Inicia sesión</a>
    </div>
</div>

<script>
    // Validación cliente: contraseñas coinciden
    document.querySelector('form').addEventListener('submit', function (e) {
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