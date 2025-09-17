// Obtener los elementos del DOM
const registerLink = document.getElementById('openRegister');
const registerModal = document.getElementById('registerModal');
const closeRegister = document.getElementById('closeRegister');
const registerForm = document.getElementById('registerForm');
const registerEmail = document.getElementById('registerEmail');
const registerPassword = document.getElementById('registerPassword');  // Obtener el campo de contraseña
const registerMessage = document.getElementById('registerMessage');

// Abrir el modal de registro cuando se haga clic en el enlace "Regístrate"
registerLink.addEventListener('click', function(event) {
    event.preventDefault();  // Prevenir que el enlace realice su acción por defecto
    registerModal.style.display = 'flex';  // Mostrar el modal con flexbox para centrar el contenido
});

// Cerrar el modal de registro cuando se haga clic en la "X"
closeRegister.addEventListener('click', function() {
    registerModal.style.display = 'none';  // Ocultar el modal
});

// Cerrar el modal si el usuario hace clic fuera del contenido del modal
window.addEventListener('click', function(event) {
    if (event.target == registerModal) {
        registerModal.style.display = 'none';  // Ocultar el modal si se hace clic fuera
    }
});

/* Función para validar que el input tenga exactamente 6 caracteres numéricos */
function validarCodigo(codigo) {
    return /^\d{6}$/.test(codigo);
}

// Evento para restringir la entrada del campo a solo números y 6 dígitos
registerEmail.addEventListener('input', function() {
    this.value = this.value.replace(/\D/g, ''); // Elimina cualquier carácter que no sea número
    if (this.value.length > 6) {
        this.value = this.value.slice(0, 6); // Limita a 6 caracteres
    }
});

// Evento para validar el formulario de registro
registerForm.addEventListener('submit', function(event) {
    event.preventDefault();  // Evitar que el formulario se envíe directamente

    const email = registerEmail.value;
    const password = registerPassword.value;  // Obtener el valor de la contraseña

    // Validar si el código contiene exactamente 6 caracteres numéricos
    if (!validarCodigo(email)) {
        registerMessage.textContent = "El código debe tener exactamente 6 dígitos numéricos.";
        registerMessage.style.color = "red";
        return;
    }

    // Si la validación es correcta, proceder con el envío del formulario
    registerMessage.textContent = "Registrando...";
    registerMessage.style.color = "green";

    // Enviar los datos a registro.php usando fetch
    const formData = new FormData();
    formData.append('email', email);
    formData.append('password', password);

    fetch('conexion/registro.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.text())
    .then(data => {
        registerMessage.textContent = data;  // Mostrar el mensaje del servidor
    })
    .catch(error => {
        console.error('Error:', error);
        registerMessage.textContent = "Ocurrió un error durante el registro.";
        registerMessage.style.color = "red";
    });
});
