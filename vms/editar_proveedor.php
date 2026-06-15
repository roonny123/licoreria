<?php
// vms/editar_proveedor.php
session_start();
require_once '../config/conexion.php';

if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] !== 'Administrador') {
    header("Location: dashboard.php");
    exit;
}

$id_proveedor = isset($_GET['id']) ? (int)$_GET['id'] : 0;

try {
    $stmt = $pdo->prepare("SELECT * FROM proveedores WHERE id_proveedor = :id LIMIT 1");
    $stmt->execute(['id' => $id_proveedor]);
    $proveedor = $stmt->fetch();

    if (!$proveedor) {
        die("El proveedor seleccionado no existe en el sistema.");
    }
} catch (PDOException $e) {
    die("Error en el servidor: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Proveedor - Licorería</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f6f9; padding: 40px; }
        .card-editar { background: white; padding: 30px; border-radius: 6px; max-width: 450px; margin: 0 auto; box-shadow: 0 4px 8px rgba(0,0,0,0.05); }
        h2 { margin-top: 0; color: #2c3e50; border-bottom: 2px solid #eee; padding-bottom: 10px; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; color: #555; }
        .form-group input { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .btn-actualizar { background-color: #27ae60; color: white; border: none; padding: 12px; border-radius: 4px; font-weight: bold; cursor: pointer; width: 100%; font-size: 16px; }
        .btn-actualizar:hover { background-color: #219150; }
        .cancelar { display: block; text-align: center; margin-top: 15px; color: #7f8c8d; text-decoration: none; }
    </style>
</head>
<body>

<div class="card-editar">
    <h2>Modificar Datos de Proveedor</h2>
    
    <form action="../controladores/proveedores_editar_control.php" method="POST">
        <input type="hidden" name="id_proveedor" value="<?php echo $proveedor['id_proveedor']; ?>">

        <div class="form-group">
            <label>Razón Social / Empresa:</label>
            <input type="text" name="razon_social" value="<?php echo htmlspecialchars($proveedor['razon_social']); ?>" required>
        </div>

        <div class="form-group">
            <label>Teléfono de Contacto:</label>
            <input type="text" name="contacto_telefono" value="<?php echo htmlspecialchars($proveedor['contacto_telefono'] ?? ''); ?>">
        </div>

        <button type="submit" class="btn-actualizar">Actualizar Proveedor</button>
        <a href="proveedores.php" class="cancelar">Cancelar y regresar</a>
    </form>
</div>

</body>
</html>