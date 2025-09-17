<?php
// Configuración de la conexión a la base de datos
$host = 'localhost';
$dbname = 'anuario';
$username = 'root'; // Ajustar si es necesario
$password = ''; // Ajustar si es necesario

// Crear conexión
$conn = new mysqli($host, $username, $password, $dbname);

// Comprobar conexión
if ($conn->connect_error) {
    die(json_encode(['success' => false, 'message' => 'Conexión fallida: ' . $conn->connect_error]));
}

// Obtener matrícula del alumno a eliminar
$matricula = isset($_POST['matricula']) ? $_POST['matricula'] : null;

if (empty($matricula)) {
    echo json_encode(['success' => false, 'message' => 'La matrícula es requerida.']);
    exit();
}

// Preparar y vincular
$stmt = $conn->prepare("DELETE FROM alumnos WHERE matricula = ?");
if ($stmt === false) {
    die(json_encode(['success' => false, 'message' => 'Error en la preparación de la consulta: ' . $conn->error]));
}
$stmt->bind_param("s", $matricula);

// Ejecutar la consulta
if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Alumno eliminado correctamente.']);
} else {
    // Detectar error por clave foránea (1451 en MySQL)
    if ($conn->errno === 1451) {
        echo json_encode([
            'success' => false,
            'message' => 'Para eliminar un alumno primero debe eliminarlo en la plantilla del Anuario.'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Error al eliminar el alumno: ' . $conn->error
        ]);
    }
}

// Cerrar la conexión
$stmt->close();
$conn->close();
?>
