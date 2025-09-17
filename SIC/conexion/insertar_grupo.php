<?php
require 'db.php';
header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verificar si se recibieron todos los parámetros necesarios
    if (
        isset($_POST['nombre']) && isset($_POST['generacion']) &&
        isset($_POST['carrera']) && isset($_POST['matricula']) &&
        isset($_FILES['imagen'])
    ) {
        // Recoger los datos del formulario
        $nombre = $_POST['nombre'];
        $generacion = (int) $_POST['generacion'];
        $carrera = $_POST['carrera'];
        $matricula = $_POST['matricula'];
        $imagen = $_FILES['imagen'];

        // Verificar si la generación existe
        $stmt_generacion = $conn->prepare("SELECT COUNT(*) FROM generaciones WHERE id = ?");
        $stmt_generacion->bind_param("i", $generacion);
        $stmt_generacion->execute();
        $stmt_generacion->bind_result($count_generacion);
        $stmt_generacion->fetch();
        $stmt_generacion->close();

        if ($count_generacion === 0) {
            echo json_encode(['success' => false, 'message' => 'La generación no existe']);
            exit;
        }

        // Verificar si la carrera existe
        $stmt_carrera = $conn->prepare("SELECT COUNT(*) FROM carreras WHERE clave = ?");
        $stmt_carrera->bind_param("s", $carrera);
        $stmt_carrera->execute();
        $stmt_carrera->bind_result($count_carrera);
        $stmt_carrera->fetch();
        $stmt_carrera->close();

        if ($count_carrera === 0) {
            echo json_encode(['success' => false, 'message' => 'La carrera no existe']);
            exit;
        }

        // Verificar si la matrícula existe en la tabla alumnos
        $stmt_matricula = $conn->prepare("SELECT COUNT(*) FROM alumnos WHERE matricula = ?");
        $stmt_matricula->bind_param("s", $matricula);
        $stmt_matricula->execute();
        $stmt_matricula->bind_result($count_matricula);
        $stmt_matricula->fetch();
        $stmt_matricula->close();

        if ($count_matricula === 0) {
            echo json_encode(['success' => false, 'message' => 'La matrícula no existe']);
            exit;
        }

        // Verificar si el alumno ya está registrado en un grupo
        $stmt_check = $conn->prepare("SELECT COUNT(*) FROM grupos WHERE matricula_alumno = ?");
        $stmt_check->bind_param("s", $matricula);
        $stmt_check->execute();
        $stmt_check->bind_result($exists);
        $stmt_check->fetch();
        $stmt_check->close();

        if ($exists > 0) {
            echo json_encode(['success' => false, 'message' => 'El alumno ya está registrado en un grupo']);
            exit;
        }

        // Validar tipo y tamaño de imagen
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
        $maxSize = 5 * 1024 * 1024; // 5 MB

        if (!in_array($imagen['type'], $allowedTypes)) {
            echo json_encode(['success' => false, 'message' => 'Formato de imagen no permitido']);
            exit;
        }

        if ($imagen['size'] > $maxSize) {
            echo json_encode(['success' => false, 'message' => 'La imagen excede el tamaño permitido']);
            exit;
        }

        // Subir imagen
        $targetDir = "../uploads/";
        $fileName = uniqid() . "_" . basename($imagen["name"]);
        $targetFilePath = $targetDir . $fileName;

        if (move_uploaded_file($imagen["tmp_name"], $targetFilePath)) {
            // Insertar grupo
            $stmt_insert = $conn->prepare("INSERT INTO grupos (id_generacion, clave_carrera, matricula_alumno, nombre, imagen) VALUES (?, ?, ?, ?, ?)");
            $stmt_insert->bind_param("issss", $generacion, $carrera, $matricula, $nombre, $fileName);

            if ($stmt_insert->execute()) {
                echo json_encode([
                    'success' => true,
                    'message' => 'Grupo registrado correctamente',
                    'imagen'  => $fileName
                ]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Error al registrar el grupo']);
            }
            $stmt_insert->close();
        } else {
            echo json_encode(['success' => false, 'message' => 'Error al subir la imagen']);
        }

    } else {
        echo json_encode(['success' => false, 'message' => 'Faltan datos en el formulario']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
}

// Cerrar conexión
$conn->close();
?>


