<?php
// controladores/usuarios_estado.php
session_start();
require_once '../config/conexion.php';

if (isset($_GET['id']) && isset($_GET['actual']) && $_SESSION['rol'] === 'Administrador') {
    
    $id_usuario   = (int)$_GET['id'];
    $estado_actual = (int)$_GET['actual'];

    // Autoprotección: Impedir que el administrador se bloquee a sí mismo por error
    if ($id_usuario === (int)$_SESSION['id_usuario']) {
        header("Location: ../vms/usuarios.php");
        exit;
    }

    // Operación lógica: si es 1 pasa a 0, si es 0 pasa a 1
    $nuevo_estado = ($estado_actual === 1) ? 0 : 1;

    try {
        $stmt = $pdo->prepare("UPDATE usuarios SET estado_cuenta = :nuevo WHERE id_usuario = :id");
        $stmt->execute([
            'nuevo' => $nuevo_estado,
            'id'    => $id_usuario
        ]);

        $_SESSION['msg_usuario'] = "El estado de la cuenta fue modificado de forma exitosa.";
    } catch (PDOException $e) {
        die("Error al conmutar estado de cuenta: " . $e->getMessage());
    }
    
    header("Location: ../vms/usuarios.php");
    exit;
} else {
    header("Location: ../vms/dashboard.php");
    exit;
}