<?php
// controladores/logout.php
session_start();

// Vaciamos todas las variables de sesión
$_SESSION = array();

// Si se desea destruir la cookie de sesión del navegador, la borramos
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Finalmente, destruimos la sesión en el servidor
session_destroy();

// Redirigimos al usuario al login limpio
header("Location: ../vms/login.php");
exit;
?>