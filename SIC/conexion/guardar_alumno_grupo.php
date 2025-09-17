<?php
    // Configuración de la conexión a la base de datos
    $host = 'localhost';
    $dbname = 'anuario';
    $username = 'root'; // Ajustar si es necesario
    $password = ''; // Ajustar si es necesario

    // Crear conexión
    $conn = new mysqli($host, $username, $password, $dbname);

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $nombre = $_POST["nombre"];
        $matricula_alumno = $_POST["matricula_alumno"];
        $clave_carrera = $_POST["clave_carrera"];
        $id_generacion = $_POST["id_generacion"];
        $nombre_archivo = null; // Inicializar el nombre del archivo

        // Procesar la subida de la imagen si se proporcionó
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
            $directorio_destino = '../uploads/'; // Directorio donde se guardarán las imágenes
            if (!is_dir($directorio_destino)) {
                mkdir($directorio_destino, 0755, true);
            }

            $nombre_base = pathinfo($_FILES['foto']['name'], PATHINFO_FILENAME);
            $extension = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
            $nombre_archivo = uniqid($nombre_base . '_') . '.' . $extension;
            $ruta_archivo = $directorio_destino . $nombre_archivo;

            // Validar tipo de archivo (opcional, ya se validó en el frontend)
            $tipos_permitidos = array('image/png', 'image/jpeg');
            if (in_array($_FILES['foto']['type'], $tipos_permitidos)) {
                // Mover el archivo subido al directorio de destino
                if (!move_uploaded_file($_FILES['foto']['tmp_name'], $ruta_archivo)) {
                    echo json_encode(array("success" => false, "message" => "Error al guardar la imagen."));
                    $conn->close();
                    exit();
                }
            } else {
                echo json_encode(array("success" => false, "message" => "Tipo de archivo de imagen no permitido."));
                $conn->close();
                exit();
            }
        }

        // Insertar los datos del alumno en la tabla 'grupos' junto con el nombre del archivo (si existe)
        $sql = "INSERT INTO grupos (nombre, matricula_alumno, id_generacion, clave_carrera, imagen)
                VALUES (?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssiis", $nombre, $matricula_alumno, $id_generacion, $clave_carrera, $nombre_archivo);

        if ($stmt->execute()) {
            echo json_encode(array("success" => true, "message" => "Alumno agregado al grupo correctamente."));
        } else {
            echo json_encode(array("success" => false, "message" => "Error al agregar el alumno al grupo: " . $stmt->error));
        }

        $stmt->close();
    } else {
        echo json_encode(array("success" => false, "message" => "Método no permitido."));
    }

    $conn->close();
?>