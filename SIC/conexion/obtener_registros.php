<?php
$host = 'localhost';
$dbname = 'anuario'; // Ajusta el nombre de tu base de datos
$username = 'root'; // Ajusta según corresponda
$password = ''; // Ajusta según corresponda

header('Content-Type: application/json');

try {
    // Crear la conexión PDO
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Verificar si se pasa el parámetro 'carrera' y 'generacion'
    if (isset($_GET['carrera']) && isset($_GET['generacion'])) {
        $carrera = $_GET['carrera']; // Obtener la carrera seleccionada
        $generacion = $_GET['generacion']; // Obtener la generación seleccionada

        // Consulta SQL para obtener los registros de la tabla 'grupos' filtrados por carrera y generación
        $query = "
            SELECT 
                g.id_generacion, 
                g.clave_carrera, 
                g.matricula_alumno,
                g.imagen, 
                g.nombre, 
                CASE g.id_generacion
                    WHEN 1 THEN '2021-2025'
                    WHEN 2 THEN '2022-2026'
                    WHEN 3 THEN '2023-2027'
                END AS generacion,
                CASE g.clave_carrera
                    WHEN '23' THEN 'Ingeniería en Sistemas Computacionales'
                    WHEN '24' THEN 'Arquitectura'
                    WHEN '25' THEN 'Psicología'
                    WHEN '26' THEN 'Derecho'
                    WHEN '27' THEN 'Pedagogía del Deporte'
                    WHEN '28' THEN 'Pedagogía'
                    WHEN '29' THEN 'Relaciones Internacionales'
                    WHEN '30' THEN 'Diseño y Comunicación Visual'
                    WHEN '31' THEN 'Ciencias de la Comunicación'
                END AS carrera
            FROM grupos g
            WHERE g.clave_carrera = ? AND g.id_generacion = ?";

        // Preparar y ejecutar la consulta
        $stmt = $pdo->prepare($query);
        $stmt->bindParam(1, $carrera, PDO::PARAM_STR);
        $stmt->bindParam(2, $generacion, PDO::PARAM_INT);
        $stmt->execute();

        // Obtener los resultados
        $registros = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Enviar los resultados como JSON
        echo json_encode($registros);
    } else {
        echo json_encode([]);
    }
} catch (PDOException $e) {
    echo json_encode(['error' => 'Error al conectar con la base de datos: ' . $e->getMessage()]);
}
?>
