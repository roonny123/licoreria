<?php
// controladores/usuarios_control.php
session_start();
require_once '../config/conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['rol']) && $_SESSION['rol'] === 'Administrador') {
    
    $nombre     = trim($_POST['nombre_completo']);
    $credencial = trim($_POST['credencial_acceso']);
    $password   = trim($_POST['clave_seguridad']);
    $rol        = $_POST['rol_sistema'];

    if (empty($nombre) || empty($credencial) || strlen($password) < 4) {
        $_SESSION['msg_usuario'] = "Error: Datos inválidos o contraseña demasiado corta.";
        header("Location: ../vms/usuarios.php");
        exit;
    }

    try {
        // Encriptación matemática nativa del servidor
        $password_hash = password_hash($password, PASSWORD_DEFAULT);

        // Todo usuario ingresa con estado_cuenta = 1 (Activo) por defecto
        $sql = "INSERT INTO usuarios (nombre_completo, credencial_acceso, clave_seguridad, rol_sistema, estado_cuenta) 
                VALUES (:nombre, :credencial, :clave, :rol, 1)";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'nombre'     => $nombre,
            'credencial' => $credencial,
            'clave'      => $password_hash,
            'rol'        => $rol
        ]);

        $_SESSION['msg_usuario'] = "Nuevo empleado registrado correctamente en el sistema.";
        header("Location: ../vms/usuarios.php");
        exit;

    } catch (PDOException $e) {
        // Si el nombre de usuario ya existe, el motor disparará un error por índice UNIQUE
        if ($e->getCode() === '23000' || $e->getCode() == 23000) {
            $_SESSION['msg_usuario'] = "Error: El nombre de usuario '" . $credencial . "' ya está en uso.";
        } else {
            $_SESSION['msg_usuario'] = "Fallo interno al registrar usuario.";
        }
        header("Location: ../vms/usuarios.php");
        exit;
    }
} else {
    header("Location: ../vms/dashboard.php");
    exit;
}