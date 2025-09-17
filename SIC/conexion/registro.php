<?php
$host = 'localhost';
$dbname = 'anuario';
$username = 'root'; // Ajustar si es necesario
$password = ''; // Ajustar si es necesario

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Manejo de la inserción de datos
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (isset($_POST['email']) && isset($_POST['password']) && 
            isset($_POST['tipo']) && isset($_POST['activo'])) {
                
            // Obtener los datos del formulario
            $email = $_POST['email'];
            $password = $_POST['password']; // Almacena la contraseña tal cual
            $tipo = $_POST['tipo'];
            $activo = $_POST['activo'] === 'on' ? 1 : 0; // Convertir checkbox a 1 o 0

            // Consulta para insertar los datos
            $stmt = $pdo->prepare("INSERT INTO usuarios (email, password, tipo, activo) VALUES (?, ?, ?, ?)");
            $stmt->execute([$email, $password, $tipo, $activo]);

            echo json_encode(['success' => true, 'message' => "Usuario registrado correctamente."]);
        } else {
            echo json_encode(['success' => false, 'message' => "Por favor, complete todos los campos."]);
        }
    }

    // Consulta para obtener todos los usuarios
    $stmt = $pdo->query("SELECT * FROM usuarios");
    $usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => "Error: " . $e->getMessage()]);
}
?>
