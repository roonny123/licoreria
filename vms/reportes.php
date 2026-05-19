<?php
// vms/reportes.php
session_start();
require_once '../config/conexion.php';

// CONTROL DE SEGURIDAD: Solo el Administrador puede ver la contabilidad
if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] !== 'Administrador') {
    header("Location: dashboard.php");
    exit;
}

try {
    // 1. CÁLCULO MATEMÁTICO GLOBAL: Sumatorias directas desde la tabla ventas_cabecera
    $sql_totales = "SELECT SUM(monto_bruto) as total_bruto, 
                           SUM(descuento_aplicado) as total_descuento, 
                           SUM(monto_cobrado) as total_neto 
                    FROM ventas_cabecera";
    $totales = $pdo->query($sql_totales)->fetch();

    // Asignamos ceros en frío por si el sistema es nuevo y aún no registra ventas
    $bruto     = $totales['total_bruto'] ?? 0.00;
    $descuento = $totales['total_descuento'] ?? 0.00;
    $neto      = $totales['total_neto'] ?? 0.00;

    // 2. AUDITORÍA DETALLADA: Recuperar el historial de boletas con sus cajeros respectivos
    $sql_boletas = "SELECT v.id_venta, v.fecha_transaccion, v.monto_bruto, v.descuento_aplicado, v.monto_cobrado, u.nombre_completo 
                    FROM ventas_cabecera v
                    INNER JOIN usuarios u ON v.id_usuario = u.id_usuario
                    ORDER BY v.id_venta DESC";
    $lista_boletas = $pdo->query($sql_boletas)->fetchAll();
} catch (PDOException $e) {
    die("Error crítico en el motor de reportes: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reportes Financieros - Licorería</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 20px; background-color: #f4f6f9; }
        .btn-volver { display: inline-block; margin-bottom: 20px; color: #2c3e50; text-decoration: none; font-weight: bold; }
        .container { max-width: 1200px; margin: 0 auto; }
        h1 { color: #2c3e50; margin-top: 0; }
        
        /* Contenedores de KPIs Estadísticos */
        .kpi-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 30px; }
        .kpi-card { background: white; padding: 25px; border-radius: 6px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); text-align: center; border-top: 4px solid #333; }
        .kpi-card h3 { margin: 0 0 10px 0; color: #7f8c8d; font-size: 14px; text-transform: uppercase; }
        .kpi-monto { font-size: 28px; font-weight: bold; margin: 0; }
        
        /* Variaciones de color para control financiero */
        .card-bruto { border-top-color: #2980b9; color: #2980b9; }
        .card-descuento { border-top-color: #c0392b; color: #c0392b; }
        .card-neto { border-top-color: #27ae60; color: #27ae60; }

        .card-table { background: white; padding: 25px; border-radius: 6px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); }
        h2 { margin-top: 0; color: #2c3e50; border-bottom: 2px solid #eee; padding-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; font-size: 14px; }
        th, td { text-align: left; padding: 12px; border-bottom: 1px solid #ddd; }
        th { background-color: #2c3e50; color: white; }
        tr:hover { background-color: #f9f9f9; }
        .txt-bold { font-weight: bold; }
    </style>
</head>
<body>

<div class="container">
    <a href="dashboard.php" class="btn-volver">&larr; Volver al Panel</a>
    <h1>Reporte de Control Económico</h1>
    <p>Balances matemáticos acumulados desde la apertura del sistema.</p>

    <div class="kpi-grid">
        <div class="kpi-card card-bruto">
            <h3>Venta Bruta Teórica</h3>
            <p class="kpi-monto"><?php echo number_format($bruto, 2); ?> Bs.</p>
        </div>
        <div class="kpi-card card-descuento">
            <h3>Descuentos Otorgados</h3>
            <p class="kpi-monto">-<?php echo number_format($descuento, 2); ?> Bs.</p>
        </div>
        <div class="kpi-card card-neto">
            <h3>Ingreso Neto Real en Caja</h3>
            <p class="kpi-monto"><?php echo number_format($neto, 2); ?> Bs.</p>
        </div>
    </div>

    <div class="card-table">
        <h2>Historial General de Transacciones</h2>
        <table>
            <thead>
                <tr>
                    <th>N° Boleta</th>
                    <th>Fecha / Hora Emisión</th>
                    <th>Cajero Responsable</th>
                    <th>Subtotal Bruto</th>
                    <th>Descuento Aplicado</th>
                    <th>Monto Cobrado (Neto)</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($lista_boletas) > 0): ?>
                    <?php foreach ($lista_boletas as $bol): ?>
                        <tr>
                            <td><strong># <?php echo $bol['id_venta']; ?></strong></td>
                            <td>
                                <?php 
                                    // Imprimimos usando la columna exacta confirmada por la base de datos
                                    echo date('d/m/Y H:i', strtotime($bol['fecha_transaccion'])); 
                                ?>
                            </td>
                            <td><?php echo htmlspecialchars($bol['nombre_completo']); ?></td>
                            <td><?php echo number_format($bol['monto_bruto'], 2); ?> Bs.</td>
                            <td style="color: #c0392b;">-<?php echo number_format($bol['descuento_aplicado'], 2); ?> Bs.</td>
                            <td class="txt-bold" style="color: #27ae60;"><?php echo number_format($bol['monto_cobrado'], 2); ?> Bs.</td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" style="text-align: center; color: #999; padding: 20px;">No se registran operaciones comerciales en la base de datos.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>