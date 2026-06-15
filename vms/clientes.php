<?php
// vms/clientes.php
session_start();
require_once '../config/conexion.php';

if (!isset($_SESSION['id_usuario'])) { header("Location: login.php"); exit; }

try {
    $clientes = $pdo->query("SELECT * FROM clientes WHERE id_cliente > 1 ORDER BY id_cliente DESC")->fetchAll();
} catch (PDOException $e) { die("Error: " . $e->getMessage()); }
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Clientes</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; background-color: #f4f6f9; }
        .grid { display: grid; grid-template-columns: 1fr 2fr; gap: 20px; max-width: 1000px; margin: 0 auto; }
        .card { background: white; padding: 20px; border-radius: 6px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; }
        .form-group input { width: 100%; padding: 8px; box-sizing: border-box; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 10px; border-bottom: 1px solid #ddd; text-align: left; }
        th { background: #2c3e50; color: white; }
    </style>
</head>
<body>
<a href="dashboard.php" style="text-decoration:none; font-weight:bold;">&larr; Volver</a>
<div class="grid" style="margin-top:20px;">
    <div class="card">
        <h2>Nuevo Cliente</h2>
        <form action="../controladores/clientes_control.php" method="POST">
            <div class="form-group"><label>NIT / CI:</label><input type="text" name="nit_ci" required></div>
            <div class="form-group"><label>Nombre Completo:</label><input type="text" name="nombre_completo" required></div>
            <div class="form-group"><label>% Descuento Fidelidad:</label><input type="number" name="porcentaje" min="0" max="100" step="0.5" value="0"></div>
            <button type="submit" style="background:#27ae60; color:white; border:none; padding:10px; width:100%; font-weight:bold; cursor:pointer;">Guardar</button>
        </form>
    </div>
    <div class="card">
        <h2>Clientes Registrados</h2>
        <table>
            <thead>
                <tr>
                    <th>NIT/CI</th>
                    <th>Nombre</th>
                    <th>% Fidelidad</th>
                    <th>Acciones</th> </tr>
            </thead>
            <tbody>
                <?php foreach($clientes as $c): ?>
                <tr>
                    <td><?php echo htmlspecialchars($c['nit_ci']); ?></td>
                    <td><?php echo htmlspecialchars($c['nombre_completo']); ?></td>
                    <td><strong><?php echo $c['porcentaje_fidelidad']; ?>%</strong></td>
                    <td>
                        <a href="editar_cliente.php?id=<?php echo $c['id_cliente']; ?>" style="color: #2980b9; text-decoration: none; font-weight: bold;">Editar</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>