<?php
// vms/combos.php
session_start();
require_once '../config/conexion.php';
if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] !== 'Administrador') { header("Location: dashboard.php"); exit; }

$productos = $pdo->query("SELECT id_producto, nombre_articulo FROM productos")->fetchAll();
$combos = $pdo->query("SELECT * FROM combos_cabecera ORDER BY id_combo DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Configurador de Combos</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; background-color: #f4f6f9; }
        .card { background: white; padding: 20px; border-radius: 6px; max-width: 600px; margin: 0 auto 20px auto; box-shadow: 0 2px 5px rgba(0,0,0,0.05); }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; }
        .form-group input, .form-group select { width: 100%; padding: 8px; box-sizing: border-box; }
    </style>
</head>
<body>
<a href="dashboard.php" style="text-decoration:none; font-weight:bold;">&larr; Volver</a>
<div class="card" style="margin-top:20px;">
    <h2>Crear Pack / Combo Promocional</h2>
    <form action="../controladores/combos_control.php" method="POST">
        <div class="form-group"><label>Nombre del Combo:</label><input type="text" name="nombre_combo" required placeholder="Ej: Pack Parrillero"></div>
        <div class="form-group"><label>Precio de Venta del Combo (Bs.):</label><input type="number" name="precio_combo" step="0.10" required></div>
        
        <h3 style="border-bottom:1px solid #ddd; padding-bottom:5px;">Componentes del Combo</h3>
        <div style="display:grid; grid-template-columns: 2fr 1fr; gap:10px; margin-bottom:10px;">
            <select name="prod1" required><option value="">-- Producto 1 --</option><?php foreach($productos as $p) echo "<option value='{$p['id_producto']}'>{$p['nombre_articulo']}</option>"; ?></select>
            <input type="number" name="cant1" placeholder="Cant" min="1" required>
        </div>
        <div style="display:grid; grid-template-columns: 2fr 1fr; gap:10px; margin-bottom:15px;">
            <select name="prod2"><option value="">-- Producto 2 (Opcional) --</option><?php foreach($productos as $p) echo "<option value='{$p['id_producto']}'>{$p['nombre_articulo']}</option>"; ?></select>
            <input type="number" name="cant2" placeholder="Cant" min="1">
        </div>
        <button type="submit" style="background:#2980b9; color:white; border:none; padding:12px; width:100%; font-weight:bold; cursor:pointer;">Registrar Combo</button>
    </form>
</div>
</body>
</html>