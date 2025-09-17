<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Carreras</title>
    <link rel="stylesheet" href="http://localhost:5173/public/css/carreras.css">
    <style>
        .editar { background-color: #2980b9; color: white; padding: 5px 10px; margin: 2px; border: none; border-radius: 4px; }
        .eliminar { background-color: #c0392b; color: white; padding: 5px 10px; margin: 2px; border: none; border-radius: 4px; }

        /* 🔹 Estilos del cuadro de advertencia */
        #alertBox {
            display:none;
            position: fixed;
            top: 50%; left: 50%;
            transform: translate(-50%, -50%);
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 0px 10px rgba(0,0,0,0.3);
            z-index: 9999;
            text-align: center;
            width: 300px;
        }
        #alertBox button {
            background:#c0392b;
            color:white;
            border:none;
            padding:8px 15px;
            border-radius:5px;
            cursor:pointer;
            margin-top: 10px;
        }
        #alertBox button:hover {
            background:#922b21;
        }

        /* 🔹 Estilos del input de búsqueda */
        #buscarCarrera {
            width: 100%;
            padding: 10px;
            margin: 10px 0 20px 0;
            border-radius: 6px;
            border: 1px solid #ccc;
            font-size: 16px;
        }
    </style>
</head>
<body>

<div class="navbar">
    <img src="http://localhost:5173/public/img/logo.png" alt="Logo de Ingeniería" class="navbar-logo">
    <h1 class="navbar-title">Gestión de Carreras</h1>
    <div class="navbar-links">
        <a href="alumnos.php" class="navbar-btn">Alumnos</a>
        <a href="usuarios.php" class="navbar-btn">Usuarios</a>
        <a href="generacion.php" class="navbar-btn">Generacion</a>
        <a href="admin.php" class="navbar-btn">Anuario</a>
        <a href="conexion/logoutAdmin.php" class="navbar-btn">Cerrar Sesión</a>
    </div>
</div>

<div class="main-container">
    <div class="form-container">
        <h2>Registro de Carreras</h2>
        <form id="carreraForm">
            <input type="text" placeholder="Clave de la Carrera" name="clave" id="carreraClave" required>
            <input type="text" placeholder="Nombre de la Carrera" name="nombre" id="carreraNombre" required>
            <button type="submit" class="submit-btn">Registrar Carrera</button>
            <p id="carreraMessage"></p>
        </form>
    </div>

    <div class="table-container">
        <h2>Lista de Carreras</h2>

        <!-- 🔹 Cuadro de búsqueda por nombre de carrera -->
        <input type="text" id="buscarCarrera" placeholder="Buscar por nombre de carrera">

        <table id="carreraTable">
            <thead>
                <tr>
                    <th>Clave</th>
                    <th>Nombre</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>

<!-- 🔹 Modal de advertencia -->
<div id="alertBox">
    <p id="alertMessage"></p>
    <button onclick="cerrarAlerta()">Cerrar</button>
</div>

<script>
const carreraForm = document.getElementById('carreraForm');
const carreraClave = document.getElementById('carreraClave');
const carreraNombre = document.getElementById('carreraNombre');
const carreraMessage = document.getElementById('carreraMessage');
const carreraTableBody = document.getElementById('carreraTable').getElementsByTagName('tbody')[0];
const buscarCarreraInput = document.getElementById('buscarCarrera');

// 🔹 Funciones para mostrar y cerrar alerta
function mostrarAlerta(mensaje) {
    document.getElementById("alertMessage").textContent = mensaje;
    document.getElementById("alertBox").style.display = "block";
}
function cerrarAlerta() {
    document.getElementById("alertBox").style.display = "none";
}

// Cargar las carreras al inicio
document.addEventListener('DOMContentLoaded', cargarCarreras);

function cargarCarreras() {
    fetch('conexion/obtener_carreras.php')
        .then(response => response.json())
        .then(data => {
            carreraTableBody.innerHTML = '';
            data.forEach(carrera => añadirFilaCarrera(carrera.clave, carrera.nombre));
        })
        .catch(error => console.error('Error al cargar las carreras:', error));
}

function añadirFilaCarrera(clave, nombre) {
    const newRow = carreraTableBody.insertRow();
    newRow.insertCell(0).textContent = clave;
    newRow.insertCell(1).textContent = nombre;
    newRow.insertCell(2).innerHTML = `
        <button onclick="editarCarrera('${clave}', this)" class="editar">Editar</button>
        <button onclick="eliminarCarrera('${clave}', this)" class="eliminar">Eliminar</button>`;
}

// Registrar carrera
carreraForm.addEventListener('submit', function(event) {
    event.preventDefault();
    const clave = carreraClave.value;
    const nombre = carreraNombre.value;

    carreraMessage.textContent = "Registrando...";
    carreraMessage.style.color = "green";

    const formData = new FormData();
    formData.append('clave', clave);
    formData.append('nombre', nombre);

    fetch('conexion/registro_carrera.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.text())
    .then(data => {
        carreraMessage.textContent = data;
        if (data.includes("Carrera registrada correctamente")) {
            añadirFilaCarrera(clave, nombre);
            carreraClave.value = '';
            carreraNombre.value = '';
        }
    })
    .catch(error => {
        console.error('Error:', error);
        carreraMessage.textContent = "Ocurrió un error durante el registro.";
        carreraMessage.style.color = "red";
    });
});

// 🔹 Eliminar carrera con alerta personalizada
function eliminarCarrera(clave, button) {
    const formData = new FormData();
    formData.append('delete_clave', clave);

    fetch('conexion/eliminar_carrera.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const row = button.closest('tr');
            carreraTableBody.removeChild(row);
            mostrarAlerta(data.message);
        } else {
            mostrarAlerta(data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        mostrarAlerta("Ocurrió un error al eliminar la carrera.");
    });
}

function editarCarrera(claveActual, button) {
    const row = button.closest('tr');
    const nuevaClave = prompt("Nueva Clave de la Carrera:", row.cells[0].textContent);
    const nuevoNombre = prompt("Nuevo Nombre de la Carrera:", row.cells[1].textContent);

    if (nuevaClave && nuevoNombre) {
        const formData = new URLSearchParams();
        formData.append('clave_anterior', claveActual);
        formData.append('clave', nuevaClave);
        formData.append('nombre', nuevoNombre);

        fetch('conexion/editar_carrera.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: formData.toString()
        })
        .then(response => response.json())
        .then(data => {
            mostrarAlerta(data.message);
            if (data.success) {
                row.cells[0].textContent = nuevaClave;
                row.cells[1].textContent = nuevoNombre;
            }
        })
        .catch(error => {
            console.error('Error:', error);
            mostrarAlerta("Ocurrió un error al actualizar la carrera.");
        });
    }
}

// 🔹 Búsqueda en tiempo real por nombre de carrera
buscarCarreraInput.addEventListener('input', function() {
    const filtro = this.value.toLowerCase();
    const filas = carreraTableBody.getElementsByTagName('tr');

    Array.from(filas).forEach(fila => {
        const nombre = fila.cells[1].textContent.toLowerCase(); // Columna 1 = Nombre
        fila.style.display = nombre.includes(filtro) ? "" : "none";
    });
});
</script>

</body>
</html>
