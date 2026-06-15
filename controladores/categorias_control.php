<?php
session_start();
require_once '../config/conexion.php';

if (!isset($_SESSION['id_usuario'])) { exit; }

$accion = $_POST['accion'] ?? $_GET['accion'] ?? '';

if ($accion === 'guardar') {
    $id = (int)$_POST['id_categoria'];
    $nombre = trim($_POST['nombre_categoria']);

    if (!empty($nombre)) {
        if ($id > 0) {
            $stmt = $pdo->prepare("UPDATE categorias SET nombre_categoria = ? WHERE id_categoria = ?");
            $stmt->execute([$nombre, $id]);
        } else {
            $stmt = $pdo->prepare("INSERT INTO categorias (nombre_categoria) VALUES (?)");
            $stmt->execute([$nombre]);
        }
    }
}

if ($accion === 'eliminar') {
    $id = (int)$_GET['id'];
    if ($id > 0) {
        try {
            $stmt = $pdo->prepare("DELETE FROM categorias WHERE id_categoria = ?");
            $stmt->execute([$id]);
        } catch (PDOException $e) {
            echo "<script>alert('No se puede eliminar: existen productos asociados a esta categoría.'); window.location='../vms/categorias.php';</script>";
            exit;
        }
    }
}

header("Location: ../vms/categorias.php");
exit;