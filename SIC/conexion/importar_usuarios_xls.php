<?php
$host = 'localhost';
$dbname = 'anuario';
$username = 'root'; // Ajustar si es necesario
$password = ''; // Ajustar si es necesario

// Crear conexión
$conn = new mysqli($host, $username, $password, $dbname);

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES["archivo_xls_usuarios"])) {
    $archivo = $_FILES["archivo_xls_usuarios"]["tmp_name"];
    $nombreArchivo = $_FILES["archivo_xls_usuarios"]["name"];
    $extension = strtolower(pathinfo($nombreArchivo, PATHINFO_EXTENSION));

    if ($extension == 'xls') {
        // Intentar leer el archivo .xls (método muy básico y limitado)
        if (($handle = fopen($archivo, "r")) !== FALSE) {
            $row = 1;
            $insertedCount = 0;
            while (($data = fgetcsv($handle, 1000, "\t")) !== FALSE) {
                // Asumimos que las columnas están en el orden: Email, Password, Tipo, Activo
                if ($row > 1) { // Omitir la primera fila (encabezados)
                    if (count($data) == 4) {
                        $email = trim($data[0]);
                        $password = trim($data[1]);
                        $tipoStr = trim($data[2]);
                        $activoStr = trim($data[3]);

                        // Validar el tipo
                        if ($tipoStr === 'Admin' || $tipoStr === 'Alumno') {
                            // Validar el estado activo
                            if ($activoStr === 'si' || $activoStr === 'no') {
                                if (!empty($email) && !empty($password)) {
                                    // Hashear la contraseña antes de guardarla (¡IMPRESCINDIBLE!)
                                    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

                                    $sql = "INSERT INTO usuarios (email, password, tipo, activo) VALUES (?, ?, ?, ?)";
                                    $stmt = $conn->prepare($sql);
                                    $stmt->bind_param("ssss", $email, $hashedPassword, $tipoStr, $activoStr); // Usamos $tipoStr y $activoStr directamente

                                    if ($stmt->execute()) {
                                        $insertedCount++;
                                    } else {
                                        $response = array('success' => false, 'message' => 'Error al importar el usuario en la fila ' . $row . ': ' . $stmt->error);
                                        echo json_encode($response);
                                        $stmt->close();
                                        $conn->close();
                                        fclose($handle);
                                        exit();
                                    }
                                    $stmt->close();
                                } else {
                                    $response = array('success' => false, 'message' => 'Email y password son obligatorios en la fila ' . $row . '.');
                                    echo json_encode($response);
                                    fclose($handle);
                                    $conn->close();
                                    exit();
                                }
                            } else {
                                $response = array('success' => false, 'message' => 'Valor de activo inválido en la fila ' . $row . '. Debe ser "si" o "no".');
                                echo json_encode($response);
                                fclose($handle);
                                $conn->close();
                                exit();
                            }
                        } else {
                            $response = array('success' => false, 'message' => 'Tipo de usuario inválido en la fila ' . $row . '. Debe ser "Admin" o "Alumno".');
                            echo json_encode($response);
                            fclose($handle);
                            $conn->close();
                            exit();
                        }
                    } else {
                        $response = array('success' => false, 'message' => 'Formato incorrecto en la fila ' . $row . '. Se esperaban 4 columnas (Email, Password, Tipo, Activo).');
                        echo json_encode($response);
                        fclose($handle);
                        $conn->close();
                        exit();
                    }
                }
                $row++;
            }
            fclose($handle);
            $response = array('success' => true, 'message' => 'Se importaron ' . $insertedCount . ' usuarios correctamente.');
            echo json_encode($response);
        } else {
            $response = array('success' => false, 'message' => 'Error al abrir el archivo.');
            echo json_encode($response);
        }
    } elseif ($extension == 'xlsx') {
        $response = array('success' => false, 'message' => 'Los archivos .xlsx no se pueden leer con este método básico. Por favor, guarda el archivo como .xls (Delimitado por tabulaciones).');
        echo json_encode($response);
    } else {
        $response = array('success' => false, 'message' => 'Formato de archivo no válido. Por favor, sube un archivo .xls (Delimitado por tabulaciones).');
        echo json_encode($response);
    }
} else {
    $response = array('success' => false, 'message' => 'No se recibió ningún archivo.');
    echo json_encode($response);
}

$conn->close();
?>