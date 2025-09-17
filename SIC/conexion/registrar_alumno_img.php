<?php
require_once 'db.php';

header('Content-Type: application/json');

try {
  $matricula = $_POST['matricula'];
  $correo = $_POST['correo'];
  
  $imagen = $_FILES['imagen'];
  $imagenNombre = 'uploads/' . time() . '_' . $imagen['name'];

  if (!is_dir('uploads')) {
    mkdir('uploads', 0777, true);
  }

  if (move_uploaded_file($imagen['tmp_name'], $imagenNombre)) {
    $stmt = $conn->prepare("INSERT INTO imagenes (matricula_imagen, correo_imagen, image_path) VALUES (?, ?, ?)");
    $stmt->execute([$matricula, $correo, $imagenNombre]);

    echo json_encode(['success' => true]);
  } else {
    echo json_encode(['success' => false, 'error' => 'No se pudo guardar la imagen']);
  }
} catch (Exception $e) {
  echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>

