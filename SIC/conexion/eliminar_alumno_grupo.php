<?php
    $host = 'localhost';
    $dbname = 'anuario';
    $username = 'root'; // Ajustar si es necesario
    $password = ''; // Ajustar si es necesario

    // Crear conexión
    $conn = new mysqli($host, $username, $password, $dbname);


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['matricula_alumno'])) {
    $matricula_alumno = $_POST['matricula_alumno'];

    // Primero, obtener el nombre del archivo de imagen (si existe)
    $stmt_select = $conn->prepare("SELECT imagen FROM grupos WHERE matricula_alumno = ?");
    $stmt_select->bind_param("s", $matricula_alumno);
    $imagen_alumno = null;
    if ($stmt_select->execute()) {
        $result = $stmt_select->get_result();
        if ($row = $result->fetch_assoc()) {
            $imagen_alumno = $row['imagen'];
        }
    }
    $stmt_select->close();

    // Iniciar una transacción para asegurar la integridad de la operación
    $conn->begin_transaction();

    try {
        // Eliminar la fila completa de la tabla 'grupos'
        $stmt_eliminar = $conn->prepare("DELETE FROM grupos WHERE matricula_alumno = ?");
        $stmt_eliminar->bind_param("s", $matricula_alumno);
        $stmt_eliminar->execute();
        $stmt_eliminar->close();

        // Si se eliminó el registro y hay un nombre de imagen, intentar eliminar la imagen del servidor
        if ($conn->affected_rows > 0 && $imagen_alumno && file_exists('uploads/' . $imagen_alumno)) {
            unlink('uploads/' . $imagen_alumno);
        }

        // Confirmar la transacción
        $conn->commit();
        echo json_encode(['success' => true, 'message' => 'Registro del alumno eliminado correctamente.']);

    } catch (Exception $e) {
        // Revertir la transacción en caso de error
        $conn->rollback();
        echo json_encode(['success' => false, 'message' => 'Error al eliminar el registro del alumno: ' . $e->getMessage()]);
    }

    $conn->close();

} else {
    echo json_encode(['success' => false, 'message' => 'Petición inválida.']);
}
?>