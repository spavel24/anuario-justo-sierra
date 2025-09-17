<?php
$uploadDir = '../uploads/';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_FILES['foto']) && isset($_POST['matricula'])) {
        $foto = $_FILES['foto'];
        $matricula = $_POST['matricula'];

        $allowedExtensions = ['image/png', 'image/jpeg'];
        $fileType = mime_content_type($foto['tmp_name']);

        if (!in_array($fileType, $allowedExtensions)) {
            echo json_encode(['success' => false, 'message' => 'Formato de archivo no permitido']);
            exit();
        }

        $nombreArchivo = uniqid('foto_', true) . '.' . pathinfo($foto['name'], PATHINFO_EXTENSION);
        $rutaDestino = $uploadDir . $nombreArchivo;

        if (move_uploaded_file($foto['tmp_name'], $rutaDestino)) {
            // Actualizar la base de datos
            $host = 'localhost';
            $dbname = 'anuario';
            $username = 'root';
            $password = '';

            try {
                $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
                $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

                $stmt = $pdo->prepare("UPDATE grupos SET imagen = ? WHERE matricula_alumno = ?");
                $stmt->execute([$nombreArchivo, $matricula]);

                echo json_encode(['success' => true, 'message' => 'Imagen actualizada correctamente', 'nombre_archivo' => $nombreArchivo]);
            } catch (PDOException $e) {
                echo json_encode(['success' => false, 'message' => 'Error al actualizar la base de datos']);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Error al guardar la imagen']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Parámetros incompletos']);
    }
}
?>
