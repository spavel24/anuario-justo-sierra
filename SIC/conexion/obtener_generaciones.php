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

// Cabecera para respuesta JSON
header('Content-Type: application/json');

// Consulta SQL para obtener las generaciones
$sql = "SELECT clave_generacion, periodo FROM generacionQA";

// Ejecutar la consulta
$stmt = $conn->prepare($sql);
$stmt->execute();

// Obtener los resultados
$generaciones = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Devolver los resultados como JSON
echo json_encode($generaciones);

// Cerrar la conexión
$conn = null;
?>
