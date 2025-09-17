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
    <title>Admin</title>
    <link rel="stylesheet" href="http://localhost:5173/public/css/admin.css">
    <style>
        /* Estilos existentes ... */
        .foto-overlay {
            display: none;
            position: absolute;
            top: 0;
            left: 0;
            background-color: rgba(0, 0, 0, 0.5);
            color: white;
            padding: 10px;
            border-radius: 5px;
            cursor: pointer;
        }
        .tarjeta-imagen {
            position: relative;
            display: inline-block;
        }
        .tarjeta-imagen:hover .foto-overlay {
            display: block;
        }
        .input-foto {
            display: none;
        }
        .tarjeta img {
            max-width: 150px;
            max-height: 150px;
            object-fit: cover;
        }

        #btn-descargar {
            display: inline-block;
            padding: 10px 20px;
            background-color: #003057;
            color: white;
            text-align: center;
            text-decoration: none;
            border-radius: 5px;
            position: fixed;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            font-size: 16px;
        }

        #btn-descargar:hover {
            background-color: #e63946;
        }

        .carousel-container {
            width: 80%;
            max-width: 800px;
            margin: 20px auto;
            overflow: hidden;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
            position: relative;
        }

        .carousel {
            display: flex;
            transition: transform 0.5s ease-in-out;
            width: 300%;
        }

        .carousel img {
            width: 100%;
            height: 400px;
            object-fit: cover;
        }

        .carousel-btn {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background-color: rgba(0, 0, 0, 0.5);
            color: white;
            border: none;
            padding: 10px 15px;
            cursor: pointer;
            font-size: 20px;
            border-radius: 50%;
        }

        .prev {
            left: 0;
        }

        .next {
            right: 0;
        }

        .carousel-btn:hover {
            background-color: rgba(0, 0, 0, 0.8);
        }

        .navbar {
            background-color: #003057;
            padding: 10px 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: white;
        }

        .navbar img {
            width: 40px;
            height: auto;
        }

        .navbar h1 {
            flex-grow: 1;
            text-align: center;
        }

        .navbar-btn {
            color: white;
            margin: 0 10px;
            text-decoration: none;
            font-weight: bold;
        }

        .navbar-btn:hover {
            text-decoration: underline;
        }

        .bienvenida {
            text-align: center;
            margin: 20px;
        }

        .selector-filtros {
            display: flex;
            justify-content: space-around;
            margin: 20px 0;
        }

        .selector-filtros select {
            padding: 8px;
            font-size: 16px;
            border-radius: 5px;
        }

        .tarjetas-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-around;
            margin: 20px 0;
        }

        .tarjeta {
            width: 250px;
            margin: 10px;
            background-color: #f5f5f5;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            text-align: center;
        }

        .tarjeta-agregar {
                width: 150px;
                margin: 30px;
                background-image: url('http://localhost:5173/public/img/agregar.png');
                background-size: contain;
                background-repeat: no-repeat;
                background-position: center;
                border-radius: 50px;
                box-shadow: 3px 3px 5px #003057;                display: flex;
                justify-content: center;
                align-items: center;
                font-size: 0;
                color: transparent;
                cursor: pointer;
                height: 100px;
                transition: transform 0.2s ease-in-out, box-shadow 0.3s ease;
                border: 2px solid #ddd;
            }

            .tarjeta-agregar span {
                display: none;
            }

            .tarjeta-agregar:hover {
                transform: scale(1.05);
                box-shadow: 0 6px 12px rgba(0, 255, 51, 0.99)
            }

            .tarjeta-agregar:active {
                transform: scale(0.95);
            }

        .tarjeta-datos {
            padding: 10px;
        }

        .tarjeta h3 {
            margin: 10px 0;
        }

        .selector {
            display: flex;
            gap: 20px;
            margin-top: 20px;
        }

        .selector-carrera, .selector-generacion {
            width: 48%;
        }

        .selector select {
            width: 100%;
            padding: 10px;
            font-size: 16px;
            border: 1px solid #003057;
            border-radius: 5px;
            background-color: #fff;
            color: #003057;
        }

        option {
            padding: 10px;
        }

        /* Estilos para la ventana modal */
        .modal {
            display: none; /* Hidden by default */
            position: fixed; /* Stay in place */
            z-index: 1; /* Sit on top */
            left: 0;
            top: 0;
            width: 100%; /* Full width */
            height: 100%; /* Full height */
            overflow: auto; /* Enable scroll if needed */
            background-color: rgba(0,0,0,0.4); /* Black w/ opacity */
        }

        .modal-content {
            background-color: #fefefe;
            margin: 15% auto; /* 15% from the top and centered */
            padding: 20px;
            border: 1px solid #888;
            width: 80%; /* Could be more or less, depending on screen size */
            border-radius: 10px;
            position: relative;
        }

        .close-button {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
        }

        .close-button:hover,
        .close-button:focus {
            color: black;
            text-decoration: none;
            cursor: pointer;
        }

        .modal-input {
            width: 100%;
            padding: 10px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
            font-size: 16px;
        }

        .modal-button {
            background-color: #003057;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }

        .modal-button:hover {
            background-color: #e63946;
        }

        .modal-select {
            width: 100%;
            padding: 10px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
            font-size: 16px;
        }

        .eliminar-alumno-btn {
            background-color: #e63946;
            color: white;
            border: none;
            padding: 8px 12px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            margin-top: 10px;
        }

        .eliminar-alumno-btn:hover {
            background-color: #c41c2b;
        }

        .footer {
            background-color: #002147; /* Azul institucional */
            color: #ffffff;
            text-align: center;
            padding: 20px 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            font-size: 14px;
            box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.1);
        }

        .footer p {
            margin: 0;
        }

        .modal-file-input {
            width: 100%;
            padding: 10px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
            font-size: 16px;
        }
        
    </style>
