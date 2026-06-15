<?php
// vms/editar_cliente.php
session_start();
require_once '../config/conexion.php';

if (!isset($_SESSION['id_usuario'])) { 
    header("Location: login.php"); 
    exit; 
}

// Recuperamos el ID del cliente por la URL de forma segura
$id_cliente = isset($_GET['id']) ? (int)$_GET['id'] : 0;

try {
    $stmt = $pdo->prepare("SELECT * FROM clientes WHERE id_cliente = :id AND id_cliente > 1 LIMIT 1");
    $stmt->execute(['id' => $id_cliente]);
    $cliente = $stmt->fetch();

    // Protección por si intentan editar manualmente un ID inexistente o el cliente 1 (por defecto)
    if (!$cliente) {
        die("El registro del cliente no existe o está protegido por el sistema.");
    }
} catch (PDOException $e) {
    die("Error interno del servidor: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Modificar Cliente - Licorería</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f6f9; padding: 40px; }
        .card-editar { background: white; padding: 30px; border-radius: 6px; max-width: 450px; margin: 0 auto; box-shadow: 0 4px 8px rgba(0,0,0,0.05); }
        h2 { margin-top: 0; color: #2c3e50; border-bottom: 2px solid #eee; padding-bottom: 10px; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; color: #555; }
        .form-group input { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .btn-actualizar { background-color: #27ae60; color: white; border: none; padding: 12px; border-radius: 4px; font-weight: bold; cursor: pointer; width: 100%; font-size: 16px; }
        .btn-actualizar:hover { background-color: #219a52; }
        .cancelar { display: block; text-align: center; margin-top: 15px; color: #7f8c8d; text-decoration: none; }
    </style>
</head>
<body>

<div class="card-editar">
    <h2>Actualizar Parámetros de Cliente</h2>
    
    <form action="../controladores/clientes_editar_control.php" method="POST">
        <input type="hidden" name="id_cliente" value="<?php echo $cliente['id_cliente']; ?>">

        <div class="form-group">
            <label>NIT / Cédula de Identidad:</label>
            <input type="text" name="nit_ci" value="<?php echo htmlspecialchars($cliente['nit_ci']); ?>" required>
        </div>

        <div class="form-group">
            <label>Nombre Completo / Razón Social:</label>
            <input type="text" name="nombre_completo" value="<?php echo htmlspecialchars($cliente['nombre_completo']); ?>" required>
        </div>

        <div class="form-group">
            <label>Porcentaje de Descuento por Fidelidad (%):</label>
            <input type="number" name="porcentaje" min="0" max="100" step="0.1" value="<?php echo $cliente['porcentaje_fidelidad']; ?>" required>
        </div>

        <button type="submit" class="btn-actualizar">Actualizar Ficha</button>
        <a href="clientes.php" class="cancelar">Cancelar y regresar</a>
    </form>
</div>

</body>
</html>