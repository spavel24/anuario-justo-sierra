<?php
$host = 'localhost';
$dbname = 'anuario';
$username = 'root'; // Ajustar si es necesario
$password = ''; // Ajustar si es necesario

// Crear conexión
$conn = new mysqli($host, $username, $password, $dbname);
// Nombre del archivo a descargar
$filename = "alumnos.xls";

// Encabezados para forzar la descarga como archivo de Excel
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=\"".$filename."\"");
header("Pragma: no-cache");
header("Expires: 0");

$output = "";

// Título de la tabla (opcional, se mostrará en la primera fila)
$output .= "Lista de Alumnos\t\t\t\n"; // Las tabulaciones crean celdas vacías para centrar el título si se abre en Excel

// Encabezados de las columnas
$output .= "Matrícula\tNombre\tApellido Paterno\tApellido Materno\n";

// Consulta a la base de datos
$sql = "SELECT matricula, nombre, paterno, materno FROM alumnos";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    // Salida de cada fila de datos
    while($row = $result->fetch_assoc()) {
        $output .= $row["matricula"]."\t".$row["nombre"]."\t".$row["paterno"]."\t".$row["materno"]."\n";
    }
} else {
    $output .= "No se encontraron alumnos.\n";
}

// Imprimir la tabla
echo $output;

$conn->close();
?>