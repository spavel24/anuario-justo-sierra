<?php
include('db.php');

header('Content-Type: application/json');

$sql = "SELECT matricula_alumno FROM grupos";
$result = $conn->query($sql);

$matriculas = [];

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $matriculas[] = $row['matricula_alumno'];
    }
}

echo json_encode($matriculas);
?>
