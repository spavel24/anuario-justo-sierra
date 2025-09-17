<?php
session_start();
include('db.php'); // Conexión a la base de datos

// Verificar si se enviaron los datos
if (!isset($_POST['email'], $_POST['password'])) {
    header("Location: ./../login.php?error=1");
    exit();
}

// Escapar los datos ingresados para evitar SQL Injection
$email = mysqli_real_escape_string($conexion, $_POST['email']);
$password = mysqli_real_escape_string($conexion, $_POST['password']); // Texto plano

// Preparar la consulta
$query = "SELECT * FROM usuarios WHERE email = ?";
$stmt = $conexion->prepare($query);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

// Verificar si el usuario existe
if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();

    // Comparar la contraseña en texto plano
    if ($password === $user['password']) {
        $_SESSION['email'] = $email;

        // Si la contraseña es la predeterminada, pedir cambio
        if ($password === 'anuarioujs') {
            $_SESSION['user_id'] = $user['id']; // Guarda ID para cambiar la contraseña después
            header("Location: ./../login.php?cambiar=1");
            exit();
        }

        header("Location: ./../usuarios.php");
        exit();
    }
}

// Si la autenticación falla
header("Location: ./../login.php?error=1");
exit();
?>
