<?php
// vms/proveedores.php
session_start();
require_once '../config/conexion.php';

// CONTROL DE SEGURIDAD: Si no es Admin, lo botamos al dashboard
if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] !== 'Administrador') {
    header("Location: dashboard.php");
}

try {
    // Consulta matemática limpia llamando al ID real de la base de datos
    $stmt = $pdo->query("SELECT id_proveedor, razon_social, contacto_telefono FROM proveedores ORDER BY id_proveedor DESC");
    $lista_proveedores = $stmt->fetchAll();
} catch (PDOException $e) {
    die("Error al consultar proveedores: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Proveedores - Licorería</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 20px; background-color: #f4f6f9; }
        .btn-volver { display: inline-block; margin-bottom: 20px; color: #2c3e50; text-decoration: none; font-weight: bold; }
        .grid { display: grid; grid-template-columns: 1fr 2fr; gap: 30px; max-width: 1100px; margin: 0 auto; }
        .card { background: white; padding: 20px; border-radius: 6px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); }
        h2 { margin-top: 0; color: #2c3e50; border-bottom: 2px solid #eee; padding-bottom: 10px; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; color: #555; }
        .form-group input { width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .btn-guardar { background-color: #27ae60; color: white; border: none; padding: 10px 15px; border-radius: 4px; font-weight: bold; cursor: pointer; width: 100%; }
        .btn-guardar:hover { background-color: #219150; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { text-align: left; padding: 12px; border-bottom: 1px solid #ddd; }
        th { background-color: #2c3e50; color: white; }
        tr:hover { background-color: #f9f9f9; }
        .alert-success { background-color: #d4edda; color: #155724; padding: 10px; border-radius: 4px; margin-bottom: 15px; }
        .alert-info { background-color: #d1ecf1; color: #0c5460; padding: 10px; border-radius: 4px; margin-bottom: 15px; }
    </style>
</head>
<body>

<a href="dashboard.php" class="btn-volver">&larr; Volver al Panel</a>

<div style="max-width: 1100px; margin: 0 auto;">
    <?php if (isset($_SESSION['msg_prov_accion'])): ?>
        <div class="alert-info">
            <?php echo $_SESSION['msg_prov_accion']; unset($_SESSION['msg_prov_accion']); ?>
        </div>
    <?php endif; ?>
</div>

<div class="grid">
    <div class="card">
        <h2>Nuevo Proveedor</h2>
        
        <?php if (isset($_SESSION['msg_proveedor'])): ?>
            <div class="alert-success">
                <?php echo $_SESSION['msg_proveedor']; unset($_SESSION['msg_proveedor']); ?>
            </div>
        <?php endif; ?>

        <form action="../controladores/proveedores_control.php" method="POST">
            <div class="form-group">
                <label for="razon_social">Razón Social / Nombre Empresa:</label>
                <input type="text" id="razon_social" name="razon_social" required placeholder="Ej: Distribuidora Oriente">
            </div>
            <div class="form-group">
                <label for="telefono">Teléfono de Contacto:</label>
                <input type="text" id="telefono" name="telefono" placeholder="Ej: 71234567">
            </div>
            <button type="submit" class="btn-guardar">Registrar Proveedor</button>
        </form>
    </div>

    <div class="card">
        <h2>Proveedores Registrados</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Razón Social / Empresa</th>
                    <th>Teléfono</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($lista_proveedores) > 0): ?>
                    <?php foreach ($lista_proveedores as $prov): ?>
                        <tr>
                            <td><strong><?php echo $prov['id_proveedor']; ?></strong></td>
                            <td><?php echo htmlspecialchars($prov['razon_social']); ?></td>
                            <td><?php echo htmlspecialchars($prov['contacto_telefono'] ?? 'Sin teléfono'); ?></td>
                            <td>
                                <a href="editar_proveedor.php?id=<?php echo $prov['id_proveedor']; ?>" style="color: #2980b9; text-decoration: none; font-weight: bold; margin-right: 10px;">Editar</a>
                                
                                <a href="../controladores/proveedores_eliminar.php?id=<?php echo $prov['id_proveedor']; ?>" 
                                   style="color: #c0392b; text-decoration: none; font-weight: bold;" 
                                   onclick="return confirm('¿Está seguro de eliminar este proveedor? Se bloqueará si tiene productos asociados.');">
                                   Eliminar
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" style="text-align: center; color: #999;">No hay proveedores registrados aún.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>