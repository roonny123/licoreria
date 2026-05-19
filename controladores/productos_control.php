<?php
// controladores/productos_control.php
session_start();
require_once '../config/conexion.php';

// Validación rigurosa de identidad del rol y origen del tráfico
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['rol']) && $_SESSION['rol'] === 'Administrador') {
    
    $nombre          = trim($_POST['nombre_articulo']);
    $id_categoria    = (int)$_POST['id_categoria'];
    $id_proveedor    = (int)$_POST['id_proveedor'];
    $id_regla_input  = $_POST['id_regla'];
    $precio_unitario = (float)$_POST['precio_unitario'];

    // Validación elemental de campos obligatorios
    if (empty($nombre) || $id_categoria <= 0 || $id_proveedor <= 0 || $precio_unitario < 0) {
        header("Location: ../vms/productos.php");
        exit;
    }

    // Tratamiento lógico de la regla de descuento para no romper la restricción relacional
    $id_regla = ($id_regla_input === 'NULL' || empty($id_regla_input)) ? null : (int)$id_regla_input;

    try {
        // Todo producto nuevo ingresa estrictamente con stock_actual = 0.
        // El stock solo puede alterarse mediante una compra formal al proveedor o una venta.
        $sql = "INSERT INTO productos (id_proveedor, id_categoria, id_regla, nombre_articulo, precio_unitario, stock_actual) 
                VALUES (:id_proveedor, :id_categoria, :id_regla, :nombre_articulo, :precio_unitario, 0)";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'id_provider'      = 'id_proveedor' => $id_proveedor,
            'id_categoria'    => $id_categoria,
            'id_regla'        => $id_regla,
            'nombre_articulo' => $nombre,
            'precio_unitario' => $precio_unitario
        ]);

        $_SESSION['msg_producto'] = "Producto agregado exitosamente al catálogo.";
        header("Location: ../vms/productos.php");
        exit;

    } catch (PDOException $e) {
        die("Error crítico al registrar producto en el catálogo: " . $e->getMessage());
    }

} else {
    header("Location: ../vms/dashboard.php");
    exit;
}