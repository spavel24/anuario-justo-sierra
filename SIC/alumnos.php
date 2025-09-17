<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Alumnos</title>
    <link rel="stylesheet" href="http://localhost:5173/public/css/usuarios.css">
    <style>
/* Estilos para los botones de la tabla */
.editar {
    background-color: #2980b9;
    color: white;
    padding: 5px 10px;
    margin: 2px;
    border: none;
    border-radius: 4px;
}

.eliminar {
    background-color: #c0392b;
    color: white;
    padding: 5px 10px;
    margin: 2px;
    border: none;
    border-radius: 4px;
}

/* Estilos para los botones de importar/exportar */
.exportar-btn, .importar-btn {
    background-color: #27ae60;
    color: white;
    padding: 10px 15px;
    margin-top: 10px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    display: inline-block;
    margin-right: 5px;
}

.exportar-btn:hover, .importar-btn:hover {
    background-color: #219653;
}

/* Estilos del cuadro de advertencia */
#alertBox {
    display: none;
    position: fixed;
    top: 50%;
    left: 50%;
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
    background: #c0392b;
    color: white;
    border: none;
    padding: 8px 15px;
    border-radius: 5px;
    cursor: pointer;
    margin-top: 10px;
}

#alertBox button:hover {
    background: #922b21;
}

@media (max-width: 480px) {
    .exportar-btn, .importar-btn {
        display: block;
        width: 100%;
        margin-right: 0;
        margin-bottom: 10px;
    }

    #alertBox {
        width: 90%;
        padding: 15px;
        font-size: 14px;
    }

    #alertBox button {
        width: 100%;
        padding: 10px;
    }
}

/* Estilos para el cuadro de búsqueda */
#buscarAlumno {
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
    <h1 class="navbar-title">Anuario UJS</h1>
    <div class="navbar-links">
        <a href="usuarios.php" class="navbar-btn">Usuarios</a>
        <a href="carreras.php" class="navbar-btn">Carreras</a>
        <a href="generacion.php" class="navbar-btn">Generacion</a>
        <a href="admin.php" class="navbar-btn">Anuario</a>
        <a href="conexion/logoutAdmin.php" class="navbar-btn">Cerrar Sesión</a>
    </div>
</div>

<div class="main-container">
    <div class="form-container">
        <h2>Registro de Alumnos</h2>
        <form id="registerForm">
            <input type="text" placeholder="Matrícula" name="matricula" id="registerMatricula" required>
            <input type="text" placeholder="Nombre" name="nombre" id="registerNombre" required>
            <input type="text" placeholder="Apellido Paterno" name="paterno" id="registerPaterno" required>
            <input type="text" placeholder="Apellido Materno" name="materno" id="registerMaterno" required>
            <button type="submit" class="submit-btn">Registrar</button>
        </form>
        <div style="margin-top: 10px;">
            <button class="exportar-btn" onclick="exportarXLS()">Exportar .xls</button>
        </div>
        <p id="registerMessage"></p>
    </div>

    <div class="table-container">
        <h2>Lista de Alumnos</h2>

        <!-- Cuadro de búsqueda por Nombre o Matrícula -->
        <input type="text" id="buscarAlumno" placeholder="Buscar por Nombre o Matrícula">

        <table id="studentTable">
            <thead>
                <tr>
                    <th>Matrícula</th>
                    <th>Nombre</th>
                    <th>A. Paterno</th>
                    <th>A. Materno</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>

<div id="alertBox">
    <p id="alertMessage"></p>
    <button onclick="cerrarAlerta()">Cerrar</button>
</div>

<script>
const registerForm = document.getElementById('registerForm');
const registerMessage = document.getElementById('registerMessage');
const studentTableBody = document.getElementById('studentTable').getElementsByTagName('tbody')[0];
const buscarAlumnoInput = document.getElementById('buscarAlumno');

function mostrarAlerta(mensaje) {
    document.getElementById("alertMessage").textContent = mensaje;
    document.getElementById("alertBox").style.display = "block";
}
function cerrarAlerta() {
    document.getElementById("alertBox").style.display = "none";
}

// Cargar alumnos desde base de datos
function cargarAlumnosDesdeBaseDeDatos() {
    fetch('conexion/registro_alumno.php')
    .then(response => response.json())
    .then(alumnos => {
        studentTableBody.innerHTML = '';
        alumnos.forEach(alumno => añadirFilaTabla(alumno));
    })
    .catch(error => console.error('Error al cargar los datos:', error));
}

