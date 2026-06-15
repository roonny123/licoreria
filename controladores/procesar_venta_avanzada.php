<?php
// controladores/procesar_venta_avanzada.php
session_start();
require_once '../config/conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && (!empty($_SESSION['carrito']) || !empty($_SESSION['carrito_combos']))) {
    $id_usuario = (int)$_SESSION['id_usuario'];
    $id_cliente = (int)($_SESSION['cliente_seleccionado']['id'] ?? 1);
    $desc_fidelidad = (float)($_SESSION['cliente_seleccionado']['desc'] ?? 0.00);
    $desc_manual = (float)$_POST['descuento_manual'];

    $bruto = 0.00; $desc_cat = 0.00;
    foreach($_SESSION['carrito'] as $item) {
        $bruto += $item['cantidad'] * $item['precio_normal'];
        $desc_cat += ($item['cantidad'] * $item['precio_normal']) - ($item['cantidad'] * $item['precio_final']);
    }
    foreach($_SESSION['carrito_combos'] as $combo) { $bruto += $combo['precio']; }

    $monto_con_fidelidad = $bruto - $desc_cat;
    $rebaja_fidelidad = $monto_con_fidelidad * ($desc_fidelidad / 100);
    
    // Sumatoria total de descuentos aplicados matemáticamente
    $descuento_total_acumulado = $desc_cat + $rebaja_fidelidad + $desc_manual;
    $monto_final_cobrado = $bruto - $descuento_total_acumulado;

    try {
        $pdo->beginTransaction();

        // 1. Guardar la Cabecera de la boleta con las nuevas columnas
        $stmt_cab = $pdo->prepare("INSERT INTO ventas_cabecera (id_usuario, id_cliente, monto_bruto, descuento_aplicado, descuento_manual, monto_cobrado) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt_cab->execute([$id_usuario, $id_cliente, $bruto, ($desc_cat + $rebaja_fidelidad), $desc_manual, $monto_final_cobrado]);
        $id_venta = $pdo->lastInsertId();

        // 2. Procesar productos sueltos y restar stock
        $stmt_det = $pdo->prepare("INSERT INTO ventas_detalle (id_venta, id_producto, cantidad_vendida, precio_momento, subtotal_linea) VALUES (?, ?, ?, ?, ?)");
        $stmt_stk = $pdo->prepare("UPDATE productos SET stock_actual = stock_actual - ? WHERE id_producto = ?");

        foreach($_SESSION['carrito'] as $id_p => $item) {
            $sub = $item['cantidad'] * $item['precio_final'];
            $stmt_det->execute([$id_venta, $id_p, $item['cantidad'], $item['precio_final'], $sub]);
            $stmt_stk->execute([$item['cantidad'], $id_p]);
        }

        // 3. Procesar los combos (Desglosar componentes internos y restar stock individual)
        foreach($_SESSION['carrito_combos'] as $combo) {
            $stmt_comp = $pdo->prepare("SELECT id_producto, cantidad_requerida FROM combos_detalle WHERE id_combo = ?");
            $stmt_comp->execute([$combo['id']]);
            $componentes = $stmt_comp->fetchAll();

            foreach($componentes as $comp) {
                // Restamos del inventario la cantidad que exige el combo por cada botella
                $stmt_stk->execute([$comp['cantidad_requerida'], $comp['id_producto']]);
            }
        }

        $pdo->commit();
        $_SESSION['carrito'] = []; $_SESSION['carrito_combos'] = [];
        $_SESSION['cliente_seleccionado'] = ['id' => 1, 'nombre' => 'Cliente Minorista', 'desc' => 0.00];
        $_SESSION['msg_venta_ok'] = "Venta procesada con éxito con los nuevos parámetros comerciales.";
    } catch (PDOException $e) { $pdo->rollBack(); die("Error crítico: " . $e->getMessage()); }
}
header("Location: ../vms/ventas.php");
exit;