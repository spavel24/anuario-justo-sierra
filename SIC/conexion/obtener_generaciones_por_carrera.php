<?php
include 'db.php'; // Asegúrate de que el archivo de conexión se llama así

if (isset($_GET['clave_carrera'])) {
    $claveCarrera = $_GET['clave_carrera'];

    $stmt = $conn->prepare("
        SELECT DISTINCT g.id_generacion, g.nombre_generacion 
        FROM Grupos gr
        INNER JOIN Generaciones g ON gr.id_generacion = g.id_generacion
        WHERE gr.clave_carrera = ?
    ");
    $stmt->bind_param("i", $claveCarrera);
    $stmt->execute();
    $result = $stmt->get_result();

    $generaciones = [];
    while ($row = $result->fetch_assoc()) {
        $generaciones[] = [
            "id" => $row["id_generacion"],
            "nombre" => $row["nombre_generacion"]
        ];
    }

    echo json_encode($generaciones);
}
?>
