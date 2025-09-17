<?php
// Datos de conexión a la base de datos
$host = 'localhost';
$dbname = 'anuario';
$username = 'root';  // Ajustar si es necesario
$password = '';      // Ajustar si es necesario

// Establecer la conexión utilizando PDO
try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Error de conexión: " . $e->getMessage();
    die();
}

// Verificar si los datos fueron enviados mediante POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Obtener los valores del formulario
    $id_generacion = $_POST['id_generacion'];
    $periodo = $_POST['periodo'];

    // Validar que ambos campos no estén vacíos
    if (empty($id_generacion) || empty($periodo)) {
        echo "Ambos campos son requeridos.";
        exit();
    }

    try {
        // Preparar la consulta SQL para insertar los datos
        $sql = "INSERT INTO generacionQA (clave_generacion, periodo) VALUES (:id_generacion, :periodo)";
        $stmt = $conn->prepare($sql);

        // Asignar los valores a los parámetros
        $stmt->bindParam(':id_generacion', $id_generacion);
        $stmt->bindParam(':periodo', $periodo);

        // Ejecutar la consulta
        $stmt->execute();

        echo "Generación registrada correctamente.";
    } catch (PDOException $e) {
        echo "Error al registrar la generación: " . $e->getMessage();
    }

    // Cerrar la conexión
    $conn = null;
}
?>

