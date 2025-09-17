<?php
$host = 'localhost';
$dbname = 'anuario';
$username = 'root'; // Ajustar si es necesario
$password = ''; // Ajustar si es necesario

// Crear conexión
$conn = new mysqli($host, $username, $password, $dbname);

// Verificar la conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Nombre del archivo a descargar
$filename = "usuarios.xls";

// Encabezados para forzar la descarga como archivo de Excel
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=\"".$filename."\"");
header("Pragma: no-cache");
header("Expires: 0");

$output = "";

// Título de la tabla (opcional)
$output .= "Lista de Usuarios\t\t\t\n";

// Encabezados de las columnas
$output .= "Email\tTipo\tActivo\n";

// Consulta a la base de datos para obtener los usuarios (excluyendo la contraseña por seguridad)
$sql = "SELECT email, tipo, activo FROM usuarios";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    // Salida de cada fila de datos
    while($row = $result->fetch_assoc()) {
        $output .= $row["email"]."\t".$row["tipo"]."\t".($row["activo"] ? 'Sí' : 'No')."\n";
    }
} else {
    $output .= "No se encontraron usuarios.\n";
}

// Imprimir la tabla
echo $output;

$conn->close();
?>