// Registro de alumno
registerForm.addEventListener('submit', function(event) {
    event.preventDefault();
    const formData = new FormData(registerForm);

    fetch('conexion/registro_alumno.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            registerMessage.textContent = data.message;
            registerMessage.style.color = "green";
            registerForm.reset();
            const alumno = {
                matricula: formData.get('matricula'),
                nombre: formData.get('nombre'),
                paterno: formData.get('paterno'),
                materno: formData.get('materno')
            };
            añadirFilaTabla(alumno);
        } else {
            registerMessage.textContent = data.message;
            registerMessage.style.color = "red";
        }
    })
    .catch(() => {
        registerMessage.textContent = "Error al enviar los datos.";
        registerMessage.style.color = "red";
    });
});

// Añadir alumno a la tabla
function añadirFilaTabla(alumno) {
    const newRow = studentTableBody.insertRow();
    newRow.insertCell(0).textContent = alumno.matricula;
    newRow.insertCell(1).textContent = alumno.nombre;
    newRow.insertCell(2).textContent = alumno.paterno;
    newRow.insertCell(3).textContent = alumno.materno;
    newRow.insertCell(4).innerHTML = `
        <button class="editar" data-matricula="${alumno.matricula}">Editar</button>
        <button class="eliminar" data-matricula="${alumno.matricula}">Eliminar</button>`;
}

// Evento click para editar y eliminar
studentTableBody.addEventListener('click', function(event) {
    const matricula = event.target.getAttribute('data-matricula');
    const row = event.target.closest('tr');

    if (event.target.classList.contains('eliminar')) {
        if (confirm(`¿Eliminar alumno con matrícula ${matricula}?`)) {
            fetch('conexion/eliminar_alumno.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: 'matricula=' + matricula
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    row.remove();
                    mostrarAlerta(data.message);
                } else {
                    mostrarAlerta(data.message || 'Error al eliminar.');
                }
            })
            .catch(() => mostrarAlerta("Error al eliminar."));
        }
    }

    if (event.target.classList.contains('editar')) {
        const matriculaAnterior = row.cells[0].textContent;
        const nuevaMatricula = prompt("Nueva Matrícula:", matriculaAnterior);
        const nuevoNombre = prompt("Nuevo Nombre:", row.cells[1].textContent);
        const nuevoPaterno = prompt("Nuevo Apellido Paterno:", row.cells[2].textContent);
        const nuevoMaterno = prompt("Nuevo Apellido Materno:", row.cells[3].textContent);

        if (nuevaMatricula && nuevoNombre && nuevoPaterno && nuevoMaterno) {
            const formData = new URLSearchParams();
            formData.append('matricula_anterior', matriculaAnterior);
            formData.append('matricula', nuevaMatricula);
            formData.append('nombre', nuevoNombre);
            formData.append('paterno', nuevoPaterno);
            formData.append('materno', nuevoMaterno);

            fetch('conexion/editar_alumno.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: formData.toString()
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    row.cells[0].textContent = nuevaMatricula;
                    row.cells[1].textContent = nuevoNombre;
                    row.cells[2].textContent = nuevoPaterno;
                    row.cells[3].textContent = nuevoMaterno;
                    mostrarAlerta("Alumno actualizado correctamente.");
                } else {
                    mostrarAlerta(data.message || 'Error al actualizar.');
                }
            })
            .catch(() => mostrarAlerta("Error al actualizar."));
        }
    }
});

// Función de exportar
function exportarXLS() {
    window.location.href = 'conexion/exportar_alumnos_xls.php';
}

// Filtro de búsqueda por Nombre o Matrícula
buscarAlumnoInput.addEventListener('input', function() {
    const filtro = this.value.toLowerCase();
    const filas = studentTableBody.getElementsByTagName('tr');

    Array.from(filas).forEach(fila => {
        const matricula = fila.cells[0].textContent.toLowerCase();
        const nombre = fila.cells[1].textContent.toLowerCase();
        fila.style.display = (matricula.includes(filtro) || nombre.includes(filtro)) ? "" : "none";
    });
});

// Cargar tabla al iniciar
cargarAlumnosDesdeBaseDeDatos();
</script>

</body>
</html>
