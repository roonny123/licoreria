<?php
// vms/reportes.php (Versión Definitiva con Filtro de Calendario)
session_start();
require_once '../config/conexion.php';

if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] !== 'Administrador') {
    header("Location: dashboard.php"); exit;
}

// 1. Detectar si el usuario mandó un rango de fechas por el formulario
$fecha_desde = $_GET['desde'] ?? '';
$fecha_hasta = $_GET['hasta'] ?? '';

// Construimos las condiciones SQL dinámicas basadas en la columna real 'fecha_transaccion'
$condicion = "";
$parametros = [];

if (!empty($fecha_desde) && !empty($fecha_hasta)) {
    // Forzamos el rango horario para agarrar todo el día desde las 00:00 hasta las 23:59
    $condicion = " WHERE v.fecha_transaccion BETWEEN :desde AND :hasta ";
    $parametros = [
        'desde' => $fecha_desde . " 00:00:00",
        'hasta' => $fecha_hasta . " 23:59:59"
    ];
}

try {
    // 2. Sumatorias globales matemáticas aplicando el filtro condicional temporal
    $sql_totales = "SELECT SUM(v.monto_bruto) as total_bruto, 
                           SUM(v.descuento_aplicado + v.descuento_manual) as total_descuento, 
                           SUM(v.monto_cobrado) as total_neto 
                    FROM ventas_cabecera v" . $condicion;
    
    $stmt_tot = $pdo->prepare($sql_totales);
    $stmt_tot->execute($parametros);
    $totales = $stmt_tot->fetch();

    $bruto     = $totales['total_bruto'] ?? 0.00;
    $descuento = $totales['total_descuento'] ?? 0.00;
    $neto      = $totales['total_neto'] ?? 0.00;

    // 3. Listado de auditoría detallado aplicando el mismo filtro de calendario
    $sql_boletas = "SELECT v.*, u.nombre_completo 
                    FROM ventas_cabecera v
                    INNER JOIN usuarios u ON v.id_usuario = u.id_usuario"
                    . $condicion .
                    " ORDER BY v.id_venta DESC";
    
    $stmt_bol = $pdo->prepare($sql_boletas);
    $stmt_bol->execute($parametros);
    $lista_boletas = $stmt_bol->fetchAll();

    // --- DETALLE DE PRODUCTOS VENDIDOS EN EL RANGO ---
    $sql_prod_vendidos = "SELECT p.nombre_articulo, SUM(vd.cantidad_vendida) as cantidad_total, SUM(vd.subtotal_linea) as ingresos_totales 
                          FROM ventas_detalle vd
                          INNER JOIN ventas_cabecera v ON vd.id_venta = v.id_venta
                          INNER JOIN productos p ON vd.id_producto = p.id_producto"
                          . $condicion .
                          " GROUP BY p.id_producto ORDER BY cantidad_total DESC";
    $stmt_pv = $pdo->prepare($sql_prod_vendidos);
    $stmt_pv->execute($parametros);
    $productos_vendidos = $stmt_pv->fetchAll();
//$productos_ingresados = [];
    // --- DETALLE DE PRODUCTOS QUE INGRESARON AL ALMACÉN EN EL RANGO ---
    // Usamos el mismo rango temporal adaptado a la columna de la tabla de ingresos (por ejemplo, fecha_ingreso o la que uses)
    
    $condicion_ingreso = "";
    if (!empty($fecha_desde) && !empty($fecha_hasta)) {
        $condicion_ingreso = " WHERE i.fecha_registro BETWEEN :desde AND :hasta ";
    }
    
    $sql_prod_ingresados = "SELECT p.nombre_articulo, SUM(i.cantidad_sumada) as cantidad_total 
                            FROM ingresos_mercaderia i
                            INNER JOIN productos p ON i.id_producto = p.id_producto"
                            . $condicion_ingreso .
                            " GROUP BY p.id_producto ORDER BY cantidad_total DESC";
                            
    $stmt_pi = $pdo->prepare($sql_prod_ingresados);
    if (!empty($fecha_desde) && !empty($fecha_hasta)) {
        $stmt_pi->execute($parametros);
    } else {
        $stmt_pi->execute();
    }
    $productos_ingresados = $stmt_pi->fetchAll();

} catch (PDOException $e) {
    die("Error en filtros de informes: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reportes Financieros - Licorería</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 20px; background-color: #f4f6f9; }
        .container { max-width: 1200px; margin: 0 auto; }
        .btn-volver { display: inline-block; margin-bottom: 20px; color: #2c3e50; text-decoration: none; font-weight: bold; }
        .kpi-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 30px; }
        .kpi-card { background: white; padding: 25px; border-radius: 6px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); text-align: center; border-top: 4px solid #333; }
        .card-bruto { border-top-color: #2980b9; color: #2980b9; }
        .card-descuento { border-top-color: #c0392b; color: #c0392b; }
        .card-neto { border-top-color: #27ae60; color: #27ae60; }
        .kpi-monto { font-size: 28px; font-weight: bold; margin: 0; }
        .card-table { background: white; padding: 25px; border-radius: 6px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; font-size: 14px; }
        th, td { padding: 12px; border-bottom: 1px solid #ddd; text-align: left; }
        th { background-color: #2c3e50; color: white; }
        .filtro-box { background: white; padding: 15px; border-radius: 6px; margin-bottom: 20px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); display: flex; gap: 15px; align-items: center; }
        .filtro-box input, .filtro-box button { padding: 8px; border-radius: 4px; border: 1px solid #ccc; }
        .btn-filtrar { background: #2c3e50; color: white; border: none !important; font-weight: bold; cursor: pointer; padding: 8px 20px !important; }
    </style>
</head>
<body>
<div class="container">
    <a href="dashboard.php" class="btn-volver">&larr; Volver al Panel</a>
    <h1>Control Macroeconómico de Ventas</h1>

    <form method="GET" class="filtro-box">
        <strong>Filtrar por Rango Temporal:</strong>
        <label>Desde: <input type="date" name="desde" value="<?php echo htmlspecialchars($fecha_desde); ?>" required></label>
        <label>Hasta: <input type="date" name="hasta" value="<?php echo htmlspecialchars($fecha_hasta); ?>" required></label>
        <button type="submit" class="btn-filtrar">Procesar Filtro</button>
        <?php if(!empty($condicion)): ?>
            <a href="reportes.php" style="color:#c0392b; font-size:13px; font-weight:bold; text-decoration:none;">Limpiar Filtro</a>
        <?php endif; ?>
    </form>

    <div class="kpi-grid">
        <div class="kpi-card card-bruto"><h3>Venta Bruta</h3><p class="kpi-monto"><?php echo number_format($bruto, 2); ?> Bs.</p></div>
        <div class="kpi-card card-descuento"><h3>Descuentos Totales</h3><p class="kpi-monto">-<?php echo number_format($descuento, 2); ?> Bs.</p></div>
        <div class="kpi-card card-neto"><h3>Caja Neta Real</h3><p class="kpi-monto"><?php echo number_format($neto, 2); ?> Bs.</p></div>
    </div>

    <div class="card-table">
        <h2>Transacciones del Período Seleccionado</h2>
        <table>
            <thead>
                <tr>
                    <th>N° Boleta</th>
                    <th>Fecha / Hora Transacción</th>
                    <th>Cajero Emisor</th>
                    <th>Subtotal Bruto</th>
                    <th>Rebajas Totales</th>
                    <th>Monto Cobrado (Neto)</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($lista_boletas) > 0): ?>
                    <?php foreach ($lista_boletas as $bol): ?>
                        <tr>
                            <td><strong># <?php echo $bol['id_venta']; ?></strong></td>
                            <td><?php echo date('d/m/Y H:i', strtotime($bol['fecha_transaccion'])); ?></td>
                            <td><?php echo htmlspecialchars($bol['nombre_completo']); ?></td>
                            <td><?php echo number_format($bol['monto_bruto'], 2); ?> Bs.</td>
                            <td style="color: #c0392b;">-<?php echo number_format($bol['descuento_aplicado'] + $bol['descuento_manual'], 2); ?> Bs.</td>
                            <td style="font-weight:bold; color: #27ae60;"><?php echo number_format($bol['monto_cobrado'], 2); ?> Bs.</td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="6" style="text-align:center; color:#999; padding:20px;">Ninguna boleta coincide con el rango temporal indicado.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div style="display:grid; grid-template-columns: 1fr 1fr; gap:20px; margin-top:30px;">
        <!-- TABLA VENDIDOS -->
        <div class="card-table">
            <h2>Licores Vendidos (Unidades)</h2>
            <table>
                <thead><tr><th>Producto / Licor</th><th>Cant. Vendida</th><th>Total Recaudado</th></tr></thead>
                <tbody>
                    <?php foreach($productos_vendidos as $pv): ?>
                    <tr>
                        <td><strong><?php echo htmlspecialchars($pv['nombre_articulo']); ?></strong></td>
                        <td><?php echo $pv['cantidad_total']; ?> u.</td>
                        <td><?php echo number_format($pv['ingresos_totales'], 2); ?> Bs.</td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- TABLA INGRESADOS -->
        <div class="card-table">
            <h2>Abastecimiento / Ingresos a Almacén</h2>
            <table>
                <thead><tr><th>Producto / Licor</th><th>Cant. Ingresada</th></tr></thead>
                <tbody>
                    <?php foreach($productos_ingresados as $pi): ?>
                    <tr>
                        <td><strong><?php echo htmlspecialchars($pi['nombre_articulo']); ?></strong></td>
                        <td><?php echo $pi['cantidad_total']; ?> u.</td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>