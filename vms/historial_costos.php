<?php
// vms/historial_costos.php
session_start();
require_once '../config/conexion.php';

if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] !== 'Administrador') {
    header("Location: dashboard.php"); exit;
}

try {
    $sql = "SELECT h.*, p.nombre_articulo 
            FROM historial_precios h 
            INNER JOIN productos p ON h.id_producto = p.id_producto 
            ORDER BY h.fecha_cambio DESC";
    $bitacora = $pdo->query($sql)->fetchAll();
} catch (PDOException $e) { die("Error: " . $e->getMessage()); }
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Bitácora de Costos - Licorería</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; padding: 20px; }
        .card { background: white; padding: 25px; border-radius: 6px; max-width: 900px; margin: 0 auto; box-shadow: 0 2px 5px rgba(0,0,0,0.05); }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { padding: 10px; border-bottom: 1px solid #ddd; text-align: left; }
        th { background: #2c3e50; color: white; }
    </style>
</head>
<body>
<div class="card">
    <a href="dashboard.php" style="text-decoration:none; font-weight:bold; color:#2c3e50;">&larr; Volver</a>
    <h2>Historial de Fluctuación de Precios (Auditoría)</h2>
    <p>Registro automático de alteraciones de costos para el control interno de la gerencia.</p>
    <table>
        <thead>
            <tr>
                <th>Fecha Modificación</th>
                <th>Licor / Artículo</th>
                <th>Precio Anterior</th>
                <th>Precio Nuevo</th>
                <th>Variación Neta</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($bitacora as $b): 
                $variacion = $b['precio_nuevo'] - $b['precio_anterior'];
            ?>
            <tr>
                <td><?php echo date('d/m/Y H:i', strtotime($b['fecha_cambio'])); ?></td>
                <td><strong><?php echo htmlspecialchars($b['nombre_articulo']); ?></strong></td>
                <td><?php echo number_format($b['precio_anterior'], 2); ?> Bs.</td>
                <td><?php echo number_format($b['precio_nuevo'], 2); ?> Bs.</td>
                <td style="font-weight:bold; color: <?php echo ($variacion > 0) ? '#c0392b' : '#27ae60'; ?>;">
                    <?php echo ($variacion > 0) ? '+' : ''; echo number_format($variacion, 2); ?> Bs.
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>