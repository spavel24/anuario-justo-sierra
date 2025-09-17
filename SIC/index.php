<?php
session_start();

// Redirige si ya ha iniciado sesión
if (isset($_SESSION['email']) && !isset($_GET['cambiar'])) {
    header("Location: home.php");
    exit();
}

// Generar token CSRF
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Anuario</title>

    <!-- CSS servido por Vite en desarrollo -->
    <link rel="stylesheet" href="http://localhost:5173/src/style.css">

    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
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

        .error, .sesion {
            color: #ea072c;
            font-size: 14px;
            margin-bottom: 10px;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="contenido">
    <div class="form">
        <img src="http://localhost:5173/public/img/logo.png" alt="Logo" class="logo">
        <form action="conexion/validar.php" method="post" autocomplete="off">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
            
            <input type="text" placeholder="Matrícula" name="email" id="email" class="input-field" 
                   required maxlength="100" autocomplete="username">

            <p class="admin-text">¿Eres administrador? 
                <a href="login.php" class="admin-link">Da clic aquí</a>
            </p>

            <button type="submit" class="btn-login">Iniciar</button>

            <div class="footer-links">
                <a href="https://universidad-justosierra.edu.mx/" target="_blank">© Justo Sierra 2025</a> |
                <a href="https://universidad-justosierra.edu.mx/aviso-de-privacidad/" target="_blank">Aviso de Privacidad</a>
            </div>

            <?php
            if (isset($_GET['error']) && $_GET['error'] == 1) {
                echo "<p class='error'>Error en la autenticación</p>";
            }
            if (isset($_GET['sesion']) && $_GET['sesion'] == 1) {
                echo "<p class='sesion'>Sesión cerrada correctamente</p>";
            }
            ?>
        </form>
    </div>
</div>

<?php if (isset($_GET['cambiar']) && $_GET['cambiar'] == 1): ?>
    <div class="modal" id="passwordModal">
        <div class="modal-content">
            <h2>Actualiza tu contraseña</h2>
            <form action="conexion/actualizar_password.php" method="post" autocomplete="off">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
                <input type="password" name="new_password" placeholder="Nueva contraseña (mínimo 8 caracteres)" required minlength="8"><br>
                <input type="password" name="confirm_password" placeholder="Confirma contraseña" required minlength="8"><br>
                <button type="submit" class="btn-update">Actualizar</button>
            </form>
        </div>
    </div>
<?php endif; ?>

<!-- JS servido por Vite en desarrollo -->
<script type="module" src="http://localhost:5173/src/main.js"></script>

</body>
</html>
