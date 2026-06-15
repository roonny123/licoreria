<?php
// vms/ventas.php (Versión Avanzada Completada)
session_start();
require_once '../config/conexion.php';

if (!isset($_SESSION['id_usuario'])) { header("Location: login.php"); exit; }
if (!isset($_SESSION['carrito'])) { $_SESSION['carrito'] = []; }
if (!isset($_SESSION['carrito_combos'])) { $_SESSION['carrito_combos'] = []; }

// Mantener datos del cliente en sesión de caja
$id_cliente_sel = $_SESSION['cliente_seleccionado']['id'] ?? 1;
$nom_cliente_sel = $_SESSION['cliente_seleccionado']['nombre'] ?? 'Cliente Minorista';
$desc_fidelidad  = $_SESSION['cliente_seleccionado']['desc'] ?? 0.00;

try {
    $productos = $pdo->query("SELECT id_producto, nombre_articulo, precio_unitario, stock_actual FROM productos WHERE stock_actual > 0 ORDER BY nombre_articulo ASC")->fetchAll();
    $combos = $pdo->query("SELECT * FROM combos_cabecera ORDER BY nombre_combo ASC")->fetchAll();
} catch (PDOException $e) { die("Error: " . $e->getMessage()); }

$monto_bruto_total = 0.00;
$descuento_total   = 0.00;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Caja Avanzada - Licorería</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 20px; background-color: #f4f6f9; }
        .grid-caja { display: grid; grid-template-columns: 1fr 2fr; gap: 20px; max-width: 1400px; margin: 0 auto; }
        .card { background: white; padding: 20px; border-radius: 6px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); margin-bottom: 20px; }
        .form-group { margin-bottom: 12px; }
        .form-group label { display: block; margin-bottom: 4px; font-weight: bold; }
        .form-group input, .form-group select { width: 100%; padding: 8px; box-sizing: border-box; }
        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        th, td { padding: 10px; border-bottom: 1px solid #ddd; text-align: left; }
        th { background-color: #2c3e50; color: white; }
        .totales-box { background: #eaedf1; padding: 15px; border-radius: 6px; text-align: right; margin-top: 15px; }
    </style>
</head>
<body>
<a href="dashboard.php" style="text-decoration:none; font-weight:bold;">&larr; Volver al Panel</a>

<div class="grid-caja" style="margin-top:15px;">
    <div>
        <div class="card">
            <h3>1. Datos de Facturación</h3>
            <form action="../controladores/carrito_acciones_avanzadas.php?accion=buscar_cliente" method="POST" style="display:flex; gap:5px;">
                <input type="text" name="nit_ci" placeholder="Buscar NIT o CI del cliente" required>
                <button type="submit" style="background:#34495e; color:white; border:none; padding:8px; font-weight:bold; cursor:pointer;">Asociar</button>
            </form>
            <p style="font-size:13px; margin: 10px 0 0 0; color:#555;">
                Cliente: <strong><?php echo htmlspecialchars($nom_cliente_sel); ?></strong><br>
                Descuento por Fidelidad: <span style="color:#27ae60; font-weight:bold;"><?php echo $desc_fidelidad; ?>%</span>
            </p>
        </div>

        <!-- AÑADIR PRODUCTO INDIVIDUAL -->
        <div class="card">
            <h3>2. Añadir Licores sueltos</h3>
            <form action="../controladores/carrito_acciones_avanzadas.php?accion=add_producto" method="POST">
                <div class="form-group">
                    <select name="id_producto" required>
                        <option value="">-- Seleccionar Artículo --</option>
                        <?php foreach($productos as $p): ?>
                            <!-- CORRECCIÓN: Mostramos matemáticamente las unidades que quedan en el inventario real -->
                            <option value="<?php echo $p['id_producto']; ?>">
                                <?php echo htmlspecialchars($p['nombre_articulo']); ?> 
                                 
                                — (<?php echo $p['precio_unitario']; ?> Bs.) — 
                                [Disponibles: <?php echo $p['stock_actual']; ?> u.]
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group"><input type="number" name="cantidad" value="1" min="1" required></div>
                <button type="submit" style="background:#27ae60; color:white; border:none; padding:10px; width:100%; font-weight:bold; cursor:pointer;">Agregar Unidad</button>
            </form>
        </div>

        <div class="card">
            <h3>3. Añadir Combos / Packs</h3>
            <form action="../controladores/carrito_acciones_avanzadas.php?accion=add_combo" method="POST">
                <div class="form-group">
                    <select name="id_combo" required>
                        <option value="">-- Seleccionar Promoción --</option>
                        <?php foreach($combos as $c): ?>
                            <option value="<?php echo $c['id_combo']; ?>"><?php echo htmlspecialchars($c['nombre_combo']); ?> (<?php echo $c['precio_combo']; ?> Bs.)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button type="submit" style="background:#e67e22; color:white; border:none; padding:10px; width:100%; font-weight:bold; cursor:pointer;">Agregar Combo Completo</button>
            </form>
        </div>
    </div>

    <div class="card">
        <h2>Detalle de la Venta Actual 
            <a href="../controladores/carrito_acciones_avanzadas.php?accion=vaciar" style="font-size:12px; color:#c0392b; float:right;">Limpiar Todo</a>
        </h2>
        <table>
            <thead>
                <tr><th>Descripción Ítem / Tipo</th><th>Cant.</th><th>Precio Base</th><th>Descuento Catálogo</th><th>Total Línea</th></tr>
            </thead>
            <tbody>
                <?php foreach($_SESSION['carrito'] as $id => $item): 
                    $sub_bruto = $item['cantidad'] * $item['precio_normal'];
                    $sub_neto  = $item['cantidad'] * $item['precio_final'];
                    $monto_bruto_total += $sub_bruto;
                    $descuento_total   += ($sub_bruto - $sub_neto);
                ?>
                <tr>
                    <td><strong><?php echo htmlspecialchars($item['nombre']); ?></strong><br><small style="color:#7f8c8d;">Unidad suelta</small></td>
                    <td><?php echo $item['cantidad']; ?> u.</td>
                    <td><?php echo number_format($item['precio_normal'], 2); ?></td>
                    <td style="color:#c0392b;">-<?php echo number_format($sub_bruto - $sub_neto, 2); ?></td>
                    <td><strong><?php echo number_format($sub_neto, 2); ?> Bs.</strong></td>
                </tr>
                <?php endforeach; ?>

                <?php foreach($_SESSION['carrito_combos'] as $id => $combo): 
                    $monto_bruto_total += $combo['precio'];
                ?>
                <tr>
                    <td><strong style="color:#d35400;">🎁 <?php echo htmlspecialchars($combo['nombre']); ?></strong><br><small style="color:#7f8c8d;">Pack Promocional Especial</small></td>
                    <td>1 pack</td>
                    <td><?php echo number_format($combo['precio'], 2); ?></td>
                    <td>0.00</td>
                    <td><strong><?php echo number_format($combo['precio'], 2); ?> Bs.</strong></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <?php 
            // 1. Aplicación del descuento matemático por fidelidad del cliente
            $monto_con_fidelidad = $monto_bruto_total - $descuento_total;
            $rebaja_fidelidad   = $monto_con_fidelidad * ($desc_fidelidad / 100);
            $total_antes_de_manual = $monto_con_fidelidad - $rebaja_fidelidad;
        ?>
        <?php if($monto_bruto_total > 0): ?>
        <form action="../controladores/procesar_venta_avanzada.php" method="POST" class="totales-box">
            <p>Subtotal Bruto acumulado: <strong><?php echo number_format($monto_bruto_total, 2); ?> Bs.</strong></p>
            <p>Descuentos de Catálogo: <strong style="color:#c0392b;">-<?php echo number_format($descuento_total, 2); ?> Bs.</strong></p>
            <p>Rebaja por Fidelidad (<?php echo $desc_fidelidad; ?>%): <strong style="color:#c0392b;">-<?php echo number_format($rebaja_fidelidad, 2); ?> Bs.</strong></p>
            
            <div style="margin:10px 0; display:inline-block;">
                <label style="font-weight:bold;">Descuento Manual / Rebaja Directa (Bs.): </label>
                <input type="number" name="descuento_manual" value="0.00" min="0" max="<?php echo $total_antes_de_manual; ?>" step="0.50" style="width:100px; text-align:right; padding:5px;">
            </div>
            
            <h2 style="color:#c0392b; margin:10px 0 0 0;">Total Neto a pagar en Caja: <?php echo number_format($total_antes_de_manual, 2); ?> Bs.</h2>
            <button type="submit" style="background:#c0392b; color:white; border:none; padding:12px; width:100%; font-weight:bold; font-size:16px; margin-top:15px; cursor:pointer;">Finalizar e Imprimir Transacción</button>
        </form>
        <?php endif; ?>
    </div>
</div>
</body>
</html>