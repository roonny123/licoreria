<?php
// controladores/combos_control.php
session_start();
require_once '../config/conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_SESSION['rol'] === 'Administrador') {
    $nombre = trim($_POST['nombre_combo']);
    $precio = (float)$_POST['precio_combo'];
    
    $p1 = (int)$_POST['prod1']; $c1 = (int)$_POST['cant1'];
    $p2 = isset($_POST['prod2']) ? (int)$_POST['prod2'] : 0;
    $c2 = isset($_POST['cant2']) ? (int)$_POST['cant2'] : 0;

    try {
        $pdo->beginTransaction();
        $stmt = $pdo->prepare("INSERT INTO combos_cabecera (nombre_combo, precio_combo) VALUES (?, ?)");
        $stmt->execute([$nombre, $precio]);
        $id_combo = $pdo->lastInsertId();

        $stmt_det = $pdo->prepare("INSERT INTO combos_detalle (id_combo, id_producto, cantidad_requerida) VALUES (?, ?, ?)");
        $stmt_det->execute([$id_combo, $p1, $c1]);
        
        if ($p2 > 0 && $c2 > 0) {
            $stmt_det->execute([$id_combo, $p2, $c2]);
        }
        $pdo->commit();
    } catch (PDOException $e) { $pdo->rollBack(); die($e->getMessage()); }
    header("Location: ../vms/combos.php");
    exit;
}