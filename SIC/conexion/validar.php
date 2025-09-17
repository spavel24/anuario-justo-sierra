<?php
session_start();
include("db.php");

$email = $_POST['email'];
$password = $_POST['password'];

$query = "SELECT * FROM usuarios WHERE email='$email' AND password='$password'";
$result = mysqli_query($conexion, $query);

if (mysqli_num_rows($result) == 1) {
    $_SESSION['email'] = $email;

    // Si la contraseña es "anuarioujs"
    if ($password === 'anuarioujs') {
        header("Location: ../index.php?cambiar=1");
    } else {
        header("Location: ../home.php");
    }
    exit();
} else {
    header("Location: ../index.php?error=1");
    exit();
}
?>

