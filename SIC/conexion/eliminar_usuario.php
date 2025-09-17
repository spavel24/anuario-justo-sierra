<?php
$host = 'localhost';
$dbname = 'anuario';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (isset($_POST['delete_usuario'])) {
            // Obtener el correo del usuario a eliminar
            $email = $_POST['delete_usuario'];

            // Eliminar usuario de la base de datos
            $stmt = $pdo->prepare("DELETE FROM usuarios WHERE email = ?");
            $stmt->execute([$email]);

            // Enviar respuesta de éxito
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Correo no proporcionado']);
        }
    }
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>

