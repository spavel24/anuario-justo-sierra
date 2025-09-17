<?php
$host = 'localhost';
$dbname = 'anuario';
$username = 'root';
$password = '';

// Conectar a la base de datos
$conn = new mysqli($host, $username, $password, $dbname);

// Verificar conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Consulta SQL
$sql = "SELECT clave_generacion, periodo FROM generacionQA ORDER BY periodo DESC";
$result = $conn->query($sql);

$generaciones = [];

while ($row = $result->fetch_assoc()) {
    $generaciones[] = [
        'clave_generacion' => $row['clave_generacion'],
        'periodo' => $row['periodo']
    ];
}

echo json_encode($generaciones);
?>
