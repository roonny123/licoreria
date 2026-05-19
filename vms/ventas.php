<?php
// vms/ventas.php
session_start();
require_once '../config/conexion.php';

if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.php");
    exit;
}

// Inicializamos el carrito en la sesión si no existe
if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}

try {
    // Jalamos los productos que tengan stock disponible para vender
    $productos = $pdo->query("SELECT id_producto, nombre_articulo, precio_unitario, stock_actual FROM productos WHERE stock_actual > 0 ORDER BY nombre_articulo ASC")->fetchAll();
} catch (PDOException $e) {
    die("Error en caja: " . $e->getMessage());
}

// Inicializadores matemáticos para el resumen de la boleta
$monto_bruto_total = 0.00;
$descuento_total   = 0.00;
$monto_neto_total  = 0.00;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Caja de Ventas - Licorería</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 20px; background-color: #f4f6f9; }
        .btn-volver { display: inline-block; margin-bottom: 20px; color: #2c3e50; text-decoration: none; font-weight: bold; }
        .grid-caja { display: grid; grid-template-columns: 1fr 2fr; gap: 25px; max-width: 1300px; margin: 0 auto; }
        .card { background: white; padding: 20px; border-radius: 6px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); }
        h2 { margin-top: 0; color: #2c3e50; border-bottom: 2px solid #eee; padding-bottom: 10px; }
        .form-inline { display: flex; gap: 10px; margin-bottom: 20px; }
        .form-inline select, .form-inline input { padding: 10px; border: 1px solid #ccc; border-radius: 4px; }
        .btn-add { background-color: #27ae60; color: white; border: none; font-weight: bold; cursor: pointer; padding: 0 20px; border-radius: 4px; }
        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        th, td { text-align: left; padding: 10px; border-bottom: 1px solid #ddd; }
        th { background-color: #2c3e50; color: white; }
        .totales-box { margin-top: 20px; background: #eaedf1; padding: 15px; border-radius: 6px; text-align: right; }
        .totales-box p { margin: 5px 0; font-size: 16px; }
        .grand-total { font-size: 22px; color: #c0392b; font-weight: bold; }
        .btn-finalizar { background-color: #c0392b; color: white; border: none; padding: 12px 25px; border-radius: 4px; font-size: 18px; font-weight: bold; cursor: pointer; margin-top: 10px; width: 100%; }
        .btn-finalizar:hover { background-color: #a83226; }
        .btn-vaciar { background-color: #7f8c8d; color: white; text-decoration: none; padding: 5px 10px; border-radius: 4px; font-size: 12px; float: right; }
        .alert-caja { background-color: #f8d7da; color: #721c24; padding: 10px; border-radius: 4px; margin-bottom: 15px; }
        .alert-success { background-color: #d4edda; color: #155724; padding: 10px; border-radius: 4px; margin-bottom: 15px; }
    </style>
</head>
<body>

<a href="dashboard.php" class="btn-volver">&larr; Volver al Panel</a>

<div style="max-width: 1300px; margin: 0 auto;">
    <?php if (isset($_SESSION['msg_caja'])): ?>
        <div class="alert-caja"><?php echo $_SESSION['msg_caja']; unset($_SESSION['msg_caja']); ?></div>
    <?php endif; ?>
    <?php if (isset($_SESSION['msg_venta_ok'])): ?>
        <div class="alert-success"><?php echo $_SESSION['msg_venta_ok']; unset($_SESSION['msg_venta_ok']); ?></div>
    <?php endif; ?>
</div>

<div class="grid-caja">
    <div class="card">
        <h2>Añadir a la Venta</h2>
        <form action="../controladores/carrito_acciones.php?accion=agregar" method="POST">
            <div style="display: flex; flex-direction: column; gap: 15px;">
                <div>
                    <label style="font-weight: bold; display:block; margin-bottom:5px;">Seleccione Licor:</label>
                    <select name="id_producto" style="width: 100%; padding: 10px;" required>
                        <option value="">-- Seleccione --</option>
                        <?php foreach ($productos as $p): ?>
                            <option value="<?php echo $p['id_producto']; ?>">
                                <?php echo htmlspecialchars($p['nombre_articulo']); ?> (P. Ref: <?php echo $p['precio_unitario']; ?> Bs. | Stock: <?php echo $p['stock_actual']; ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label style="font-weight: bold; display:block; margin-bottom:5px;">Cantidad a vender:</label>
                    <input type="number" name="cantidad" value="1" min="1" step="1" style="width: 100%; padding: 10px;" required>
                </div>
                <button type="submit" class="btn-add" style="padding: 12px;">Insertar al Detalle</button>
            </div>
        </form>
    </div>

    <div class="card">
        <h2>
            Detalle de la Boleta Actual
            <a href="../controladores/carrito_acciones.php?accion=vaciar" class="btn-vaciar">Vaciar Caja</a>
        </h2>

        <table>
            <thead>
                <tr>
                    <th>Artículo / Descripción</th>
                    <th>Cant.</th>
                    <th>Precio Base</th>
                    <th>Precio Aplicado</th>
                    <th>Subtotal Bruto</th>
                    <th>Descuento</th>
                    <th>Total Línea</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($_SESSION['carrito'])): ?>
                    <?php foreach ($_SESSION['carrito'] as $id => $item): 
                        // Cálculos matemáticos en frío por cada ítem en el carrito
                        $bruto_linea = $item['cantidad'] * $item['precio_normal'];
                        $neto_linea  = $item['cantidad'] * $item['precio_final'];
                        $desc_linea  = $bruto_linea - $neto_linea;

                        // Acumuladores globales para la cabecera
                        $monto_bruto_total += $bruto_linea;
                        $descuento_total   += $desc_linea;
                        $monto_neto_total  += $neto_linea;
                    ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($item['nombre']); ?></strong><br><small style="color: #16a085;"><?php echo $item['regla_nombre']; ?></small></td>
                            <td><?php echo $item['cantidad']; ?> u.</td>
                            <td><?php echo number_format($item['precio_normal'], 2); ?></td>
                            <td style="font-weight: bold; color: <?php echo ($item['precio_final'] < $item['precio_normal']) ? '#27ae60' : '#333'; ?>;">
                                <?php echo number_format($item['precio_final'], 2); ?>
                            </td>
                            <td><?php echo number_format($bruto_linea, 2); ?></td>
                            <td style="color: #c0392b;">-<?php echo number_format($desc_linea, 2); ?></td>
                            <td style="font-weight: bold;"><?php echo number_format($neto_linea, 2); ?> Bs.</td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" style="text-align: center; color: #999; padding: 30px;">La caja está vacía. Añada licores para iniciar la transacción.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <?php if (!empty($_SESSION['carrito'])): ?>
            <div class="totales-box">
                <p>Subtotal Bruto: <strong><?php echo number_format($monto_bruto_total, 2); ?> Bs.</strong></p>
                <p>Descuentos por Mayor Aplicados: <strong style="color: #c0392b;">-<?php echo number_format($descuento_total, 2); ?> Bs.</strong></p>
                <p class="grand-total">Total Neto a Cobrar: <?php echo number_format($monto_neto_total, 2); ?> Bs.</p>
                
                <form action="../controladores/procesar_venta.php" method="POST" style="margin-top: 15px;">
                    <button type="submit" class="btn-finalizar">Finalizar Venta e Imprimir</button>
                </form>
            </div>
        <?php endif; ?>
    </div>
</div>

</body>
</html>