<?php
header('Content-Type: application/json');
include 'db.php'; // Asegúrate de que este archivo contiene la conexión a la base de datos

$query = "SELECT * FROM grupos"; // Asegúrate de que esta consulta sea la correcta para tu base de datos
$result = mysqli_query($conexion, $query);

if ($result) {
    $grupos = array();
    while ($row = mysqli_fetch_assoc($result)) {
        $grupos[] = $row;
    }
    echo json_encode($grupos); // Devuelve los datos en formato JSON
} else {
    echo json_encode(array()); // Si hay un error, devuelve un array vacío
}
?>


