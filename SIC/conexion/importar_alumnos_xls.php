<?php
$host = 'localhost';
$dbname = 'anuario';
$username = 'root'; // Ajustar si es necesario
$password = ''; // Ajustar si es necesario

// Crear conexión
$conn = new mysqli($host, $username, $password, $dbname);

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES["archivo_xls"])) {
    $archivo = $_FILES["archivo_xls"]["tmp_name"];
    $nombreArchivo = $_FILES["archivo_xls"]["name"];
    $extension = strtolower(pathinfo($nombreArchivo, PATHINFO_EXTENSION));

    if ($extension == 'xls') {
        // Intentar leer el archivo .xls (método muy básico y limitado)
        if (($handle = fopen($archivo, "r")) !== FALSE) {
            $row = 1;
            $insertedCount = 0;
            while (($data = fgetcsv($handle, 1000, "\t")) !== FALSE) {
                // Asumimos que las columnas están en el orden: Matrícula, Nombre, Paterno, Materno
                if ($row > 2) { // Omitir las primeras 2 filas (encabezados)
                    if (count($data) == 4) {
                        $matricula = trim($data[0]);
                        $nombre = trim($data[1]);
                        $paterno = trim($data[2]);
                        $materno = trim($data[3]);

                        if (!empty($matricula) && !empty($nombre) && !empty($paterno) && !empty($materno)) {
                            $sql = "INSERT INTO alumnos (matricula, nombre, paterno, materno) VALUES (?, ?, ?, ?)";
                            $stmt = $conn->prepare($sql);
                            $stmt->bind_param("ssss", $matricula, $nombre, $paterno, $materno);

                            if ($stmt->execute()) {
                                $insertedCount++;
                            } else {
                                $response = array('success' => false, 'message' => 'Error al importar el alumno en la fila ' . $row . ': ' . $stmt->error);
                                echo json_encode($response);
                                $stmt->close();
                                $conn->close();
                                fclose($handle);
                                exit();
                            }
                            $stmt->close();
                        }
                    } else {
                        $response = array('success' => false, 'message' => 'Formato incorrecto en la fila ' . $row . '. Se esperaban 4 columnas.');
                        echo json_encode($response);
                        fclose($handle);
                        $conn->close();
                        exit();
                    }
                }
                $row++;
            }
            fclose($handle);
            $response = array('success' => true, 'message' => 'Se importaron ' . $insertedCount . ' alumnos correctamente.');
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