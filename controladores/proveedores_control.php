<?php
// controladores/proveedores_control.php
session_start();
require_once '../config/conexion.php';

// Seguridad: Validar método e identidad del rol ejecutor
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['rol']) && $_SESSION['rol'] === 'Administrador') {
    
    $razon_social = trim($_POST['razon_social']);
    $telefono     = trim($_POST['telefono']);

    if (empty($razon_social)) {
        header("Location: ../vms/proveedores.php");
        exit;
    }

    try {
        // Consulta preparada para insertar de manera segura
        $stmt = $pdo->prepare("INSERT INTO proveedores (razon_social, contacto_telefono) VALUES (:razon_social, :telefono)");
        $stmt->execute([
            'razon_social' => $razon_social,
            'telefono'     => !empty($telefono) ? $telefono : null
        ]);

        $_SESSION['msg_proveedor'] = "Proveedor registrado correctamente.";
        header("Location: ../vms/proveedores.php");
        exit;

    } catch (PDOException $e) {
        die("Error crítico al guardar proveedor: " . $e->getMessage());
    }

} else {
    header("Location: ../vms/dashboard.php");
    exit;
}