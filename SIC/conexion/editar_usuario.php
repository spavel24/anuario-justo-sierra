<?php
$host = 'localhost';
$dbname = 'anuario';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (isset($_POST['email_anterior'], $_POST['nuevo_email'], $_POST['tipo'], $_POST['activo'])) {
            $emailAnterior = $_POST['email_anterior'];
            $nuevoEmail = $_POST['nuevo_email'];
            $tipo = $_POST['tipo'];
            $activo = $_POST['activo'];

            // Comprobar si el nuevo email ya existe (y no es el mismo de antes)
            $stmtCheck = $pdo->prepare("SELECT COUNT(*) FROM usuarios WHERE email = ? AND email <> ?");
            $stmtCheck->execute([$nuevoEmail, $emailAnterior]);
            $existe = $stmtCheck->fetchColumn();

            if ($existe > 0) {
                echo json_encode(['success' => false, 'message' => 'El nuevo email ya está registrado.']);
            } else {
                $stmt = $pdo->prepare("UPDATE usuarios SET email = ?, tipo = ?, activo = ? WHERE email = ?");
                $stmt->execute([$nuevoEmail, $tipo, $activo, $emailAnterior]);

                echo json_encode(['success' => true, 'message' => 'Usuario actualizado correctamente.']);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Faltan datos para actualizar.']);
        }
    }
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
}
?>
