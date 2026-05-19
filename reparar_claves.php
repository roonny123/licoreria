<?php
// reparar_claves.php
require_once 'config/conexion.php';

try {
    // Generamos el hash nativo exacto para la contraseña '123456'
    $nueva_clave_hash = password_hash('123456', PASSWORD_DEFAULT);

    // Actualizamos a todos los usuarios con este hash nativo generado por tu XAMPP
    $stmt = $pdo->prepare("UPDATE usuarios SET clave_seguridad = :clave");
    $stmt->execute(['clave' => $nueva_clave_hash]);

    echo "<h3>¡Contraseñas reparadas con éxito!</h3>";
    echo "El nuevo hash generado e inyectado es: <code>" . $nueva_clave_hash . "</code><br><br>";
    echo "<a href='vms/login.php'>Ir al Login e intentar de nuevo</a>";

} catch (PDOException $e) {
    die("Error al reparar las claves: " . $e->getMessage());
}
?>