<?php
// vms/usuarios.php
session_start();
require_once '../config/conexion.php';

// CONTROL DE SEGURIDAD: Solo el Administrador maneja el personal
if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] !== 'Administrador') {
    header("Location: dashboard.php");
    exit;
}

try {
    // Jalamos todos los usuarios ordenados de forma matemática por ID descendente
    $stmt = $pdo->query("SELECT id_usuario, nombre_completo, credencial_acceso, rol_sistema, estado_cuenta FROM usuarios ORDER BY id_usuario DESC");
    $lista_usuarios = $stmt->fetchAll();
} catch (PDOException $e) {
    die("Error en el servidor de usuarios: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Control de Usuarios - Licorería</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 20px; background-color: #f4f6f9; }
        .btn-volver { display: inline-block; margin-bottom: 20px; color: #2c3e50; text-decoration: none; font-weight: bold; }
        .grid { display: grid; grid-template-columns: 1fr 2.5fr; gap: 25px; max-width: 1200px; margin: 0 auto; }
        .card { background: white; padding: 20px; border-radius: 6px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); }
        h2 { margin-top: 0; color: #2c3e50; border-bottom: 2px solid #eee; padding-bottom: 10px; }
        .form-group { margin-bottom: 14px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; color: #555; }
        .form-group input, .form-group select { width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .btn-guardar { background-color: #9b59b6; color: white; border: none; padding: 10px 15px; border-radius: 4px; font-weight: bold; cursor: pointer; width: 100%; }
        .btn-guardar:hover { background-color: #8e44ad; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; font-size: 14px; }
        th, td { text-align: left; padding: 10px; border-bottom: 1px solid #ddd; }
        th { background-color: #2c3e50; color: white; }
        tr:hover { background-color: #f9f9f9; }
        .alert-success { background-color: #d4edda; color: #155724; padding: 10px; border-radius: 4px; margin-bottom: 15px; }
        .badge-status { padding: 3px 8px; border-radius: 12px; font-size: 11px; font-weight: bold; color: white; }
        .status-activo { background-color: #27ae60; }
        .status-suspendido { background-color: #c0392b; }
    </style>
</head>
<body>

<a href="dashboard.php" class="btn-volver">&larr; Volver al Panel</a>

<div class="grid">
    <div class="card">
        <h2>Nuevo Usuario</h2>
        
        <?php if (isset($_SESSION['msg_usuario'])): ?>
            <div class="alert-success">
                <?php echo $_SESSION['msg_usuario']; unset($_SESSION['msg_usuario']); ?>
            </div>
        <?php endif; ?>

        <form action="../controladores/usuarios_control.php" method="POST">
            <div class="form-group">
                <label for="nombre">Nombre Completo:</label>
                <input type="text" id="nombre" name="nombre_completo" required placeholder="Ej: Juan Pérez Flores">
            </div>

            <div class="form-group">
                <label for="credencial">Usuario / Login:</label>
                <input type="text" id="credencial" name="credencial_acceso" required placeholder="Ej: jperez" autocomplete="off">
            </div>

            <div class="form-group">
                <label for="password">Contraseña Inicial:</label>
                <input type="password" id="password" name="clave_seguridad" required placeholder="Mínimo 6 caracteres">
            </div>

            <div class="form-group">
                <label for="rol">Rol en el Sistema:</label>
                <select id="rol" name="rol_sistema" required>
                    <option value="Cajero">Cajero (Acceso Restringido)</option>
                    <option value="Administrador">Administrador (Acceso Total)</option>
                </select>
            </div>

            <button type="submit" class="btn-guardar">Registrar Empleado</button>
        </form>
    </div>

    <div class="card">
        <h2>Personal de Tienda Registrado</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre Completo</th>
                    <th>Usuario Acceso</th>
                    <th>Rol</th>
                    <th>Estado Cuenta</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($lista_usuarios as $usu): ?>
                    <tr>
                        <td><strong><?php echo $usu['id_usuario']; ?></strong></td>
                        <td><?php echo htmlspecialchars($usu['nombre_completo']); ?></td>
                        <td><code><?php echo htmlspecialchars($usu['credencial_acceso']); ?></code></td>
                        <td><?php echo $usu['rol_sistema']; ?></td>
                        <td>
                            <?php if ((int)$usu['estado_cuenta'] === 1): ?>
                                <span class="badge-status status-activo">Activo</span>
                            <?php else: ?>
                                <span class="badge-status status-suspendido">Suspendido</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="editar_usuario.php?id=<?php echo $usu['id_usuario']; ?>" style="color: #2980b9; text-decoration: none; font-weight: bold; margin-right: 12px;">Editar</a>
                            
                            <?php if ((int)$usu['id_usuario'] !== (int)$_SESSION['id_usuario']): ?>
                                <a href="../controladores/usuarios_estado.php?id=<?php echo $usu['id_usuario']; ?>&actual=<?php echo $usu['estado_cuenta']; ?>" 
                                   style="color: <?php echo ($usu['estado_cuenta'] == 1) ? '#c0392b' : '#27ae60'; ?>; text-decoration: none; font-weight: bold;">
                                    <?php echo ($usu['estado_cuenta'] == 1) ? 'Desactivar' : 'Activar'; ?>
                                </a>
                            <?php else: ?>
                                <small style="color: #999; font-style: italic;">Tu Cuenta</small>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>