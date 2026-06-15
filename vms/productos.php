<?php
// vms/productos.php
session_start();
require_once '../config/conexion.php';

// CONTROL DE SEGURIDAD: Solo el Administrador puede gestionar el catálogo
if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] !== 'Administrador') {
    header("Location: dashboard.php");
    exit;
}

try {
    // 1. Consultar todos los productos con sus relaciones para armar la tabla informativa
    $sql_productos = "SELECT p.id_producto, p.nombre_articulo, p.precio_unitario, p.stock_actual, 
                             c.nombre_categoria, prov.razon_social, r.nombre_regla
                      FROM productos p
                      INNER JOIN categorias c ON p.id_categoria = c.id_categoria
                      INNER JOIN proveedores prov ON p.id_proveedor = prov.id_proveedor
                      LEFT JOIN reglas_descuento r ON p.id_regla = r.id_regla
                      ORDER BY p.id_producto DESC";
    $lista_productos = $pdo->query($sql_productos)->fetchAll();

    // 2. Consultar listas auxiliares para llenar los selectores del formulario
    $categorias = $pdo->query("SELECT id_categoria, nombre_categoria FROM categorias ORDER BY nombre_categoria ASC")->fetchAll();
    $proveedores = $pdo->query("SELECT id_proveedor, razon_social FROM proveedores ORDER BY razon_social ASC")->fetchAll();
    $reglas = $pdo->query("SELECT id_regla, nombre_regla, cantidad_minima, precio_especial FROM reglas_descuento")->fetchAll();

} catch (PDOException $e) {
    die("Error en el servidor de catálogo: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Catálogo de Productos - Licorería</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 20px; background-color: #f4f6f9; }
        .btn-volver { display: inline-block; margin-bottom: 20px; color: #2c3e50; text-decoration: none; font-weight: bold; }
        .grid { display: grid; grid-template-columns: 1fr 3fr; gap: 25px; max-width: 1300px; margin: 0 auto; }
        .card { background: white; padding: 20px; border-radius: 6px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); }
        h2 { margin-top: 0; color: #2c3e50; border-bottom: 2px solid #eee; padding-bottom: 10px; }
        .form-group { margin-bottom: 14px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; color: #555; }
        .form-group input, .form-group select { width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .btn-guardar { background-color: #2980b9; color: white; border: none; padding: 10px 15px; border-radius: 4px; font-weight: bold; cursor: pointer; width: 100%; }
        .btn-guardar:hover { background-color: #216fa2; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; font-size: 14px; }
        th, td { text-align: left; padding: 10px; border-bottom: 1px solid #ddd; }
        th { background-color: #2c3e50; color: white; }
        tr:hover { background-color: #f9f9f9; }
        .alert-success { background-color: #d4edda; color: #155724; padding: 10px; border-radius: 4px; margin-bottom: 15px; }
        .badge-stock { background-color: #27ae60; color: white; padding: 3px 7px; border-radius: 4px; font-weight: bold; }
        .badge-low { background-color: #c0392b; }
    </style>
</head>
<body>

<a href="dashboard.php" class="btn-volver">&larr; Volver al Panel</a>

<div class="grid">
    <div class="card">
        <h2>Nuevo Producto</h2>
        
        <?php if (isset($_SESSION['msg_producto'])): ?>
            <div class="alert-success">
                <?php echo $_SESSION['msg_producto']; unset($_SESSION['msg_producto']); ?>
            </div>
        <?php endif; ?>

        <form action="../controladores/productos_control.php" method="POST">
            <div class="form-group">
                <label for="nombre">Nombre del Artículo / Licor:</label>
                <input type="text" id="nombre" name="nombre_articulo" required placeholder="Ej: Ron Flor de Caña 7 Años">
            </div>

            <div class="form-group">
                <label for="categoria">Categoría:</label>
                <select id="categoria" name="id_categoria" required>
                    <option value="">-- Seleccionar --</option>
                    <?php foreach ($categorias as $cat): ?>
                        <option value="<?php echo $cat['id_categoria']; ?>"><?php echo htmlspecialchars($cat['nombre_categoria']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="proveedor">Proveedor:</label>
                <select id="proveedor" name="id_proveedor" required>
                    <option value="">-- Seleccionar --</option>
                    <?php foreach ($proveedores as $prov): ?>
                        <option value="<?php echo $prov['id_proveedor']; ?>"><?php echo htmlspecialchars($prov['razon_social']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="regla">Regla de Descuento (Al por mayor):</label>
                <select id="regla" name="id_regla">
                    <option value="NULL">Sin descuento por cantidad</option>
                    <?php foreach ($reglas as $reg): ?>
                        <option value="<?php echo $reg['id_regla']; ?>">
                            <?php echo htmlspecialchars($reg['nombre_regla']); ?> (Min: <?php echo $reg['cantidad_minima']; ?> u. &rarr; P.Esp: <?php echo $reg['precio_special'] = $reg['precio_especial']; ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="precio">Precio Unitario Venta (Bs.):</label>
                <input type="number" id="precio" name="precio_unitario" step="0.01" min="0" required placeholder="0.00">
            </div>

            <div class="form-group">
                <label>Stock Inicial de Apertura:</label>
                <input type="number" name="stock_actual" min="0" value="0" required>
            </div>

            <div class="form-group">
                <label>Alerta de Stock Mínimo (Límite):</label>
                <input type="number" name="stock_minimo" min="0" value="10" required>
            </div>

            <button type="submit" class="btn-guardar">Guardar Producto</button>
        </form>
    </div>

    <div class="card">
        <h2>Inventario Actual de Productos</h2>
        
        <?php if (isset($_SESSION['msg_prod_accion'])): ?>
            <div class="alert-success" style="background-color: #d1ecf1; color: #0c5460;">
                <?php echo $_SESSION['msg_prod_accion']; unset($_SESSION['msg_prod_accion']); ?>
            </div>
        <?php endif; ?>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Descripción / Licor</th>
                    <th>Categoría</th>
                    <th>Precio Detalle</th>
                    <th>Regla Mayorista</th>
                    <th>Stock</th>
                    <th>Acciones</th> </tr>
            </thead>
            <tbody>
                <?php if (count($lista_productos) > 0): ?>
                    <?php foreach ($lista_productos as $prod): ?>
                        <tr>
                            <td><strong><?php echo $prod['id_producto']; ?></strong></td>
                            <td><?php echo htmlspecialchars($prod['nombre_articulo']); ?></td>
                            <td><?php echo htmlspecialchars($prod['nombre_categoria']); ?></td>
                            <td><?php echo number_format($prod['precio_unitario'], 2); ?> Bs.</td>
                            <td><small><?php echo htmlspecialchars($prod['nombre_regla'] ?? 'Ninguna'); ?></small></td>
                            <td>
                                <span class="badge-stock <?php echo ($prod['stock_actual'] < 10) ? 'badge-low' : ''; ?>">
                                    <?php echo $prod['stock_actual']; ?>
                                </span>
                            </td>
                            <td>
                                <a href="editar_producto.php?id=<?php echo $prod['id_producto']; ?>" style="color: #2980b9; text-decoration: none; font-weight: bold; margin-right: 10px;">Editar</a>
                                
                                <a href="../controladores/productos_eliminar.php?id=<?php echo $prod['id_producto']; ?>" 
                                   style="color: #c0392b; text-decoration: none; font-weight: bold;" 
                                   onclick="return confirm('¿Está seguro de eliminar este producto del catálogo?');">
                                   Eliminar
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" style="text-align: center; color: #999;">No hay productos registrados en el catálogo.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>