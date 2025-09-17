<?php
session_start();

// Generar token CSRF para proteger el formulario
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Anuario Admin</title>
    <link rel="stylesheet" href="http://localhost:5173/public/css/login.css">
    <style>
        .admin-text {
            font-size: 14px;
            color: #000000;
            margin: 15px 0;
            text-align: center;
        }

        .admin-link {
            color: #ea072c;
            font-weight: bold;
            text-decoration: none;
        }

        .admin-link:hover {
            text-decoration: underline;
        }

        .footer-links {
            margin-top: 20px;
            font-size: 13px;
            text-align: center;
        }

        .footer-links a {
            color: #003057;
            text-decoration: none;
            margin: 0 10px;
        }

        .footer-links a:hover {
            text-decoration: underline;
        }
        .modal {
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(0,0,0,0.7);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .modal-content {
            background: #fff;
            padding: 30px;
            text-align: center;
            border-radius: 10px;
        }
        .modal-content input {
            margin: 10px 0;
            padding: 8px;
            width: 80%;
        }
        .btn-update {
            background: #003057;
            color: #fff;
            padding: 10px 20px;
            border: none;
            cursor: pointer;
        }

    </style>

    <!-- Cabeceras de seguridad recomendadas (agregarlas también en .htaccess o el servidor) -->
    <!--
    <meta http-equiv="Content-Security-Policy" content="default-src 'self'; style-src 'self' 'unsafe-inline'; img-src 'self' data:;">
    <meta http-equiv="X-Content-Type-Options" content="nosniff">
    <meta http-equiv="X-Frame-Options" content="DENY">
    <meta http-equiv="X-XSS-Protection" content="1; mode=block">
    -->
</head>
<body>
    <div class="login-container">
        <img src="http://localhost:5173/public/img/logo.png" alt="Logo" class="logo">
        <h2>Administrador</h2>
        <form action="conexion/validar_admin.php" method="post" autocomplete="off">
            <input type="email" name="email" id="email" class="input-field" placeholder="Email" 
                   required maxlength="100" autocomplete="username">
            
            <div class="password-container">
                <input type="password" name="password" id="password" class="input-field" placeholder="Contraseña" 
                       required minlength="8" maxlength="100" autocomplete="current-password">
            </div>

            <!-- Token CSRF oculto -->
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

            <p class="admin-text">
                ¿Eres alumno? <a href="index.php" class="admin-link">Da clic aquí</a>
            </p>

            <button type="submit" class="btn-login">Iniciar</button>

            <div class="footer-links">
                <a href="https://universidad-justosierra.edu.mx/" target="_blank">© Justo Sierra 2025</a> |
                <a href="https://universidad-justosierra.edu.mx/aviso-de-privacidad/" target="_blank">Aviso de Privacidad</a>
            </div>

            <?php if (isset($_GET['error']) && $_GET['error'] == 1): ?>
                <p class='error'>Error en la autenticación</p>
            <?php endif; ?>

            <?php if (isset($_GET['sesion']) && $_GET['sesion'] == 1): ?>
                <p class='sesion'>Sesión cerrada correctamente</p>
            <?php endif; ?>
        </form>
    </div>

    <?php if (isset($_GET['cambiar']) && $_GET['cambiar'] == 1): ?>
        <div class="modal" id="passwordModal">
            <div class="modal-content">
                <h2>Actualiza tu contraseña</h2>
                <form action="conexion/actualizar_password_admin.php" method="post" autocomplete="off">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
                    <input type="password" name="new_password" placeholder="Nueva contraseña (mínimo 8 caracteres)" required minlength="8"><br>
                    <input type="password" name="confirm_password" placeholder="Confirma contraseña" required minlength="8"><br>
                    <button type="submit" class="btn-update">Actualizar</button>
                </form>
            </div>
        </div>
    <?php endif; ?>

</body>
</html>

