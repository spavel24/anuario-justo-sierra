<?php
$host = 'localhost';
$dbname = 'anuario';
$username = 'root'; // Ajustar si es necesario
$password = ''; // Ajustar si es necesario

header('Content-Type: application/json');

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Consulta para obtener las carreras
    $stmt = $pdo->query("SELECT clave, nombre FROM carrera");
    $carreras = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Devolver los datos como JSON
    echo json_encode($carreras);
} catch (PDOException $e) {
    echo json_encode(['error' => 'Error al obtener las carreras: ' . $e->getMessage()]);
}
?>