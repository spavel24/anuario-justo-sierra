<?php
$host = 'localhost';
$dbname = 'anuario';
$username = 'root';
$password = '';

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Error de conexión: " . $e->getMessage();
    die();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $claveAnterior = isset($_POST['edit_id']) ? trim($_POST['edit_id']) : null;
    $id_generacion = isset($_POST['id_generacion']) ? trim($_POST['id_generacion']) : null;
    $periodo = isset($_POST['periodo']) ? trim($_POST['periodo']) : null;

    if (empty($claveAnterior) || empty($id_generacion) || empty($periodo)) {
        echo "Todos los campos son obligatorios.";
        exit();
    }

    try {
        if ($claveAnterior !== $id_generacion) {
            $stmtCheck = $conn->prepare("SELECT COUNT(*) FROM generacionQA WHERE clave_generacion = :id_generacion");
            $stmtCheck->bindParam(':id_generacion', $id_generacion);
            $stmtCheck->execute();
            $existe = $stmtCheck->fetchColumn();

            if ($existe > 0) {
                echo "El nuevo ID ya está registrado.";
                exit();
            }
        }

        $sql = "UPDATE generacionQA SET clave_generacion = :id_generacion, periodo = :periodo WHERE clave_generacion = :claveAnterior";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':id_generacion', $id_generacion);
        $stmt->bindParam(':periodo', $periodo);
        $stmt->bindParam(':claveAnterior', $claveAnterior);
        $stmt->execute();

        echo "Generación actualizada correctamente.";

    } catch (PDOException $e) {
        echo "Error al actualizar: " . $e->getMessage();
    }
    $conn = null;
}
?>
