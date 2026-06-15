<?php
// controladores/productos_eliminar.php
session_start();
require_once '../config/conexion.php';

if (isset($_GET['id']) && isset($_SESSION['rol']) && $_SESSION['rol'] === 'Administrador') {
    
    $id_producto = (int)$_GET['id'];

    try {
        $stmt = $pdo->prepare("DELETE FROM productos WHERE id_producto = :id");
        $stmt->execute(['id' => $id_producto]);

        $_SESSION['msg_prod_accion'] = "Producto removido del catálogo de forma exitosa.";
    } catch (PDOException $e) {
        // El código 23000 corresponde a violación de restricción de llave foránea (Integridad Referencial)
        if ($e->getCode() === '23000' || $e->getCode() == 23000) {
            $_SESSION['msg_prod_accion'] = "No se puede eliminar este producto porque tiene historial de movimientos en el sistema.";
        } else {
            $_SESSION['msg_prod_accion'] = "Error interno del sistema al intentar eliminar.";
        }
    }
    header("Location: ../vms/productos.php");
    exit;
} else {
    header("Location: ../vms/dashboard.php");
    exit;
}