</head>
<body>
    <div class="navbar">
        <h1 id="title">Vista de Anuario como Admin</h1>
        <div class="menu">
            <a href="alumnos.php" class="navbar-btn">Alumnos</a>
            <a href="usuarios.php" class="navbar-btn">Usuarios</a>
            <a href="generacion.php" class="navbar-btn">Generaciones</a>
            <a href="carreras.php" class="navbar-btn">Carreras</a>
            <a href="conexion/logoutAdmin.php" class="navbar-btn">Cerrar Sesión</a>
        </div>
    </div>

    <div class="bienvenida">
        <h2>Bienvenido/a ADMIN, <?php echo htmlspecialchars($email); ?></h2>
    </div>

<div class="selector">
        <div class="selector-carrera">
            <select id="select-carrera">
                <option value="" disabled selected>Elige una carrera</option>
            </select>
        </div>

        <div class="selector-generacion">
            <select id="select-generacion">
                <option value="" disabled selected>Elige una generación</option>
            </select>
        </div>
    </div>

    <div id="tarjetas-resultados" class="tarjetas-container">
        <div class="tarjeta-agregar" id="agregar-alumno-tarjeta">
            <span>+</span> Agregar Alumno
        </div>
    </div>

    <div id="modal-agregar-alumno" class="modal">
        <div class="modal-content">
            <span class="close-button">&times;</span>
            <h2>Agregar Nuevo Alumno</h2>
            <label for="nombre-alumno">Nombre:</label>
            <input type="text" id="nombre-alumno" class="modal-input">
            <label for="matricula-alumno">Matrícula:</label>
            <select id="matricula-alumno" class="modal-select">
                <option value="" disabled selected>Seleccionar Matrícula</option>
            </select>
            <label for="foto-alumno">Foto:</label>
            <input type="file" id="foto-alumno" class="modal-file-input" accept=".png,.jpg,.jpeg">
            <button id="guardar-alumno" class="modal-button">Guardar Alumno</button>
        </div>
    </div>

    <script>
        const modalAgregarAlumno = document.getElementById('modal-agregar-alumno');
        const cerrarModalBtn = modalAgregarAlumno.querySelector('.close-button');
        const guardarAlumnoBtn = document.getElementById('guardar-alumno');
        const nombreInput = document.getElementById('nombre-alumno');
        const matriculaSelect = document.getElementById('matricula-alumno');
        const fotoInput = document.getElementById('foto-alumno');
        const selectCarrera = document.getElementById('select-carrera');
        const selectGeneracion = document.getElementById('select-generacion');
        const tarjetasContainer = document.getElementById('tarjetas-resultados');

        // Crear la tarjeta de agregar alumno una sola vez
        const tarjetaAgregarHTML = `
            <div class="tarjeta-agregar" id="agregar-alumno-tarjeta">
                <span>+</span> Agregar Alumno
            </div>
        `;

        function agregarEventoAgregarAlumno() {
            const agregarAlumnoTarjeta = document.getElementById('agregar-alumno-tarjeta');
            if (agregarAlumnoTarjeta) {
                agregarAlumnoTarjeta.addEventListener('click', () => {
                    const carreraSeleccionada = selectCarrera.value;
                    const generacionSeleccionada = selectGeneracion.value;

                    fetch('conexion/matricula.php')
                        .then(response => response.json())
                        .then(data => {
                            matriculaSelect.innerHTML = '<option value="" disabled selected>Seleccionar Matrícula</option>';
                            data.forEach(matricula => {
                                const option = document.createElement('option');
                                option.value = matricula.matricula;
                                option.textContent = matricula.matricula;
                                matriculaSelect.appendChild(option);
                            });
                            modalAgregarAlumno.style.display = "block";
                        })
                        .catch(error => console.error('Error al cargar las matrículas:', error));
                });
            }
        }

        // Inicializar la tarjeta de agregar al cargar la página
        tarjetasContainer.innerHTML = tarjetaAgregarHTML;
        agregarEventoAgregarAlumno();

        window.addEventListener('load', () => {
            // Cargar generaciones
            fetch('conexion/obtener_periodo.php')
                .then(response => response.json())
                .then(data => {
                    const selectGeneracion = document.getElementById('select-generacion');
                    data.forEach(generacion => {
                        const option = document.createElement('option');
                        option.value = generacion.clave_generacion;
                        option.textContent = `${generacion.clave_generacion} - ${generacion.periodo}`;
                        selectGeneracion.appendChild(option);
                    });
                })
                .catch(error => console.error('Error al cargar las generaciones:', error));

            // Cargar carreras
            fetch('conexion/obtener_carreras.php')
                .then(response => response.json())
                .then(data => {
                    const selectCarrera = document.getElementById('select-carrera');
                    data.forEach(carrera => {
                        const option = document.createElement('option');
                        option.value = carrera.clave;
                        option.textContent = carrera.nombre;
                        selectCarrera.appendChild(option);
                    });
                })
                .catch(error => console.error('Error al cargar las carreras:', error));
        });

        // Cerrar modal al hacer clic en la "x"
        cerrarModalBtn.addEventListener('click', () => {
            modalAgregarAlumno.style.display = "none";
            nombreInput.value = '';
            matriculaSelect.value = '';
            fotoInput.value = ''; // Limpiar el campo de archivo
        });

        // Cerrar modal si se hace clic fuera de la ventana
        window.addEventListener('click', (event) => {
            if (event.target == modalmodalAgregarAlumno) {
                modalAgregarAlumno.style.display = "none";
                nombreInput.value = '';
                matriculaSelect.value = '';
                fotoInput.value = ''; // Limpiar el campo de archivo
            }
        });

        // Guardar alumno
        guardarAlumnoBtn.addEventListener('click', () => {
            const nombre = nombreInput.value.trim();
            const matricula = matriculaSelect.value;
            const carrera = selectCarrera.value;
            const generacion = selectGeneracion.value;
            const fotoArchivo = fotoInput.files[0];

            if (!nombre) {
                alert('Por favor, ingresa el nombre del alumno.');
                return;
            }
            if (!matricula) {
                alert('Por favor, selecciona una matrícula.');
                return;
            }

            const formData = new FormData();
            formData.append('nombre', nombre);
            formData.append('matricula_alumno', matricula);
            formData.append('clave_carrera', carrera);
            formData.append('id_generacion', generacion);
            if (fotoArchivo) {
                formData.append('foto', fotoArchivo);
            }

            fetch('conexion/guardar_alumno_grupo.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Alumno agregado correctamente.');
                    modalAgregarAlumno.style.display = "none";
                    nombreInput.value = '';
                    matriculaSelect.value = '';
                    fotoInput.value = ''; // Limpiar el campo de archivo
                    filtrarRegistros(); // Recargar los registros para mostrar el nuevo alumno
                } else {
                    alert('Error al guardar el alumno: ' + data.message);
                }
            })
            .catch(error => console.error('Error al guardar el alumno:', error));
        });

        selectCarrera.addEventListener('change', filtrarRegistros);
        selectGeneracion.addEventListener('change', filtrarRegistros);

        function eliminarAlumnoGrupo(matricula) {
            fetch('conexion/eliminar_alumno_grupo.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `matricula_alumno=${matricula}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Alumno eliminado correctamente.');
                    filtrarRegistros(); // Recargar los registros para actualizar la vista
                } else {
                    alert('Error al eliminar el alumno: ' + data.message);
                }
            })
            .catch(error => console.error('Error al eliminar el alumno:', error));
        }

        function filtrarRegistros() {
            const carrera = selectCarrera.value;
            const generacion = selectGeneracion.value;

            // Limpiar el contenedor
            tarjetasContainer.innerHTML = '';

            // Insertar la tarjeta de agregar SIEMPRE al principio
            tarjetasContainer.innerHTML = tarjetaAgregarHTML;
            agregarEventoAgregarAlumno(); // Re-adjuntar el evento al nuevo elemento

            if (!carrera || !generacion) {
                return; // No buscar registros si no hay filtros
            }

            fetch(`conexion/obtener_registros.php?carrera=${carrera}&generacion=${generacion}`)
                .then(response => response.json())
                .then(data => {
                    if (data.length > 0) {
                        // **Validación para mostrar en orden alfabético:**
                        data.sort((a, b) => {
                            const nombreA = a.nombre.toUpperCase();
                            const nombreB = b.nombre.toUpperCase();
                            if (nombreA < nombreB) {
                                return -1;
                            }
                            if (nombreA > nombreB) {
                                return 1;
                            }
                            return 0;
                        });

                        data.forEach(item => {
                            const tarjeta = document.createElement('div');
                            tarjeta.classList.add('tarjeta');
                            tarjeta.innerHTML = `
                                <div class="tarjeta-imagen">
                                    <img src="${item.imagen ? `uploads/${item.imagen}` : 'img/usuario.png'}" alt="Foto de ${item.nombre}" />
                                    <div class="foto-overlay">Editar foto</div>
                                    <input type="file" class="input-foto" id="foto_${item.matricula_alumno}" data-matricula="${item.matricula_alumno}" accept=".png,.jpg,.jpeg" />
                                </div>
                                <div class="tarjeta-datos">
                                    <h3>${item.nombre}</h3>
                                    <p><strong>Generación:</strong> ${item.id_generacion}</p>
                                    <p><strong>Carrera:</strong> ${item.clave_carrera}</p>
                                    <p><strong>Matrícula:</strong> ${item.matricula_alumno}</p>
                                    <button class="eliminar-alumno-btn" data-matricula="${item.matricula_alumno}">Eliminar</button>
                                </div>
                            `;
                            tarjetasContainer.appendChild(tarjeta);

                            // Event listener para el botón de eliminar
                            const eliminarBtn = tarjeta.querySelector('.eliminar-alumno-btn');
                            eliminarBtn.addEventListener('click', function() {
                                const matriculaEliminar = this.dataset.matricula;
                                if (confirm(`¿Estás seguro de que quieres eliminar al alumno con matrícula ${matriculaEliminar}?`)) {
                                    eliminarAlumnoGrupo(matriculaEliminar);
                                }
                            });

                            const inputFoto = tarjeta.querySelector('.input-foto');
                            inputFoto.addEventListener('change', function () {
                                const file = this.files[0];
                                const allowedExtensions = ['image/png', 'image/jpeg'];
                                if (!allowedExtensions.includes(file.type)) {
                                    alert('Solo se permiten imágenes en formato .png, .jpg o .jpeg');
                                    this.value = '';
                                    return;
                                }

                                const formData = new FormData();
                                formData.append('foto', file);
                                formData.append('matricula', this.dataset.matricula);

                                fetch('conexion/actualizar_imagen.php', {
                                    method: 'POST',
                                    body: formData
                                })
                                .then(response => response.json())
                                .then(data => {
                                    if (data.success) {
                                        alert(data.message);
                                        const tarjetaImagen = this.closest('.tarjeta-imagen').querySelector('img');
                                        tarjetaImagen.src = `uploads/${data.nombre_archivo}?t=${new Date().getTime()}`;
                                    } else {
                                        alert('Error: ' + data.message);
                                    }
                                })
                                .catch(error => console.error('Error al subir la foto:', error));
                            });

                            tarjeta.querySelector('.tarjeta-imagen').addEventListener('click', function () {
                                inputFoto.click();
                            });
                        });
                    } else {
                        const mensajeNoResultados = document.createElement('p');
                        mensajeNoResultados.textContent = 'No se encontraron alumnos para esta carrera y generación.';
                        tarjetasContainer.appendChild(mensajeNoResultados);
                    }
                })
                .catch(error => console.error('Error al cargar registros:', error));
        };

        // Carrusel de imágenes (sin cambios)
        let slideIndex = 0;
        const slides = document.querySelectorAll('.carousel img');
        const totalSlides = slides.length;

        function showSlide(n) {
            if (n < 0) {
                slideIndex = totalSlides - 1;
            } else if (n >= totalSlides) {
                slideIndex = 0;
            }
            document.querySelector('.carousel').style.transform = `translateX(-${slideIndex * 100}%)`;
        }

        function moveSlide(direction) {
            slideIndex += direction;
            showSlide(slideIndex);
        }
    </script>
</body>
</html>