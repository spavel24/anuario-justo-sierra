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

// Verificar el tipo de solicitud (GET para obtener los alumnos, POST para registrarlos)
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    // Consulta para obtener todos los alumnos
    $query = "SELECT matricula, nombre, paterno, materno FROM alumnos";
    $result = $conn->query($query);

    if ($result->num_rows > 0) {
        $alumnos = array();
        while ($row = $result->fetch_assoc()) {
            $alumnos[] = $row;
        }
        echo json_encode($alumnos); // Enviar los datos de los alumnos como JSON
    } else {
        echo json_encode([]); // No hay alumnos
    }

} elseif ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Obtener datos del formulario
    $matricula = isset($_POST['matricula']) ? $_POST['matricula'] : null;
    $nombre = isset($_POST['nombre']) ? $_POST['nombre'] : null;
    $paterno = isset($_POST['paterno']) ? $_POST['paterno'] : null;
    $materno = isset($_POST['materno']) ? $_POST['materno'] : null;

    // Verificar que todos los campos estén presentes
    if (empty($matricula) || empty($nombre) || empty($paterno) || empty($materno)) {
        echo json_encode(['success' => false, 'message' => 'Todos los campos son obligatorios.']);
        exit();
    }

    // Preparar y vincular
    $stmt = $conn->prepare("INSERT INTO alumnos (matricula, nombre, paterno, materno) VALUES (?, ?, ?, ?)");
    if ($stmt === false) {
        die(json_encode(['success' => false, 'message' => 'Error en la preparación de la consulta: ' . $conn->error]));
    }
    $stmt->bind_param("ssss", $matricula, $nombre, $paterno, $materno);

    // Ejecutar la consulta
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Alumno registrado correctamente.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error al registrar el alumno: ' . $stmt->error]);
    }

    // Cerrar la conexión
    $stmt->close();
}

// Cerrar la conexión
$conn->close();
?>
