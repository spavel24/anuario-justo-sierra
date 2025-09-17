<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Grupos</title>
    <link rel="stylesheet" href="css/grupos.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
            margin: 0;
            padding: 0;
        }

        .navbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background-color: #003057;
            padding: 10px 20px;
            color: white;
        }

        .navbar-logo {
            height: 40px;
        }

        .navbar-title {
            flex-grow: 1;
            text-align: center;
            margin: 0;
            font-size: 24px;
        }

        .navbar-links {
            display: flex;
            gap: 15px;
        }

        .navbar-btn {
            color: white;
            text-decoration: none;
            font-weight: bold;
        }

        .main-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-around;
            padding: 20px;
        }

        .form-container, .table-container {
            background-color: white;
            padding: 20px;
            margin: 10px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 45%;
            min-width: 300px;
        }

        input, select {
            width: 100%;
            margin-bottom: 10px;
            padding: 8px;
            font-size: 16px;
        }

        .submit-btn {
            background-color: #ea072c;
            color: white;
            border: none;
            padding: 10px;
            width: 100%;
            font-size: 16px;
            cursor: pointer;
            border-radius: 5px;
        }

        .submit-btn:hover {
            background-color: #c30625;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
            text-align: center;
        }

        th {
            background-color: #003057;
            color: white;
        }

        img {
            border-radius: 50%;
            object-fit: cover;
        }

        #registerMessage {
            margin-top: 10px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <img src="img/logo.png" alt="Logo de Ingeniería" class="navbar-logo">
        <h1 class="navbar-title">Anuario UJS</h1>
        <div class="navbar-links">
            <a href="usuarios.php" class="navbar-btn">Usuarios</a>
            <a href="carreras.php" class="navbar-btn">Carreras</a>
            <a href="generacion.php" class="navbar-btn">Generación</a>
            <a href="admin.php" class="navbar-btn">Anuario</a>
            <a href="login.php" class="navbar-btn">Cerrar Sesión</a>
        </div>
    </div>

    <div class="main-container">
        <div class="form-container">
            <h2>Grupos - Relaciones</h2>
            <form id="registerForm" enctype="multipart/form-data">
                <input type="text" name="nombre" id="registerNombre" placeholder="Nombre del Alumno" required>

                <select name="generacion" id="registerGeneracion" required>
                    <option value="" disabled selected>Seleccione una Generación</option>
                </select>

                <select name="carrera" id="registerCarrera" required>
                    <option value="" disabled selected>Clave de Carrera</option>
                </select>

                <select name="matricula" id="registerMatricula" required>
                    <option value="" disabled selected>Matrícula Alumno</option>
                </select>

                <input type="file" name="imagen" id="registerImagen" accept="image/*" required>

                <button type="submit" class="submit-btn">Registrar Grupo</button>
                <div id="registerMessage"></div>
            </form>
        </div>

        <div class="table-container">
            <h2>Grupos Registrados</h2>
            <table>
                <thead>
                    <tr>
                        <th>Imagen</th>
                        <th>Generación</th>
                        <th>Carrera</th>
                        <th>Matrícula</th>
                        <th>Nombre</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody id="groupTableBody">
                    <!-- Los grupos se cargarán aquí dinámicamente -->
                </tbody>
            </table>
        </div>
    </div>

    <script>
        // Función para cargar los datos de los combobox
            async function cargarDatosGrupos() {
        try {
            const response = await fetch('conexion/agregar_grupos.php');
            const data = await response.json();

            // Cargar generaciones
            const generacionSelect = document.getElementById('registerGeneracion');
            generacionSelect.innerHTML = '<option value="" disabled selected>Seleccione una Generación</option>';
            data.generaciones.forEach(item => {
                generacionSelect.innerHTML += `<option value="${item.id_generacion}">${item.clave_generacion}</option>`;
            });

            // Cargar carreras
            const carreraSelect = document.getElementById('registerCarrera');
            carreraSelect.innerHTML = '<option value="" disabled selected>Clave de Carrera</option>';
            data.carreras.forEach(item => {
                carreraSelect.innerHTML += `<option value="${item.clave_carrera}">${item.clave_carrera}</option>`;
            });

            // Cargar alumnos
            const alumnoSelect = document.getElementById('registerMatricula');
            alumnoSelect.innerHTML = '<option value="" disabled selected>Matrícula Alumno</option>';
            data.alumnos.forEach(item => {
                alumnoSelect.innerHTML += `<option value="${item.matricula_alumno}">${item.matricula_alumno}</option>`;
            });

        } catch (error) {
            console.error('Error al cargar datos:', error);
        }
    }


        // Función para cargar los grupos registrados
        async function cargarGrupos() {
            try {
                const response = await fetch('conexion/obtener_grupos.php');
                const data = await response.json();
                const tableBody = document.getElementById('groupTableBody');
                tableBody.innerHTML = '';
                if (Array.isArray(data) && data.length > 0) {
                    data.forEach(item => {
                        const row = document.createElement('tr');
                        row.innerHTML = `
                            <td><img src="uploads/${item.imagen}" alt="${item.nombre}" style="width: 50px; height: 50px;"></td>
                            <td>${item.id_generacion}</td>
                            <td>${item.clave_carrera}</td>
                            <td>${item.matricula_alumno}</td>
                            <td>${item.nombre}</td>
                            <td><button onclick="eliminarGrupo('${item.matricula_alumno}')">Eliminar</button></td>
                        `;
                        tableBody.appendChild(row);
                    });
                } else {
                    tableBody.innerHTML = '<tr><td colspan="6">No hay grupos registrados</td></tr>';
                }
            } catch (error) {
                console.error('Error al cargar grupos:', error);
            }
        }

        // Función para eliminar un grupo
        async function eliminarGrupo(id) {
            try {
                const response = await fetch(`conexion/eliminar_grupo.php?id=${id}`, {
                    method: 'DELETE'
                });
                const data = await response.json();
                if (data.success) {
                    alert('Grupo eliminado correctamente');
                    cargarGrupos();
                } else {
                    alert('No se pudo eliminar el grupo');
                }
            } catch (error) {
                console.error('Error al eliminar grupo:', error);
            }
        }

        // Cargar los datos de los combobox y los grupos registrados al cargar la página
        window.onload = function () {
            cargarDatosGrupos();
            cargarGrupos();

            const registerForm = document.getElementById('registerForm');
            registerForm.addEventListener('submit', async function (e) {
                e.preventDefault();
                const formData = new FormData(registerForm);

                try {
                    const response = await fetch('conexion/insertar_grupo.php', {
                        method: 'POST',
                        body: formData
                    });

                    const result = await response.json();
                    const messageElement = document.getElementById('registerMessage');
                    
                    if (result.success) {
                        messageElement.textContent = result.message;
                        messageElement.style.color = 'green';
                        registerForm.reset();
                        cargarGrupos();
                    } else {
                        messageElement.textContent = result.message;
                        messageElement.style.color = 'red';
                    }
                } catch (error) {
                    console.error('Error al registrar grupo:', error);
                    document.getElementById('registerMessage').textContent = 'Error al registrar alumno';
                }
                
            });
        };
    </script>
</body>
</html>
