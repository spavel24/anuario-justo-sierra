<?php
session_start();
include("db.php");

if (!isset($_SESSION['email'])) {
    header("Location: ../usuarios.php");
    exit();
}

$email = $_SESSION['email'];
$new_password = $_POST['new_password'];
$confirm_password = $_POST['confirm_password'];

if ($new_password != $confirm_password) {
    echo "<script>alert('Las contraseñas no coinciden'); window.location.href='../login.php?cambiar=1';</script>";
    exit();
}

$query = "UPDATE usuarios SET password='$new_password' WHERE email='$email'";
if (mysqli_query($conexion, $query)) {
    echo "<script>alert('Contraseña actualizada correctamente'); window.location.href='../usuarios.php';</script>";
} else {
    echo "<script>alert('Error al actualizar contraseña'); window.location.href='../login.php?cambiar=1';</script>";
}
?>
