<?php
// vms/login.php
session_start();

// Si el usuario ya tiene una sesión activa, lo redirigimos directamente al panel
if (isset($_SESSION['id_usuario'])) {
    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Control de Acceso - Licorería</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .login-box {
            background-color: #ffffff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 360px;
        }
        .login-box h2 {
            margin-bottom: 24px;
            color: #333333;
            text-align: center;
        }
        .form-group {
            margin-bottom: 18px;
        }
        .form-group label {
            display: block;
            margin-bottom: 6px;
            color: #666666;
            font-weight: bold;
        }
        .form-group input {
            width: 100%;
            padding: 10px;
            border: 1px solid #cccccc;
            border-radius: 4px;
            box-sizing: border-box;
        }
        .btn-login {
            width: 100%;
            padding: 12px;
            background-color: #d9534f; /* Color representativo */
            border: none;
            border-radius: 4px;
            color: white;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }
        .btn-login:hover {
            background-color: #c9302c;
        }
        .alert-error {
            background-color: #f2dede;
            color: #a94442;
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 15px;
            text-align: center;
            font-size: 14px;
        }
    </style>
</head>
<body>

<div class="login-box">
    <h2>Sistema Licorería</h2>

    <!-- Si el controlador detecta un error, lo mostraremos aquí mediante la sesión -->
    <?php if (isset($_SESSION['error_login'])): ?>
        <div class="alert-error">
            <?php 
                echo $_SESSION['error_login']; 
                unset($_SESSION['error_login']); // Borramos el mensaje para que no se quede fijo
            ?>
        </div>
    <?php endif; ?>

    <!-- El formulario envía los datos por POST de forma segura al controlador -->
    <form action="../controladores/auth.php" method="POST">
        <div class="form-group">
            <label for="usuario">Usuario:</label>
            <input type="text" id="usuario" name="usuario" required autocomplete="off">
        </div>
        
        <div class="form-group">
            <label for="password">Contraseña:</label>
            <input type="password" id="password" name="password" required>
        </div>
        
        <button type="submit" class="btn-login">Ingresar al Sistema</button>
    </form>
</div>

</body>
</html>