<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registro de Generaciones</title>
  <link rel="stylesheet" href="http://localhost:5173/public/css/usuarios.css">
  <style>
    .editar { background-color: #2980b9; color: white; padding: 5px 10px; margin: 2px; border: none; border-radius: 4px; }
    .eliminar { background-color: #c0392b; color: white; padding: 5px 10px; margin: 2px; border: none; border-radius: 4px; }

    /* Estilo del cuadro de búsqueda */
    #buscarGeneracion {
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
        <a href="carreras.php" class="navbar-btn">Carreras</a>
        <a href="admin.php" class="navbar-btn">Anuario</a>
        <a href="conexion/logoutAdmin.php" class="navbar-btn">Cerrar Sesión</a>
    </div>
</div>

<div class="main-container">
  <div class="form-container">
    <h2>Registro de Generaciones</h2>
    <form id="generacionForm">
      <input type="text" placeholder="ID de Generación" name="id_generacion" id="generacionId" required>
      <input type="text" placeholder="Periodo" name="periodo" id="generacionPeriodo" required>
      <button type="submit" class="submit-btn">Registrar</button>
      <p id="generacionMessage"></p>
    </form>
  </div>

  <div class="table-container">
    <h2>Lista de Generaciones</h2>

    <!-- Cuadro de búsqueda por ID -->
    <input type="text" id="buscarGeneracion" placeholder="Buscar por ID de Generación">

    <table id="generacionTable">
      <thead>
        <tr>
          <th>ID</th>
          <th>Periodo</th>
          <th>Acciones</th>
        </tr>
      </thead>
      <tbody></tbody>
    </table>
  </div>
</div>

<script>
const generacionForm = document.getElementById('generacionForm');
const generacionId = document.getElementById('generacionId');
const generacionPeriodo = document.getElementById('generacionPeriodo');
const generacionMessage = document.getElementById('generacionMessage');
const generacionTableBody = document.getElementById('generacionTable').getElementsByTagName('tbody')[0];
const buscarGeneracionInput = document.getElementById('buscarGeneracion');

// Cargar generaciones al inicio
document.addEventListener('DOMContentLoaded', cargarGeneraciones);

// Cargar desde PHP
function cargarGeneraciones() {
  fetch('conexion/obtener_generaciones.php')
    .then(response => response.json())
    .then(data => {
      generacionTableBody.innerHTML = '';
      data.forEach(generacion => añadirFilaGeneracion(generacion.clave_generacion, generacion.periodo));
    })
    .catch(error => console.error('Error:', error));
}

// Añadir fila
function añadirFilaGeneracion(id, periodo) {
  const newRow = generacionTableBody.insertRow();
  newRow.insertCell(0).textContent = id;
  newRow.insertCell(1).textContent = periodo;
  newRow.insertCell(2).innerHTML = `
    <button onclick="editarGeneracion('${id}', '${periodo}')" class="editar">Editar</button>
    <button onclick="eliminarGeneracion('${id}', this)" class="eliminar">Eliminar</button>`;
}

// Registrar nueva generación
generacionForm.addEventListener('submit', function(event) {
  event.preventDefault();
  const id_generacion = generacionId.value;
  const periodo = generacionPeriodo.value;

  const formData = new FormData();
  formData.append('id_generacion', id_generacion);
  formData.append('periodo', periodo);

  fetch('conexion/registro_generacion.php', {
    method: 'POST',
    body: formData
  })
  .then(response => response.text())
  .then(data => {
    generacionMessage.textContent = data;
    generacionMessage.style.color = "green";
    if (data.includes("Generación registrada correctamente")) {
      añadirFilaGeneracion(id_generacion, periodo);
      generacionForm.reset();
    }
  })
  .catch(error => {
    console.error('Error:', error);
    generacionMessage.textContent = "Error al registrar.";
    generacionMessage.style.color = "red";
  });
});

// Editar con prompt
function editarGeneracion(id, periodo) {
  const nuevaId = prompt("Nueva clave de generación:", id);
  if (nuevaId === null || nuevaId.trim() === "") return alert("La clave de generación no puede estar vacía.");

  const nuevoPeriodo = prompt("Nuevo periodo:", periodo);
  if (nuevoPeriodo === null || nuevoPeriodo.trim() === "") return alert("El periodo no puede estar vacío.");

  const formData = new URLSearchParams();
  formData.append('edit_id', id);
  formData.append('id_generacion', nuevaId);
  formData.append('periodo', nuevoPeriodo);

  fetch('conexion/editar_generacion.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body: formData.toString()
  })
  .then(response => response.text())
  .then(data => {
    alert(data);
    if (data.includes("actualizada correctamente")) actualizarFilaGeneracion(id, nuevaId, nuevoPeriodo);
  })
  .catch(() => alert("Ocurrió un error al actualizar."));
}

// Actualizar fila
function actualizarFilaGeneracion(idAnterior, nuevoId, nuevoPeriodo) {
  const rows = generacionTableBody.getElementsByTagName('tr');
  for (let row of rows) {
    const cells = row.getElementsByTagName('td');
    if (cells[0].textContent === idAnterior) {
      cells[0].textContent = nuevoId;
      cells[1].textContent = nuevoPeriodo;
      row.cells[2].innerHTML = `
        <button onclick="editarGeneracion('${nuevoId}', '${nuevoPeriodo}')" class="editar">Editar</button>
        <button onclick="eliminarGeneracion('${nuevoId}', this)" class="eliminar">Eliminar</button>`;
    }
  }
}

// Eliminar
function eliminarGeneracion(id, button) {
  if (!confirm("¿Eliminar generación " + id + "?")) return;

  const formData = new FormData();
  formData.append('delete_id', id);

  fetch('conexion/eliminar_generacion.php', {
    method: 'POST',
    body: formData
  })
  .then(response => response.text())
  .then(data => {
    alert(data);
    if (data.includes("eliminada correctamente")) {
      const row = button.closest('tr');
      generacionTableBody.removeChild(row);
    }
  })
  .catch(() => alert("Error al eliminar."));
}

// Filtro de búsqueda por ID
buscarGeneracionInput.addEventListener('input', function() {
  const filtro = this.value.toLowerCase();
  const filas = generacionTableBody.getElementsByTagName('tr');

  Array.from(filas).forEach(fila => {
    const id = fila.cells[0].textContent.toLowerCase(); // Buscar por ID (columna 0)
    fila.style.display = id.includes(filtro) ? "" : "none";
  });
});
</script>

</body>
</html>
