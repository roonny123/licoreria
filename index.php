<?php
// index.php

// Iniciamos la sesión para comprobar si el usuario ya está logueado en el navegador
session_start();

if (isset($_SESSION['id_usuario'])) {
    // Si ya inició sesión antes, lo mandamos al panel principal
    header("Location: vms/dashboard.php");
} else {
    // Si no ha iniciado sesión, lo obligamos a ir al Login
    header("Location: vms/login.php");
}
exit;
?>