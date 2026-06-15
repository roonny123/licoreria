<?php
// controladores/procesar_venta.php
session_start();
require_once '../config/conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_SESSION['carrito'])) {
    
    $id_usuario_caja = (int)$_SESSION['id_usuario'];
    
    // Recalculamos totales en el servidor para evitar manipulaciones externas en el navegador
    $monto_bruto = 0.00;
    $monto_neto  = 0.00;

    foreach ($_SESSION['carrito'] as $item) {
        $monto_bruto += $item['cantidad'] * $item['precio_normal'];
        $monto_neto  += $item['cantidad'] * $item['precio_final'];
    }
    $descuento_aplicado = $monto_bruto - $monto_neto;

    try {
        // Iniciamos un bloque transaccional atómico
        $pdo->beginTransaction();

        // 1. Insertar Cabecera de la Venta
        $sql_cabecera = "INSERT INTO ventas_cabecera (id_usuario, monto_bruto, descuento_applied = descuento_aplicado, monto_cobrado) 
                         VALUES (:id_usu, :bruto, :desc, :neto)";
        $stmt_cab = $pdo->prepare("INSERT INTO ventas_cabecera (id_usuario, monto_bruto, descuento_aplicado, monto_cobrado) VALUES (:id_usu, :bruto, :desc, :neto)");
        $stmt_cab->execute([
            'id_usu' => $id_usuario_caja,
            'bruto'  => $monto_bruto,
            'desc'   => $descuento_aplicado,
            'neto'   => $monto_neto
        ]);
        
        // Recuperamos el ID autogenerado de la boleta para asociar los detalles
        $id_venta_generada = $pdo->lastInsertId();

        // Preparar las sentencias recurrentes de forma anticipada
        $stmt_det = $pdo->prepare("INSERT INTO ventas_detalle (id_venta, id_producto, cantidad_vendida, precio_momento, subtotal_linea) VALUES (:id_v, :id_p, :cant, :prec, :sub)");
        $stmt_stk = $pdo->prepare("UPDATE productos SET stock_actual = stock_actual - :cant WHERE id_producto = :id_p");

        // 2. Iterar el carrito para guardar detalles y restar inventario de forma matemática
        foreach ($_SESSION['carrito'] as $id_prod => $item) {
            $subtotal_item = $item['cantidad'] * $item['precio_final'];

            // Guardamos la línea de la boleta
            $stmt_det->execute([
                'id_v'  => $id_venta_generada,
                'id_p'  => $id_prod,
                'cant'  => $item['cantidad'],
                'prec'  => $item['precio_final'],
                'sub'   => $subtotal_item
            ]);

            // Operación matemática directa de resta en el inventario
            $stmt_stk->execute([
                'cant' => $item['cantidad'],
                'id_p' => $id_prod
            ]);
        }

        // Si todo es consistente, consolidamos la operación en las tablas
        $pdo->commit();

        // Vaciamos el carrito de la memoria
        $_SESSION['carrito'] = [];
        $_SESSION['msg_venta_ok'] = "¡Venta procesada con éxito! Boleta N° " . $id_venta_generada . " registrada. Stock descontado del sistema.";

    } catch (PDOException $e) {
        $pdo->rollBack(); // Si algo falla, cancelamos todo para evitar descuadres contables
        die("Fallo crítico al liquidar venta en la base de datos: " . $e->getMessage());
    }
}

header("Location: ../vms/ventas.php");
exit;