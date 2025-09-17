<?php
// Incluir el archivo de conexión a la base de datos
include 'db.php';

// Verificar si el formulario ha sido enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Obtener los datos del formulario
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Validar que los campos no estén vacíos
    if (!empty($email) && !empty($password)) {
        // NO encriptar la contraseña, se almacena tal cual
        $sql = "INSERT INTO usuarios (email, password) VALUES ('$email', '$password')";

        // Ejecutar la consulta
        if (mysqli_query($conexion, $sql)) {
            echo "Usuario registrado correctamente.";
        } else {
            echo "Error: " . mysqli_error($conexion);
        }
    } else {
        echo "Por favor, completa todos los campos.";
    }
    
    // Cerrar la conexión
    mysqli_close($conexion);
}
?>

