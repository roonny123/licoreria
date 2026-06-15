<?php
// controladores/usuarios_editar_control.php
session_start();
require_once '../config/conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['rol']) && $_SESSION['rol'] === 'Administrador') {
    
    $id_usuario = (int)$_POST['id_usuario'];
    $nombre     = trim($_POST['nombre_completo']);
    $credencial = trim($_POST['credencial_acceso']);
    $rol        = $_POST['rol_sistema'];

    if ($id_usuario <= 0 || empty($nombre) || empty($credencial)) {
        header("Location: ../vms/usuarios.php");
        exit;
    }

    try {
        $stmt = $pdo->prepare("UPDATE usuarios SET nombre_completo = :nom, credencial_acceso = :cred, rol_sistema = :rol WHERE id_usuario = :id");
        $stmt->execute([
            'nom'  => $nombre,
            'cred' => $credencial,
            'rol'  => $rol,
            'id'   => $id_usuario
        ]);

        $_SESSION['msg_usuario'] = "Ficha de personal actualizada con éxito.";
        header("Location: ../vms/usuarios.php");
        exit;

    } catch (PDOException $e) {
        die("Error crítico al actualizar personal: " . $e->getMessage());
    }
} else {
    header("Location: ../vms/dashboard.php");
    exit;
}