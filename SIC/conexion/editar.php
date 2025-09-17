<?php
// Incluir el archivo de conexión a la base de datos
include 'db.php';

// Inicializar variables
$oldEmail = $newEmail = $newPassword = "";
$mensaje = "";

// Verificar si se ha enviado el formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Obtener los valores del formulario
    $oldEmail = trim($_POST['oldEmail']);
    $newEmail = trim($_POST['newEmail']);
    $newPassword = trim($_POST['newPassword']);

    // Verificar que los campos no estén vacíos
    if (empty($oldEmail) || empty($newEmail) || empty($newPassword)) {
        $mensaje = "Por favor, completa todos los campos.";
    } else {
        // Hashear la nueva contraseña
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

        // Preparar la consulta SQL para actualizar el usuario
        $sql = "UPDATE usuarios SET email = ?, password = ? WHERE email = ?";

        // Preparar la sentencia
        if ($stmt = $conn->prepare($sql)) {
            // Vincular parámetros
            $stmt->bind_param("sss", $newEmail, $hashedPassword, $oldEmail);
            
            // Ejecutar la consulta
            if ($stmt->execute()) {
                if ($stmt->affected_rows > 0) {
                    $mensaje = "Usuario actualizado correctamente.";
                } else {
                    $mensaje = "No se encontró el usuario con el email proporcionado o los datos no han cambiado.";
                }
            } else {
                $mensaje = "Error al actualizar el usuario: " . $stmt->error;
            }

            // Cerrar la sentencia
            $stmt->close();
        } else {
            $mensaje = "Error en la preparación de la consulta: " . $conn->error;
        }
    }
}

// Cerrar la conexión a la base de datos
$conn->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Usuario</title>
    <link rel="stylesheet" href="styles.css"> <!-- Asegúrate de tener un archivo CSS -->
</head>
<body>
    <div class="container">
        <h2>Editar Usuario</h2>
        <form method="POST" action="editar.php">
            <label for="oldEmail">Email Anterior:</label>
            <input type="email" name="oldEmail" required>

            <label for="newEmail">Nuevo Email:</label>
            <input type="email" name="newEmail" required>

            <label for="newPassword">Nueva Contraseña:</label>
            <input type="password" name="newPassword" required>

            <button type="submit">Actualizar</button>
        </form>
        <p><?php echo $mensaje; ?></p>
    </div>
</body>
</html>

