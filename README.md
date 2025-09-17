# Anuario Escolar Digital

Sistema web para gestionar y visualizar un anuario escolar digital, con inicio de sesión mediante matrícula y un panel administrativo para administrar los registros de alumnos.

## Características

* Inicio de sesión seguro con matrícula de estudiante.
* Panel administrativo que permite:
    * Crear, editar y eliminar alumnos, carreras y generaciones.
* Filtros dinámicos por carrera y generación.
* Gestión de fotos de los alumnos.
* Interfaz responsiva para escritorio y dispositivos móviles.
* Seguridad básica con sesiones y tokens CSRF.

---
## Tecnologías utilizadas

**Frontend:** HTML5, CSS3, JavaScript Modular (ES6)
**Backend:** PHP
**Base de datos:** MySQL / MariaDB
**Desarrollo local:** XAMPP, Node.js, npm, Vite
**Control de versiones:** Git & GitHub
**JavaScript adicional:** Fetch API, FormData, modales, filtros
**Seguridad:** Sesiones PHP, tokens CSRF

---
## Instalación y ejecución

Sigue estos pasos para levantar el proyecto en tu máquina local:

### 1. Instalar herramientas necesarias

1.  Descarga e instala **XAMPP** desde https://www.apachefriends.org.
2.  Descarga e instala **Node.js y npm** desde https://nodejs.org.
3.  Clona este proyecto desde GitHub o descárgalo como ZIP y descomprímelo en tu computadora.

### 2. Configurar XAMPP

1.  Abre el **Panel de Control de XAMPP**.
2.  Inicia **Apache** y **MySQL**.
3.  Copia la carpeta del proyecto dentro del directorio `htdocs` de XAMPP.
    **Ejemplo:** `C:\xampp\htdocs\anuariovite`

### 3. Configurar la base de datos

1.  Abre **phpMyAdmin** en `http://localhost/phpmyadmin`.
2.  Crea una nueva base de datos llamada: `anuario`.
3.  Importa el archivo SQL ubicado en la carpeta `db`: `anuario.sql`.
4.  Verifica que todas las tablas y datos se hayan creado correctamente.

### 4. Instalar dependencias de Vite

1.  Abre una terminal o CMD dentro de la carpeta raíz del proyecto.
2.  Ejecuta el siguiente comando:

    ```bash
    npm install
    ```

### 5. Levantar el servidor de desarrollo Vite

1.  En la misma terminal, ejecuta:

    ```bash
    npm run dev
    ```

    Esto levantará un servidor local (por ejemplo `http://localhost:5173`) que servirá los archivos JS y CSS con Vite.

### 6. Acceder al proyecto

1.  Abre tu navegador y entra con:

    http://localhost/anuario-vite-php-main/SIC/index.php

2.  Ingresa con la matrícula de estudiante o accede al panel administrativo según tu usuario.