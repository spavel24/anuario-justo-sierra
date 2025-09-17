<?php
$host = 'localhost';
$dbname = 'anuario';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!empty($_POST['clave_anterior']) && !empty($_POST['clave']) && !empty($_POST['nombre'])) {
            $claveAnterior = $_POST['clave_anterior'];
            $nuevaClave = $_POST['clave'];
            $nuevoNombre = $_POST['nombre'];

            // Comprobar si la nueva clave ya existe (distinta de la actual)
            $stmtCheck = $pdo->prepare("SELECT COUNT(*) FROM carrera WHERE clave = ? AND clave <> ?");
            $stmtCheck->execute([$nuevaClave, $claveAnterior]);
            $existe = $stmtCheck->fetchColumn();

            if ($existe > 0) {
                echo "La nueva clave ya está registrada.";
                exit();
            }

            // Actualizar los datos
            $stmt = $pdo->prepare("UPDATE carrera SET clave = ?, nombre = ? WHERE clave = ?");
            $stmt->execute([$nuevaClave, $nuevoNombre, $claveAnterior]);

            echo "Carrera actualizada correctamente.";
        } else {
            echo "Todos los campos son obligatorios.";
        }
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
