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

    // --- NUEVO: SISTEMA DE AUDITORÍA DE COSTOS ---
    // 1. Consultamos el precio actual que tiene el producto en la base de datos antes de sobreescribirlo
    $stmt_check = $pdo->prepare("SELECT precio_unitario FROM productos WHERE id_producto = ? LIMIT 1");
    $stmt_check->execute([$id_producto]);
    $producto_actual = $stmt_check->fetch();

    if ($producto_actual) {
        $precio_viejo = (float)$producto_actual['precio_unitario'];
        $precio_nuevo = (float)$precio_unitario;

        // Si el precio cambió matemáticamente, disparamos la bitácora
        if ($precio_viejo !== $precio_nuevo) {
            $stmt_bitacora = $pdo->prepare("INSERT INTO historial_precios (id_producto, precio_anterior, precio_nuevo) VALUES (?, ?, ?)");
            $stmt_bitacora->execute([$id_producto, $precio_viejo, $precio_nuevo]);
        }
    }
        // Ejecutamos la actualización mediante una sentencia matemática limpia sin tocar el stock
        $stock_minimo = (int)$_POST['stock_minimo']; // Recuperamos el campo


    // Añade '$stock_minimo' a tu validación de enteros y luego actualiza el SQL:
    $sql = "UPDATE productos 
            SET id_proveedor = :id_prov, id_categoria = :id_cat, id_regla = :id_regla, 
                nombre_articulo = :nombre, precio_unitario = :precio, stock_minimo = :stk_min 
            WHERE id_producto = :id_prod";
            $stmt = $pdo->prepare($sql);
    
    // Recuerda agregar el parámetro en el execute:
    $stmt->execute([
        'id_prov'    => $id_proveedor, // Asegúrate de que estas variables coincidan con tu archivo anterior
        'id_cat'     => $id_categoria,
        'id_regla'   => $id_regla,
        'nombre'     => $nombre,
        'precio'     => $precio_unitario,
        'stk_min'    => $stock_minimo,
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