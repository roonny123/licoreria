<?php
// vms/ingresos.php
session_start();
require_once '../config/conexion.php';

// CONTROL DE SEGURIDAD: Cualquier usuario logueado (Admin o Cajero) puede entrar
if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.php");
    exit;
}

try {
    // 1. Obtener todos los productos del catálogo para el selector desplgable
    $productos = $pdo->query("SELECT id_producto, nombre_articulo, stock_actual FROM productos ORDER BY nombre_articulo ASC")->fetchAll();

    // 2. Obtener la bitácora de los últimos 15 ingresos con los nombres de los productos y usuarios
    $sql_historial = "SELECT i.id_ingreso, i.cantidad_sumada, i.fecha_registro, p.nombre_articulo, u.nombre_completo 
                      FROM ingresos_mercaderia i
                      INNER JOIN productos p ON i.id_producto = p.id_producto
                      INNER JOIN usuarios u ON i.id_usuario = u.id_usuario
                      ORDER BY i.id_ingreso DESC LIMIT 15";
    $historial = $pdo->query($sql_historial)->fetchAll();

} catch (PDOException $e) {
    die("Error en el servidor de almacén: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ingreso de Almacén - Licorería</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 20px; background-color: #f4f6f9; }
        .btn-volver { display: inline-block; margin-bottom: 20px; color: #2c3e50; text-decoration: none; font-weight: bold; }
        .grid { display: grid; grid-template-columns: 1fr 2fr; gap: 30px; max-width: 1200px; margin: 0 auto; }
        .card { background: white; padding: 20px; border-radius: 6px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); }
        h2 { margin-top: 0; color: #2c3e50; border-bottom: 2px solid #eee; padding-bottom: 10px; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; color: #555; }
        .form-group input, .form-group select { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .btn-ingresar { background-color: #e67e22; color: white; border: none; padding: 12px; border-radius: 4px; font-weight: bold; cursor: pointer; width: 100%; font-size: 16px; }
        .btn-ingresar:hover { background-color: #d35400; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; font-size: 14px; }
        th, td { text-align: left; padding: 10px; border-bottom: 1px solid #ddd; }
        th { background-color: #2c3e50; color: white; }
        tr:hover { background-color: #f9f9f9; }
        .alert-success { background-color: #d4edda; color: #155724; padding: 10px; border-radius: 4px; margin-bottom: 15px; }
    </style>
</head>
<body>

<a href="dashboard.php" class="btn-volver">&larr; Volver al Panel</a>

<div class="grid">
    <div class="card">
        <h2>Abastecer Inventario</h2>
        
        <?php if (isset($_SESSION['msg_ingreso'])): ?>
            <div class="alert-success">
                <?php echo $_SESSION['msg_ingreso']; unset($_SESSION['msg_ingreso']); ?>
            </div>
        <?php endif; ?>

        <form action="../controladores/ingresos_control.php" method="POST">
            <div class="form-group">
                <label for="id_producto">Seleccionar Licor / Artículo:</label>
                <select id="id_producto" name="id_producto" required>
                    <option value="">-- Seleccione un producto --</option>
                    <?php foreach ($productos as $prod): ?>
                        <option value="<?php echo $prod['id_producto']; ?>">
                            <?php echo htmlspecialchars($prod['nombre_articulo']); ?> (Stock actual: <?php echo $prod['stock_actual']; ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="cantidad">Cantidad Recibida (Unidades):</label>
                <input type="number" id="cantidad" name="cantidad" min="1" step="1" required placeholder="Ej: 24">
            </div>

            <button type="submit" class="btn-ingresar">Procesar Ingreso</button>
        </form>
    </div>

    <div class="card">
        <h2>Historial de Abastecimiento (Últimos movimientos)</h2>
        <table>
            <thead>
                <tr>
                    <th>Fecha / Hora</th>
                    <th>Producto</th>
                    <th>Cantidad</th>
                    <th>Registrado Por</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($historial) > 0): ?>
                    <?php foreach ($historial as $reg): ?>
                        <tr>
                            <td><?php echo date('d/m/Y H:i', strtotime($reg['fecha_registro'])); ?></td>
                            <td><strong><?php echo htmlspecialchars($reg['nombre_articulo']); ?></strong></td>
                            <td style="color: #27ae60; font-weight: bold;">+<?php echo $reg['cantidad_sumada']; ?> u.</td>
                            <td><?php echo htmlspecialchars($reg['nombre_completo']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" style="text-align: center; color: #999;">No se han registrado ingresos de mercadería todavía.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>