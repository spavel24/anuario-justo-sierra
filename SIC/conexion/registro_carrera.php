<?php
$host = 'localhost';
$dbname = 'anuario';
$username = 'root'; // Ajustar si es necesario
$password = ''; // Ajustar si es necesario

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (isset($_POST['clave']) && isset($_POST['nombre'])) {
            // Insertar carrera en la tabla 'carrera'
            $clave = $_POST['clave'];
            $nombre = $_POST['nombre'];

            // Consulta para insertar los datos
            $stmt = $pdo->prepare("INSERT INTO carrera (clave, nombre) VALUES (?, ?)");
            $stmt->execute([$clave, $nombre]);

            echo "Carrera registrada correctamente.";
        }
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>

<?php
include('db.php'); // Incluye la conexión a la base de datos

// Consulta para obtener las carreras
$query = "SELECT * FROM carreras";
$result = mysqli_query($conn, $query);

// Array para almacenar las carreras
$carreras = array();

// Obtener todas las carreras
while ($row = mysqli_fetch_assoc($result)) {
    $carreras[] = $row;
}

// Devolver las carreras en formato JSON
echo json_encode($carreras);
?>
