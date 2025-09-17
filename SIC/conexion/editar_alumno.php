<?php
// Configuración de la conexión a la base de datos
$host = 'localhost';
$dbname = 'anuario';
$username = 'root';
$password = '';

// Crear conexión
$conn = new mysqli($host, $username, $password, $dbname);

// Comprobar conexión
if ($conn->connect_error) {
    die(json_encode(['success' => false, 'message' => 'Conexión fallida: ' . $conn->connect_error]));
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Obtener datos recibidos
    $matriculaAnterior = isset($_POST['matricula_anterior']) ? trim($_POST['matricula_anterior']) : null;
    $nuevaMatricula     = isset($_POST['matricula']) ? trim($_POST['matricula']) : null;
    $nombre             = isset($_POST['nombre']) ? trim($_POST['nombre']) : null;
    $paterno            = isset($_POST['paterno']) ? trim($_POST['paterno']) : null;
    $materno            = isset($_POST['materno']) ? trim($_POST['materno']) : null;

    // Validar que todo venga lleno
    if (empty($matriculaAnterior) || empty($nuevaMatricula) || empty($nombre) || empty($paterno) || empty($materno)) {
        echo json_encode(['success' => false, 'message' => 'Todos los campos son obligatorios.']);
        exit();
    }

    // Si la matrícula cambió, comprobar que no exista duplicada
    if ($matriculaAnterior !== $nuevaMatricula) {
        $checkQuery = $conn->prepare("SELECT COUNT(*) FROM alumnos WHERE matricula = ?");
        $checkQuery->bind_param("s", $nuevaMatricula);
        $checkQuery->execute();
        $checkQuery->bind_result($existe);
        $checkQuery->fetch();
        $checkQuery->close();

        if ($existe > 0) {
            echo json_encode(['success' => false, 'message' => 'La nueva matrícula ya está registrada.']);
            exit();
        }
    }

    // Preparar consulta de actualización
    $stmt = $conn->prepare("UPDATE alumnos SET matricula = ?, nombre = ?, paterno = ?, materno = ? WHERE matricula = ?");
    if ($stmt === false) {
        die(json_encode(['success' => false, 'message' => 'Error preparando la consulta: ' . $conn->error]));
    }
    $stmt->bind_param("sssss", $nuevaMatricula, $nombre, $paterno, $materno, $matriculaAnterior);

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Alumno actualizado correctamente.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error al actualizar: ' . $stmt->error]);
    }

    $stmt->close();
}

$conn->close();
?>
