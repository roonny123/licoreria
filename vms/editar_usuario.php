<?php
// vms/editar_usuario.php
session_start();
require_once '../config/conexion.php';

if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] !== 'Administrador') {
    header("Location: dashboard.php");
    exit;
}

$id_usuario = isset($_GET['id']) ? (int)$_GET['id'] : 0;

try {
    $stmt = $pdo->prepare("SELECT id_usuario, nombre_completo, credencial_acceso, rol_sistema FROM usuarios WHERE id_usuario = :id LIMIT 1");
    $stmt->execute(['id' => $id_usuario]);
    $user = $stmt->fetch();

    if (!$user) {
        die("El usuario seleccionado no existe.");
    }
} catch (PDOException $e) {
    die("Error interno: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Usuario - Licorería</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f6f9; padding: 40px; }
        .card-editar { background: white; padding: 30px; border-radius: 6px; max-width: 450px; margin: 0 auto; box-shadow: 0 4px 8px rgba(0,0,0,0.05); }
        h2 { margin-top: 0; color: #2c3e50; border-bottom: 2px solid #eee; padding-bottom: 10px; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; color: #555; }
        .form-group input, .form-group select { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .btn-actualizar { background-color: #9b59b6; color: white; border: none; padding: 12px; border-radius: 4px; font-weight: bold; cursor: pointer; width: 100%; font-size: 16px; }
        .btn-actualizar:hover { background-color: #8e44ad; }
        .cancelar { display: block; text-align: center; margin-top: 15px; color: #7f8c8d; text-decoration: none; }
    </style>
</head>
<body>

<div class="card-editar">
    <h2>Modificar Ficha de Personal</h2>
    
    <form action="../controladores/usuarios_editar_control.php" method="POST">
        <input type="hidden" name="id_usuario" value="<?php echo $user['id_usuario']; ?>">

        <div class="form-group">
            <label>Nombre Completo:</label>
            <input type="text" name="nombre_completo" value="<?php echo htmlspecialchars($user['nombre_completo']); ?>" required>
        </div>

        <div class="form-group">
            <label>Usuario / Login:</label>
            <input type="text" name="credencial_acceso" value="<?php echo htmlspecialchars($user['credencial_acceso']); ?>" required>
        </div>

        <div class="form-group">
            <label>Rol asignado:</label>
            <select name="rol_sistema" required>
                <option value="Cajero" <?php echo ($user['rol_sistema'] === 'Cajero') ? 'selected' : ''; ?>>Cajero (Acceso Restringido)</option>
                <option value="Administrador" <?php echo ($user['rol_sistema'] === 'Administrador') ? 'selected' : ''; ?>>Administrador (Acceso Total)</option>
            </select>
        </div>

        <button type="submit" class="btn-actualizar">Guardar Parámetros</button>
        <a href="usuarios.php" class="cancelar">Cancelar y regresar</a>
    </form>
</div>

</body>
</html>