<?php
// Incluir el archivo de conexión a la base de datos
include('db.php');

$id = $_GET['id'];

$query = "DELETE FROM grupos WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param('i', $id);

if ($stmt->execute()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false]);
}
?>
