<?php
// controladores/proveedores_editar_control.php
session_start();
require_once '../config/conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['rol']) && $_SESSION['rol'] === 'Administrador') {
    
    $id_proveedor = (int)$_POST['id_proveedor'];
    $razon_social = trim($_POST['razon_social']);
    $telefono     = trim($_POST['contacto_telefono']);

    if ($id_proveedor <= 0 || empty($razon_social)) {
        header("Location: ../vms/proveedores.php");
        exit;
    }

    try {
        $stmt = $pdo->prepare("UPDATE proveedores SET razon_social = :razon, contacto_telefono = :tel WHERE id_proveedor = :id");
        $stmt->execute([
            'razon' => $razon_social,
            'tel'   => !empty($telefono) ? $telefono : null,
            'id'    => $id_proveedor
        ]);

        $_SESSION['msg_prov_accion'] = "Datos del proveedor actualizados con éxito.";
        header("Location: ../vms/proveedores.php");
        exit;

    } catch (PDOException $e) {
        die("Error crítico al actualizar proveedor: " . $e->getMessage());
    }
} else {
    header("Location: ../vms/dashboard.php");
    exit;
}