<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Usuarios</title>
    <link rel="stylesheet" href="http://localhost:5173/public/css/usuarios.css">
    <style>
/* Estilos para campos de formulario y select */
select, input[type="text"], input[type="password"] {
    width: 100%;
    padding: 12px;
    margin: 15px 0;
    border: 1px solid #ccc;
    border-radius: 8px;
    font-size: 16px;
    background-color: #f9f9f9;
}

select:focus, input:focus {
    border-color: #003057;
    outline: none;
}

label {
    display: flex;
    align-items: center;
    margin-top: 10px;
    font-size: 16px;
    color: #003057;
    gap: 10px;
}

/* Estilos para el mensaje de registro */
#registerMessage {
    margin-top: 15px;
    text-align: center;
    font-weight: bold;
    font-size: 16px;
}

/* Estilos de botones generales */
button {
    padding: 8px 12px;
    margin: 2px;
    border-radius: 6px;
    border: none;
    cursor: pointer;
}

/* Estilos específicos para los botones de la tabla */
.eliminar {
    background-color: #c0392b;
    color: white;
}

.editar {
    background-color: #2980b9;
    color: white;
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

/* Media Query para pantallas de hasta 1024px */
@media screen and (max-width: 1024px) {
    .main-container {
        flex-direction: column;
        align-items: center;
    }

    .form-container,
    .table-container {
        max-width: 90%;
        margin-bottom: 30px;
    }
}
    </style>
</head>
<body>

    <div class="navbar">
        <img src="http://localhost:5173/public/img/logo.png" alt="Logo de Ingeniería" class="navbar-logo">
        <h1 class="navbar-title">Anuario de Ingeniería</h1>
        <div class="navbar-links">
            <a href="alumnos.php" class="navbar-btn">Alumnos</a>
            <a href="carreras.php" class="navbar-btn">Carreras</a>
            <a href="generacion.php" class="navbar-btn">Generacion</a>
            <a href="admin.php" class="navbar-btn">Anuario</a>
            <a href="conexion/logoutAdmin.php" class="navbar-btn">Cerrar Sesión</a>
        </div>
    </div>

    <div class="main-container">
        <div class="form-container">
            <h2>Registro de Usuarios</h2>
            <form id="registerForm">
                <input type="text" placeholder="Email o Matrícula" name="email" id="registerEmail" required>
                <label style="display: flex; align-items: center; gap: 10px; margin-top: 10px;">
                    <input type="checkbox" id="omitirPassword" name="omitirPassword"> No establecer contraseña
                </label>
                <input type="password" placeholder="Password" name="password" id="registerPassword" required>
                <select name="tipo" id="registerTipo" required>
                    <option value="" disabled selected>Tipo de Usuario</option>
                    <option value="Alumno">Alumno</option>
                    <option value="Admin">Admin</option>
                </select>
                <label>
                    <input type="checkbox" name="activo" id="registerActivo"> Activo
                </label>
                <button type="submit" class="submit-btn">Registrar</button>
            </form>
            <div style="margin-top: 10px;">
                <button class="exportar-btn" onclick="exportarUsuariosXLS()">Exportar Usuarios .xls</button>
                <input type="file" id="importarUsuariosXLS" accept=".xls" style="display: none;">
            </div>
            <p id="registerMessage"></p>
        </div>

        <div class="table-container">
            <h2>Lista de Usuarios</h2>

            <!-- Cuadro de búsqueda -->
            <input type="text" id="buscarEmail" placeholder="Buscar por Email o Matrícula" style="width: 100%; padding: 10px; margin: 10px 0; border-radius: 6px; border: 1px solid #ccc;">

            <table id="userTable">
                <thead>
                    <tr>
                        <th>Email</th>
                        <th>Tipo</th>
                        <th>Activo</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $host = 'localhost';
                    $dbname = 'anuario';
                    $username = 'root';
                    $password = '';
                    try {
                        $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
                        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

                        $stmt = $pdo->query("SELECT email, tipo, activo FROM usuarios"); 
                        $usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);

                        foreach ($usuarios as $usuario) {
                            echo "<tr>";
                            echo "<td>" . htmlspecialchars($usuario['email']) . "</td>";
                            echo "<td>" . htmlspecialchars($usuario['tipo']) . "</td>";
                            echo "<td>" . ($usuario['activo'] ? 'Sí' : 'No') . "</td>";
                            echo "<td>
                                    <button class='editar' data-email='" . htmlspecialchars($usuario['email']) . "'>Editar</button>
                                    <button class='eliminar' data-email='" . htmlspecialchars($usuario['email']) . "'>Eliminar</button>
                                  </td>";
                            echo "</tr>";
                        }
                    } catch (PDOException $e) {
                        echo "Error: " . $e->getMessage();
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        const registerForm = document.getElementById('registerForm');
        const registerMessage = document.getElementById('registerMessage');
        const userTableBody = document.getElementById('userTable').getElementsByTagName('tbody')[0];
        const passwordInput = document.getElementById('registerPassword');
        const omitirPasswordCheckbox = document.getElementById('omitirPassword');
        const buscarInput = document.getElementById('buscarEmail');

        omitirPasswordCheckbox.addEventListener('change', function() {
            if (this.checked) {
                passwordInput.removeAttribute('required');
            } else {
                passwordInput.setAttribute('required', 'required');
            }
        });

        // Registro de usuarios
        registerForm.addEventListener('submit', function(event) {
            event.preventDefault();
            const formData = new FormData(registerForm);

            fetch('conexion/registro.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    registerMessage.textContent = data.message;
                    registerMessage.style.color = "green";
                    registerForm.reset();
                    const usuario = {
                        email: formData.get('email'),
                        tipo: formData.get('tipo'),
                        activo: formData.get('activo') ? 'Sí' : 'No'
                    };
                    añadirFilaTabla(usuario);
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

        function añadirFilaTabla(usuario) {
            const newRow = userTableBody.insertRow();
            newRow.insertCell(0).textContent = usuario.email;
            newRow.insertCell(1).textContent = usuario.tipo;
            newRow.insertCell(2).textContent = usuario.activo;
            newRow.insertCell(3).innerHTML = `
                <button class="editar" data-email="${usuario.email}">Editar</button>
                <button class="eliminar" data-email="${usuario.email}">Eliminar</button>`;
        }

        // Gestión de clic en Editar / Eliminar
        userTableBody.addEventListener('click', function(event) {
            const email = event.target.getAttribute('data-email');

            if (event.target.classList.contains('eliminar')) {
                if (confirm(`¿Eliminar usuario con email ${email}?`)) {
                    fetch('conexion/eliminar_usuario.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                        body: `delete_usuario=${email}`
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            event.target.closest('tr').remove();
                        } else {
                            alert("Error al eliminar.");
                        }
                    })
                    .catch(() => alert("Error al eliminar."));
                }
            }

            if (event.target.classList.contains('editar')) {
                const row = event.target.closest('tr');
                const currentEmail = row.cells[0].textContent;
                const currentTipo = row.cells[1].textContent;
                const currentActivo = row.cells[2].textContent === 'Sí';

                const nuevoEmail = prompt("Nuevo Email o Matrícula:", currentEmail);
                if (nuevoEmail !== null && nuevoEmail.trim() !== "") {
                    const nuevoTipo = prompt("Nuevo tipo (Alumno/Admin):", currentTipo);
                    if (nuevoTipo !== null && (nuevoTipo === "Alumno" || nuevoTipo === "Admin")) {
                        const nuevoActivo = confirm("¿Debe estar activo? Aceptar=Sí / Cancelar=No");

                        fetch('conexion/editar_usuario.php', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                            body: `email_anterior=${currentEmail}&nuevo_email=${nuevoEmail}&tipo=${nuevoTipo}&activo=${nuevoActivo ? 1 : 0}`
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                row.cells[0].textContent = nuevoEmail;
                                row.cells[1].textContent = nuevoTipo;
                                row.cells[2].textContent = nuevoActivo ? 'Sí' : 'No';
                            } else {
                                alert(data.message || "Error al editar.");
                            }
                        })
                        .catch(() => alert("Error al editar."));
                    } else if (nuevoTipo !== null) {
                        alert("Tipo no válido.");
                    }
                }
            }
        });

        // Función de exportar/importar
        function exportarUsuariosXLS() {
            window.location.href = 'conexion/exportar_usuarios_xls.php';
        }

        function importarUsuariosXLS() {
            const inputArchivoUsuarios = document.getElementById('importarUsuariosXLS');
            inputArchivoUsuarios.addEventListener('change', function(event) {
                const archivo = event.target.files[0];
                if (archivo) {
                    const formData = new FormData();
                    formData.append('archivo_xls_usuarios', archivo);
                    fetch('conexion/importar_usuarios_xls.php', {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            alert(data.message);
                        } else {
                            alert(data.message || 'Error al importar el archivo de usuarios.');
                        }
                    })
                    .catch(() => alert('Error al subir el archivo de usuarios.'));
                }
            });
            inputArchivoUsuarios.click();
        }

        // Filtro de búsqueda por Email
        buscarInput.addEventListener('input', function() {
            const filtro = this.value.toLowerCase();
            const filas = userTableBody.getElementsByTagName('tr');

            Array.from(filas).forEach(fila => {
                const email = fila.cells[0].textContent.toLowerCase();
                fila.style.display = email.includes(filtro) ? "" : "none";
            });
        });
    </script>

</body>
</html>
