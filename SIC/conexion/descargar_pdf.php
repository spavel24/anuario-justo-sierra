<?php
error_reporting(E_ALL);
ini_set("display_errors", 1);

// Incluir el archivo fpdf.php desde la carpeta fpdf186
require('../fpdf186/fpdf.php');

// Datos de conexión a la base de datos
$host = 'localhost';
$dbname = 'anuario';
$username = 'root'; // Ajusta según tu configuración
$password = ''; // Ajusta según tu configuración

// Crear la conexión PDO
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Verificar si se pasa el parámetro 'carrera'
    if (isset($_GET['carrera']) && !empty($_GET['carrera'])) {
        $carrera = $_GET['carrera']; // Obtener la carrera seleccionada

        // Consulta SQL para obtener los registros de la tabla 'grupos'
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
            WHERE g.clave_carrera = ?";

        // Preparar y ejecutar la consulta
        $stmt = $pdo->prepare($query);
        $stmt->bindParam(1, $carrera, PDO::PARAM_STR);
        $stmt->execute();

        // Obtener los resultados
        $registros = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if ($registros) {
            // Crear una nueva instancia de FPDF
            $pdf = new FPDF();
            $pdf->AddPage();
            $pdf->SetFont('Helvetica', 'B', 16);

            // Configuración de colores y estilos
            $colorAzulOscuro = [0, 48, 87];
            $colorRojoOscuro = [230, 57, 70];
            $colorBlanco = [255, 255, 255];

            // Encabezado estilo "navbar"
            $pdf->SetFillColor($colorAzulOscuro[0], $colorAzulOscuro[1], $colorAzulOscuro[2]);
            $pdf->SetTextColor($colorBlanco[0], $colorBlanco[1], $colorBlanco[2]);
            $pdf->Cell(0, 20, utf8_decode('Anuario'), 0, 1, 'C', true);
            $pdf->Ln(10);

            // Variables de posición y tamaño
            $columnas = 3;
            $tamanoCelda = 65;  // Tamaño cuadrado de cada celda (ancho y alto)
            $margenImagen = 5;  // Margen para centrar la imagen dentro del cuadro
            $xInicial = 10;     // Posición inicial en X
            $yInicial = $pdf->GetY() + 10; // Posición inicial en Y
            $yLimite = 270;     // Límite en Y para el salto de página

            // Variables para manejar la posición actual
            $x = $xInicial;
            $y = $yInicial;

            foreach ($registros as $index => $alumno) {
                // Verificar si excedemos el límite vertical
                if ($y + $tamanoCelda > $yLimite) {
                    $pdf->AddPage();
                    $pdf->SetFillColor($colorAzulOscuro[0], $colorAzulOscuro[1], $colorAzulOscuro[2]);
                    $pdf->SetTextColor($colorBlanco[0], $colorBlanco[1], $colorBlanco[2]);
                    $pdf->Cell(0, 20, utf8_decode('Anuario de Ingeniería'), 0, 1, 'C', true);
                    $pdf->Ln(10);

                    // Reiniciar posición inicial
                    $x = $xInicial;
                    $y = 30; // Margen superior en la nueva página
                }

                $pdf->SetXY($x, $y);

                // Dibujar el cuadro de la celda
                $pdf->SetFillColor($colorAzulOscuro[0], $colorAzulOscuro[1], $colorAzulOscuro[2]);
                $pdf->Cell($tamanoCelda, $tamanoCelda, '', 0, 0, 'C', false);

                // Asegurarse de que la ruta de la imagen sea correcta desde la base de datos
                $imagenRuta = '../uploads/' . $alumno['imagen']; // Ruta de la imagen usando la columna 'imagen'

                // Verificar si la imagen existe
                if (file_exists($imagenRuta)) {
                    // Obtener la información de la imagen
                    $imageInfo = getimagesize($imagenRuta);
                    $imgWidth = $imageInfo[0];
                    $imgHeight = $imageInfo[1];

                    // Calcular el nuevo tamaño para la imagen sin distorsionarla
                    $aspectRatio = $imgWidth / $imgHeight;
                    if ($aspectRatio > 1) {
                        $newWidth = $tamanoCelda - 2 * $margenImagen;
                        $newHeight = $newWidth / $aspectRatio;
                    } else {
                        $newHeight = $tamanoCelda - 2 * $margenImagen;
                        $newWidth = $newHeight * $aspectRatio;
                    }

                    // Centrar la imagen
                    $pdf->Image($imagenRuta, $x + ($tamanoCelda - $newWidth) / 2, $y + ($tamanoCelda - $newHeight) / 2, $newWidth, $newHeight);
                } else {
                    // Si la imagen no existe, mostrar mensaje de "Imagen no disponible"
                    $pdf->SetFont('Helvetica', '', 8);
                    $pdf->SetTextColor($colorRojoOscuro[0], $colorRojoOscuro[1], $colorRojoOscuro[2]);
                    $pdf->SetXY($x, $y + 25);
                    $pdf->Cell($tamanoCelda, 10, utf8_decode('Imagen no disponible'), 0, 1, 'C');
                }

                // Añadir el nombre del alumno debajo de la imagen, centrado
                $pdf->SetXY($x, $y + $tamanoCelda + 5);
                $pdf->SetFont('Helvetica', '', 10);
                $pdf->SetTextColor($colorAzulOscuro[0], $colorAzulOscuro[1], $colorAzulOscuro[2]);
                $pdf->MultiCell($tamanoCelda, 5, utf8_decode($alumno['nombre']), 0, 'C');

                // Calcular la posición para la siguiente celda
                $x += $tamanoCelda;
                if (($index + 1) % $columnas == 0) { // Si completamos una fila
                    $x = $xInicial; // Reiniciar la posición X
                    $y += $tamanoCelda + 10; // Mover a la siguiente fila
                }
            }

            // Generar el PDF y forzar su descarga
            $pdf->Output('I', 'Anuario_ingenieria.pdf');
        } else {
            echo "No se encontraron registros para la carrera seleccionada.";
        }

    } else {
        echo "No se especificó la carrera.";
    }

} catch (PDOException $e) {
    echo "Error al obtener los registros: " . $e->getMessage();
}
?>
