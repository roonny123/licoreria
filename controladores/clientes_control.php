<?php
// controladores/clientes_control.php
session_start();
require_once '../config/conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['id_usuario'])) {
    $nit = trim($_POST['nit_ci']);
    $nombre = trim($_POST['nombre_completo']);
    $porcentaje = (float)$_POST['porcentaje'];

    try {
        $stmt = $pdo->prepare("INSERT INTO clientes (nit_ci, nombre_completo, porcentaje_fidelidad) VALUES (:nit, :nom, :por)");
        $stmt->execute(['nit' => $nit, 'nom' => $nombre, 'por' => $porcentaje]);
    } catch (PDOException $e) {}
    header("Location: ../vms/clientes.php");
    exit;
}