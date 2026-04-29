<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión — Primer Impulso</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

        :root {
            --card:      #f0f0e8;
            --accent:    #f5d832;
            --accent-dk: #d4b800;
            --text:      #1a1a1a;
            --muted:     #666;
            --border:    rgba(0,0,0,0.10);
        }

        html { height: 100%; }

        /* ONE seamless gradient covering the entire viewport */
        body {
            font-family: 'Outfit', sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, #13BD92 0%, #2a5bd4 60%, #361e85 100%);
            background-attachment: fixed;
            display: flex;
            flex-direction: column;
        }

        /* Header is fully transparent — gradient shows through */
        .top-bar {
            padding: 16px 32px;
            display: flex;
            align-items: center;
            gap: 14px;
            /* no background */
        }

        .logo-square {
            width: 42px; height: 42px;
            background: rgba(255,255,255,0.18);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            border: 1.5px solid rgba(255,255,255,0.30);
            flex-shrink: 0;
        }

        .brand-name {
            font-size: 18px; font-weight: 700;
            color: #fff; letter-spacing: 0.3px;
        }

        /* Center the card */
        .page-body {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px 16px 48px;
        }

        .login-wrapper {
            width: 100%;
            max-width: 440px;
        }

        /* Welcome block — glassmorphism on top of gradient */
        .welcome-pill {
            background: rgba(255,255,255,0.12);
            border: 1px solid rgba(255,255,255,0.22);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-radius: 16px 16px 0 0;
            padding: 32px 36px 28px;
            color: #fff;
            position: relative;
            overflow: hidden;
        }

        .welcome-pill::before {
            content: '';
            position: absolute; top: -40px; right: -40px;
            width: 140px; height: 140px; border-radius: 50%;
            background: rgba(255,255,255,0.07);
            pointer-events: none;
        }

        .welcome-label {
            font-size: 12px; font-weight: 700;
            letter-spacing: 2px; text-transform: uppercase;
            color: var(--accent); margin-bottom: 6px;
        }

        .welcome-title {
            font-size: 28px; font-weight: 800; line-height: 1.2;
        }

        .welcome-sub {
            font-size: 14px; color: rgba(255,255,255,0.72); margin-top: 6px;
        }

        /* Form card — cream color, no border-top so it flows from welcome-pill */
        .login-card {
            background: var(--card);
            border-radius: 0 0 16px 16px;
            padding: 32px 36px 36px;
            box-shadow: 0 24px 64px rgba(0,0,0,0.28);
        }

        .flash-msg {
            background: rgba(192,57,43,0.10);
            border: 1.5px solid rgba(192,57,43,0.28);
            color: #c0392b;
            border-radius: 8px;
            padding: 10px 14px;
            font-size: 14px;
            margin-bottom: 22px;
            font-weight: 500;
        }

        .field-group { margin-bottom: 22px; }

        .field-group label {
            display: block; font-size: 12px; font-weight: 700;
            color: var(--muted); margin-bottom: 7px;
            letter-spacing: 0.5px; text-transform: uppercase;
        }

        .field-group input {
            width: 100%; padding: 13px 16px;
            background: #fff; border: 2px solid var(--border);
            border-radius: 10px; font-family: 'Outfit', sans-serif;
            font-size: 15px; color: var(--text); outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .field-group input:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(245,216,50,0.18);
        }

        .field-group input::placeholder { color: #bbb; }

        .btn-login {
            width: 100%; margin-top: 8px; padding: 14px;
            background: var(--accent); color: var(--text);
            border: none; border-radius: 10px;
            font-family: 'Outfit', sans-serif; font-size: 16px; font-weight: 700;
            cursor: pointer; display: flex; align-items: center;
            justify-content: center; gap: 8px;
            transition: background 0.2s, transform 0.15s, box-shadow 0.2s;
            box-shadow: 0 3px 12px rgba(245,216,50,0.35);
            letter-spacing: 0.3px;
        }

        .btn-login:hover {
            background: var(--accent-dk);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(245,216,50,0.45);
        }

        .btn-login:active { transform: translateY(0); }

        .divider {
            display: flex; align-items: center; gap: 12px;
            margin: 24px 0 20px;
        }

        .divider::before, .divider::after {
            content: ''; flex: 1; height: 1px; background: var(--border);
        }

        .divider span {
            font-size: 12px; font-weight: 600;
            color: #aaa; letter-spacing: 1px; text-transform: uppercase;
        }

        .register-link {
            text-align: center; font-size: 14px; color: var(--muted);
        }

        .register-link a {
            color: #2a5bd4; font-weight: 700;
            text-decoration: none; transition: color 0.2s;
        }

        .register-link a:hover { color: #361e85; text-decoration: underline; }

        /* Footer also on gradient */
        .page-footer {
            text-align: center; padding: 20px 16px;
            font-size: 12px; color: rgba(255,255,255,0.40);
        }
    </style>
</head>
<body>

    <header class="top-bar">
        <div class="logo-square">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none"
                 stroke="white" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/>
            </svg>
        </div>
        <span class="brand-name">Primer Impulso</span>
    </header>

    <main class="page-body">
        <div class="login-wrapper">

            <div class="welcome-pill">
                <div class="welcome-label">Plataforma de empleo</div>
                <div class="welcome-title">Bienvenido de vuelta</div>
                <div class="welcome-sub">Inicia sesión para continuar a tu cuenta</div>
            </div>

            <div class="login-card">

                <?php if (session()->getFlashdata('msg')): ?>
                    <div class="flash-msg"><?= session()->getFlashdata('msg') ?></div>
                <?php endif; ?>

                <form method="POST" action="<?= base_url('LoginController/logIn') ?>" onsubmit="return validarLogin()">
                    <?= csrf_field() ?>

                    <div class="field-group">
                        <label for="uEmail">Correo electrónico</label>
                        <input type="email" id="uEmail" name="uEmail"
                               placeholder="tucorreo@ejemplo.com" required>
                    </div>

                    <div class="field-group">
                        <label for="uPassword">Contraseña</label>
                        <input type="password" id="uPassword" name="uPassword"
                               placeholder="••••••••" required>
                    </div>

                    <button type="submit" class="btn-login">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2.5"
                             stroke-linecap="round" stroke-linejoin="round">
                            <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/>
                            <polyline points="10 17 15 12 10 7"/>
                            <line x1="15" y1="12" x2="3" y2="12"/>
                        </svg>
                        Ingresar a la plataforma
                    </button>
                </form>

                <div class="divider"><span>¿Eres nuevo?</span></div>

                <div class="register-link">
                    ¿No tienes cuenta?
                    <a href="<?= base_url('registro') ?>">Regístrate aquí</a>
                </div>

            </div>
        </div>
    </main>

    <footer class="page-footer">
        &copy; <?= date('Y') ?> Primer Impulso · Todos los derechos reservados
    </footer>

    <script>
        function validarLogin() {
            const email = document.getElementById('uEmail').value.trim();
            const pass  = document.getElementById('uPassword').value;
            if (!email || !pass) {
                alert('Por favor, rellena todos los campos.');
                return false;
            }
            return true;
        }
    </script>
</body>
</html>