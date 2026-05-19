<?php
// controladores/productos_editar_control.php
session_start();
require_once '../config/conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['rol']) && $_SESSION['rol'] === 'Administrador') {
    
    $id_producto     = (int)$_POST['id_producto'];
    $nombre          = trim($_POST['nombre_articulo']);
    $id_categoria    = (int)$_POST['id_categoria'];
    $id_proveedor    = (int)$_POST['id_proveedor'];
    $id_regla_input  = $_POST['id_regla'];
    $precio_unitario = (float)$_POST['precio_unitario'];

    if ($id_producto <= 0 || empty($nombre) || $id_categoria <= 0 || $id_proveedor <= 0 || $precio_unitario < 0) {
        header("Location: ../vms/productos.php");
        exit;
    }

    $id_regla = ($id_regla_input === 'NULL' || empty($id_regla_input)) ? null : (int)$id_regla_input;

    try {
        // Ejecutamos la actualización mediante una sentencia matemática limpia sin tocar el stock
        $sql = "UPDATE productos 
                SET id_proveedor = :id_prov, id_categoria = :id_cat, id_regla = :id_regla, nombre_articulo = :nombre, precio_unitario = :precio 
                WHERE id_producto = :id_prod";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'id_prov'    => $id_proveedor,
            'id_cat'     => $id_categoria,
            'id_regla'   => $id_regla,
            'nombre'     => $nombre,
            'precio'     => $precio_unitario,
            'id_prod'    => $id_producto
        ]);

        $_SESSION['msg_prod_accion'] = "Producto modificado correctamente.";
        header("Location: ../vms/productos.php");
        exit;

    } catch (PDOException $e) {
        die("Error al actualizar parámetros del producto: " . $e->getMessage());
    }
} else {
    header("Location: ../vms/dashboard.php");
    exit;
}