<?php
require 'db.php';

$nombre = $_POST['nombre'] ?? '';
$matricula = $_POST['matricula'] ?? '';
$carrera = $_POST['carrera'] ?? '';
$generacion = $_POST['generacion'] ?? '';

if (!$nombre || !$matricula || !$carrera || !$generacion) {
    echo json_encode(['exito' => false, 'mensaje' => 'Campos incompletos']);
    exit;
}

$fotoNombre = null;
if (isset($_FILES['foto'])) {
    $foto = $_FILES['foto'];
    $ext = pathinfo($foto['name'], PATHINFO_EXTENSION);
    $fotoNombre = $matricula . '.' . $ext;
    move_uploaded_file($foto['tmp_name'], '../uploads/' . $fotoNombre);
}

$stmt = $conn->prepare("INSERT INTO grupos (matricula_alumno, nombre, clave_carrera, id_generacion, imagen) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("sssss", $matricula, $nombre, $carrera, $generacion, $fotoNombre);

if ($stmt->execute()) {
    echo json_encode(['exito' => true]);
} else {
    echo json_encode(['exito' => false, 'mensaje' => 'Error al insertar']);
}
