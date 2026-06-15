<?php
session_start();
require_once '../config/conexion.php';
if (!isset($_SESSION['id_usuario'])) { header("Location: login.php"); exit; }

$categorias = $pdo->query("SELECT * FROM categorias ORDER BY id_categoria DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Categorías</title>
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
        <h2>Nueva / Editar Categoría</h2>
        <form action="../controladores/categorias_control.php" method="POST">
            <input type="hidden" name="id_categoria" id="id_categoria" value="">
            <div class="form-group">
                <label>Nombre de la Categoría:</label>
                <input type="text" name="nombre_categoria" id="nombre_categoria" required>
            </div>
            <button type="submit" name="accion" value="guardar" style="background:#27ae60; color:white; border:none; padding:10px; width:100%; font-weight:bold; cursor:pointer;">Guardar Categoría</button>
        </form>
    </div>
    <div class="card">
        <h2>Categorías del Sistema</h2>
        <table>
            <thead><tr><th>ID</th><th>Nombre de Categoría</th><th>Acciones</th></tr></thead>
            <tbody>
                <?php foreach($categorias as $cat): ?>
                <tr>
                    <td><?php echo $cat['id_categoria']; ?></td>
                    <td><?php echo htmlspecialchars($cat['nombre_categoria']); ?></td>
                    <td>
                        <button onclick="editar('<?php echo $cat['id_categoria']; ?>', '<?php echo htmlspecialchars($cat['nombre_categoria'], ENT_QUOTES); ?>')" style="color:#2980b9; background:none; border:none; font-weight:bold; cursor:pointer;">Editar</button> | 
                        <a href="../controladores/categorias_control.php?accion=eliminar&id=<?php echo $cat['id_categoria']; ?>" onclick="return confirm('¿Seguro que deseas eliminar esta categoría?')" style="color:#c0392b; text-decoration:none; font-weight:bold;">Eliminar</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<script>
function editar(id, nombre) {
    document.getElementById('id_categoria').value = id;
    document.getElementById('nombre_categoria').value = nombre;
}
</script>
</body>
</html>