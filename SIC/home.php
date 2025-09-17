<?php
session_start();
if (!isset($_SESSION['email'])) {
    header("Location: index.php?error=1");
    exit();
}
$email = $_SESSION['email'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Anuario</title>
    <link rel="stylesheet" href="http://localhost:5173/public/css/home.css">
    <style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        margin: 0;
        background-color: #f0f0f0;
    }

    /* NAVBAR */
    .navbar {
        background-color: #003057;
        color: #fff;
        padding: 15px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
    }

    .navbar h1 {
        font-size: 22px;
        margin: 0;
        text-align: center;
        flex: 1;
    }

    /* BOTÓN CERRAR SESIÓN */
    .logout-btn {
        text-decoration: none;
        color: white;
        background-color: #e63946;
        padding: 10px 15px;
        border-radius: 6px;
        font-size: 16px;
        transition: background-color 0.3s ease;
    }

    .logout-btn:hover {
        background-color: #ff4c4c;
    }

    /* SECCIÓN BIENVENIDA */
    .bienvenida {
        text-align: center;
        padding: 20px;
    }

    /* SELECTORES */
    .selector {
        display: flex;
        gap: 20px;
        justify-content: center;
        padding: 20px;
        flex-wrap: wrap;
    }

    .selector select {
        width: 200px;
        padding: 10px;
        font-size: 16px;
        border-radius: 6px;
    }

    /* TARJETAS */
    .tarjetas-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 20px;
        padding: 30px;
        max-width: 1200px;
        margin: 0 auto;
    }

    .tarjeta {
        background-color: #fff;
        border-radius: 15px;
        box-shadow: 0 8px 16px rgba(0,0,0,0.1);
        text-align: center;
        padding: 20px;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .tarjeta:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 24px rgba(0,0,0,0.15);
    }

    .tarjeta-imagen img {
        width: 100%;
        max-width: 160px;
        height: 200px;
        object-fit: cover;
        border-radius: 10px;
        margin-bottom: 15px;
        border: 3px solid #003057;
    }

    .tarjeta-datos h3 {
        font-size: 18px;
        color: #003057;
        margin: 8px 0 4px 0;
        font-weight: bold;
    }

    .tarjeta-datos p {
        font-size: 14px;
        color: #444;
        margin: 0;
    }

    /* FOOTER */
    footer {
        text-align: center;
        padding: 20px;
        background-color: #003057;
        color: white;
    }

@media (max-width: 600px) {
    .navbar {
        flex-direction: column;
        align-items: center;
        padding: auto;
    }

    .navbar h1 {
        font-size: 18px;
        margin-bottom: 10px;
    }

    .logout-btn {
        font-size: 14px;
        padding: 8px 12px;
        margin-top: 10px;
    }

    .selector {
        flex-direction: column;
        width: 100%;
        padding: 10px;
        align-items: center;
    }

    .selector select {
        width: 85%;
        max-width: 260px;
        font-size: 14px;
        padding: 10px;
    }

    .tarjetas-container {
        grid-template-columns: repeat(2, 1fr); /* 1 tarjeta por fila en móvil */
        padding: 15px;
    }

    .tarjeta {
        padding: 10px;
        align-items: center;
    }

    .tarjeta-imagen img {
        max-width: 100px;
        height: auto;
    }

    .tarjeta-datos h3 {
        font-size: 12px;
        color: #003057;
        margin: 8px 0 4px 0;
        font-weight: bold;
    }

    footer {
        font-size: 12px;
    }
    }
    </style>
</head>
<body>
    <div class="navbar">
        <h1 id="title">Universidad Justo Sierra | Anuarios</h1>
        <!-- Solo queda el botón -->
        <a href="conexion/logout.php" class="logout-btn">Cerrar sesión</a>
    </div>

    <div class="bienvenida">
        <h2>Bienvenido/a</h2>
    </div>

    <div class="selector">
        <select id="select-carrera">
            <option value="" disabled selected>Elige una carrera</option>
        </select>

        <select id="select-generacion">
            <option value="" disabled selected>Elige una generación</option>
        </select>
    </div>

    <div id="tarjetas-resultados" class="tarjetas-container"></div>

    <footer>
        <p>&copy; Universidad Justo Sierra 2025</p>
    </footer>

    <script>
    // Inactividad para cierre de sesión
    let timeout;
    function resetTimer() {
        clearTimeout(timeout);
        timeout = setTimeout(() => {
            window.location.href = 'conexion/logout.php';
        }, 300000);
    }

    window.onload = resetTimer;
    document.onmousemove = resetTimer;
    document.onkeydown = resetTimer;
    document.onclick = resetTimer;
    document.onscroll = resetTimer;

    // Cargar carreras y generaciones
    window.addEventListener('load', () => {
        fetch('conexion/obtener_periodo.php')
            .then(r => r.json())
            .then(data => {
                const selectGeneracion = document.getElementById('select-generacion');
                data.forEach(generacion => {
                    const option = document.createElement('option');
                    option.value = generacion.clave_generacion;
                    option.textContent = `${generacion.clave_generacion} - ${generacion.periodo}`;
                    selectGeneracion.appendChild(option);
                });
            });

        fetch('conexion/obtener_carreras.php')
            .then(r => r.json())
            .then(data => {
                const selectCarrera = document.getElementById('select-carrera');
                data.forEach(carrera => {
                    const option = document.createElement('option');
                    option.value = carrera.clave;
                    option.textContent = carrera.nombre;
                    selectCarrera.appendChild(option);
                });
            });
    });

    // Filtro de registros
    const selectCarrera = document.getElementById('select-carrera');
    const selectGeneracion = document.getElementById('select-generacion');

    selectCarrera.addEventListener('change', filtrarRegistros);
    selectGeneracion.addEventListener('change', filtrarRegistros);

    function filtrarRegistros() {
        const carrera = selectCarrera.value;
        const generacion = selectGeneracion.value;

        if (!carrera || !generacion) return;

        fetch(`conexion/obtener_registros.php?carrera=${carrera}&generacion=${generacion}`)
            .then(r => r.json())
            .then(data => {
                const cont = document.getElementById('tarjetas-resultados');
                cont.innerHTML = '';

                if (data.length === 0) {
                    cont.innerHTML = '<p>No se encontraron resultados.</p>';
                    return;
                }

                data.sort((a, b) => a.nombre.localeCompare(b.nombre));

                data.forEach(item => {
                    const tarjeta = document.createElement('div');
                    tarjeta.classList.add('tarjeta');
                    tarjeta.innerHTML = `
                        <div class="tarjeta-imagen">
                            <img src="${item.imagen ? 'uploads/' + item.imagen : 'img/usuario.png'}" alt="Foto de ${item.nombre}" />
                        </div>
                        <div class="tarjeta-datos">
                            <h3>${item.nombre}</h3>
                            <p>${item.correo || ''}</p>
                        </div>
                    `;
                    cont.appendChild(tarjeta);
                });
            })
            .catch(err => console.error('Error al cargar registros:', err));
    }
    </script>
</body>
</html>
