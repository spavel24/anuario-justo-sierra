<?php
$host = 'localhost';
$dbname = 'anuario';
$username = 'root';
$password = '';

try {
    // Crear conexión PDO
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    // Habilitar errores de PDO
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        if (isset($_POST['delete_id'])) {
            $id_generacion = $_POST['delete_id'];

            // Preparar y ejecutar la consulta de eliminación
            $sql = "DELETE FROM generacionqa WHERE clave_generacion = :id_generacion";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':id_generacion', $id_generacion);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                echo "Generación eliminada correctamente.";
            } else {
                echo "No se pudo eliminar la generación (clave no encontrada).";
            }
        } else {
            echo "ID de generación no proporcionado.";
        }
    } else {
        echo "Método de solicitud no válido.";
    }

} catch (PDOException $e) {
    echo "Error en la conexión: " . $e->getMessage();
}
?>

