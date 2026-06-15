<?php
// controladores/proveedores_eliminar.php
session_start();
require_once '../config/conexion.php';

if (isset($_GET['id']) && isset($_SESSION['rol']) && $_SESSION['rol'] === 'Administrador') {
    
    $id_proveedor = (int)$_GET['id'];

    try {
        $stmt = $pdo->prepare("DELETE FROM proveedores WHERE id_proveedor = :id");
        $stmt->execute(['id' => $id_proveedor]);

        $_SESSION['msg_prov_accion'] = "Proveedor eliminado del sistema correctamente.";
    } catch (PDOException $e) {
        // Captura matemática de error por llave foránea en cascada/restricción
        if ($e->getCode() === '23000' || $e->getCode() == 23000) {
            $_SESSION['msg_prov_accion'] = "No se puede eliminar este proveedor porque tiene productos registrados bajo su distribución. Primero remueva o edite dichos productos.";
        } else {
            $_SESSION['msg_prov_accion'] = "No se pudo completar la eliminación debido a un error de integridad.";
        }
    }
    header("Location: ../vms/proveedores.php");
    exit;
} else {
    header("Location: ../vms/dashboard.php");
    exit;
}