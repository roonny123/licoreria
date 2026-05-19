<?php
// config/conexion.php

$host = "localhost";
$db   = "licoreria_db";
$user = "root";
$pass = ""; // Por defecto en XAMPP viene vacío
$charset = "utf8";

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

// Opciones de configuración para un entorno de desarrollo estricto
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Lanza errores si la consulta falla
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Retorna los datos como arrays asociativos
    PDO::ATTR_EMULATE_PREPARES   => false,                  // Usa consultas preparadas reales de MySQL
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    // Si la conexión falla, detenemos el proceso y mostramos el error técnico
    die("Error crítico de conexión a la base de datos: " . $e->getMessage());
}
?>