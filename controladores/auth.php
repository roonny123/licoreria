<?php
// controladores/auth.php
session_start();

// Importamos el archivo de conexión que creamos en el paso anterior
require_once '../config/conexion.php';

// Verificamos que los datos hayan llegado estrictamente por el método POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Limpiamos espacios en blanco de las entradas para evitar errores de tipeo
    $user_input = trim($_POST['usuario']);
    $pass_input = trim($_POST['password']);


    // Si alguno de los campos viaja vacío de forma maliciosa o por error
    if (empty($user_input) || empty($pass_input)) {
        $_SESSION['error_login'] = "Por favor, llene todos los campos.";
        header("Location: ../vms/login.php");
        exit;
    }

    try {
        // Consultamos de forma segura si la credencial existe en la base de datos
        // Usamos consultas preparadas para evitar inyecciones SQL
        $stmt = $pdo->prepare("SELECT id_usuario, nombre_completo, clave_seguridad, rol_sistema, estado_cuenta FROM usuarios WHERE credencial_acceso = :usuario LIMIT 1");
        $stmt->execute(['usuario' => $user_input]);
        $usuario = $stmt->fetch();

        // Operación lógica de verificación
        if ($usuario) {
            
            // 1. Validar si la cuenta está dada de baja o desactivada
            if ((int)$usuario['estado_cuenta'] === 0) {
                $_SESSION['error_login'] = "Esta cuenta se encuentra desactivada. Contacte al Administrador.";
                header("Location: ../vms/login.php");
                exit;
            }

            // 2. Validar matemáticamente la firma de la contraseña encriptada (Hash)
            if (password_verify($pass_input, $usuario['clave_seguridad'])) {
                
                // Si la clave es correcta, regeneramos el ID de sesión por seguridad
                session_regenerate_id(true);

                // Almacenamos los datos vitales en la sesión global del servidor
                $_SESSION['id_usuario'] = $usuario['id_usuario'];
                $_SESSION['nombre']     = $usuario['nombre_completo'];
                $_SESSION['rol']        = $usuario['rol_sistema']; // 'Administrador' o 'Cajero'

                // Acceso concedido, redirigimos al panel principal
                header("Location: ../vms/dashboard.php");
                exit;
                
            } else {
                // Contraseña incorrecta
                $_SESSION['error_login'] = "Credenciales incorrectas. Intente de nuevo.";
                header("Location: ../vms/login.php");
                exit;
            }

        } else {
            // El nombre de usuario no existe en la base de datos
            $_SESSION['error_login'] = "Credenciales incorrectas. Intente de nuevo.";
            header("Location: ../vms/login.php");
            exit;
        }

    } catch (PDOException $e) {
        // Manejo interno de fallos en el servidor de base de datos
        $_SESSION['error_login'] = "Error del sistema al procesar la solicitud.";
        header("Location: ../vms/login.php");
        exit;
    }

} else {
    // Si intentan entrar a este archivo directamente tecleando la URL en el navegador, los expulsamos
    header("Location: ../vms/login.php");
    exit;
}