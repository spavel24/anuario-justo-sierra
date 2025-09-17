<?php
$host = 'localhost';
$dbname = 'anuario';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_clave'])) {
        $clave = $_POST['delete_clave'];

        // Verificar si la carrera existe
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM carrera WHERE clave = ?");
        $stmt->execute([$clave]);
        $count = $stmt->fetchColumn();

        if ($count > 0) {
            try {
                // Intentar eliminar la carrera
                $stmt = $pdo->prepare("DELETE FROM carrera WHERE clave = ?");
                $stmt->execute([$clave]);

                if ($stmt->rowCount() > 0) {
                    echo json_encode([
                        'success' => true,
                        'message' => 'Carrera eliminada correctamente.'
                    ]);
                } else {
                    echo json_encode([
                        'success' => false,
                        'message' => 'No se pudo eliminar la carrera.'
                    ]);
                }
            } catch (PDOException $e) {
                // Si el error es por clave foránea (integridad referencial)
                if ($e->getCode() == 23000) {
                    echo json_encode([
                        'success' => false,
                        'message' => 'Para eliminar una carrera primero debe eliminar todos los alumnos asociados en la plantilla de Anuario.'
                    ]);
                } else {
                    echo json_encode([
                        'success' => false,
                        'message' => 'Error: ' . $e->getMessage()
                    ]);
                }
            }
        } else {
            echo json_encode([
                'success' => false,
                'message' => "La carrera con la clave '$clave' no existe."
            ]);
        }
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Solicitud inválida.'
        ]);
    }
} catch (PDOException $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error de conexión: ' . $e->getMessage()
    ]);
}
?>
