<?php
// vms/editar_producto.php
session_start();
require_once '../config/conexion.php';

if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] !== 'Administrador') {
    header("Location: dashboard.php");
    exit;
}

// Recuperamos el ID enviado por la URL y validamos que sea un entero matemático real
$id_producto = isset($_GET['id']) ? (int)$_GET['id'] : 0;

try {
    // Consultamos los datos específicos del producto seleccionado
    $stmt = $pdo->prepare("SELECT * FROM productos WHERE id_producto = :id LIMIT 1");
    $stmt->execute(['id' => $id_producto]);
    $producto = $stmt->fetch();

    if (!$producto) {
        die("El producto solicitado no existe en el sistema.");
    }

    // Listas para los selectores mutables
    $categorias = $pdo->query("SELECT id_categoria, nombre_categoria FROM categorias ORDER BY nombre_categoria ASC")->fetchAll();
    $proveedores = $pdo->query("SELECT id_proveedor, razon_social FROM proveedores ORDER BY razon_social ASC")->fetchAll();
    $reglas = $pdo->query("SELECT id_regla, nombre_regla FROM reglas_descuento")->fetchAll();

} catch (PDOException $e) {
    die("Error en el servidor al cargar datos de edición: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Producto - Licorería</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f6f9; padding: 40px; }
        .card-editar { background: white; padding: 30px; border-radius: 6px; max-width: 500px; margin: 0 auto; box-shadow: 0 4px 8px rgba(0,0,0,0.05); }
        h2 { margin-top: 0; color: #2c3e50; border-bottom: 2px solid #eee; padding-bottom: 10px; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; color: #555; }
        .form-group input, .form-group select { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .btn-actualizar { background-color: #27ae60; color: white; border: none; padding: 12px; border-radius: 4px; font-weight: bold; cursor: pointer; width: 100%; font-size: 16px; }
        .btn-actualizar:hover { background-color: #219150; }
        .cancelar { display: block; text-align: center; margin-top: 15px; color: #7f8c8d; text-decoration: none; }
    </style>
</head>
<body>

<div class="card-editar">
    <h2>Modificar Parámetros de Producto</h2>
    
    <form action="../controladores/productos_editar_control.php" method="POST">
        <input type="hidden" name="id_producto" value="<?php echo $producto['id_producto']; ?>">

        <div class="form-group">
            <label>Nombre del Artículo / Licor:</label>
            <input type="text" name="nombre_articulo" value="<?php echo htmlspecialchars($producto['nombre_articulo']); ?>" required>
        </div>

        <div class="form-group">
            <label>Categoría:</label>
            <select name="id_categoria" required>
                <?php foreach ($categorias as $cat): ?>
                    <option value="<?php echo $cat['id_categoria']; ?>" <?php echo ($cat['id_categoria'] == $producto['id_categoria']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($cat['nombre_categoria']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Proveedor:</label>
            <select name="id_proveedor" required>
                <?php foreach ($proveedores as $prov): ?>
                    <option value="<?php echo $prov['id_proveedor']; ?>" <?php echo ($prov['id_proveedor'] == $producto['id_proveedor']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($prov['razon_social']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Regla de Descuento (Al por mayor):</label>
            <select name="id_regla">
                <option value="NULL">Sin descuento por cantidad</option>
                <?php foreach ($reglas as $reg): ?>
                    <option value="<?php echo $reg['id_regla']; ?>" <?php echo ($reg['id_regla'] == $producto['id_regla']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($reg['nombre_regla']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Precio Unitario Venta (Bs.):</label>
            <input type="number" name="precio_unitario" step="0.01" min="0" value="<?php echo $producto['precio_unitario']; ?>" required>
        </div>
        <div class="form-group">
            <label>Alerta de Stock Mínimo (Unidades):</label>
            <input type="number" name="stock_minimo" min="0" step="1" value="<?php echo $producto['stock_minimo']; ?>" required>
        </div>

        <button type="submit" class="btn-actualizar">Guardar Cambios</button>
        <a href="productos.php" class="cancelar">Cancelar y regresar</a>
    </form>
</div>

</body>
</html>