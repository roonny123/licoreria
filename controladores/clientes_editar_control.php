<?php
// controladores/clientes_editar_control.php
session_start();
require_once '../config/conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['id_usuario'])) {
    
    $id_cliente = (int)$_POST['id_cliente'];
    $nit        = trim($_POST['nit_ci']);
    $nombre     = trim($_POST['nombre_completo']);
    $porcentaje = (float)$_POST['porcentaje'];

    // Validaciones de seguridad matemática en frío
    if ($id_cliente <= 1 || empty($nit) || empty($nombre) || $porcentaje < 0 || $porcentaje > 100) {
        header("Location: ../vms/clientes.php");
        exit;
    }

    try {
        $sql = "UPDATE clientes 
                SET nit_ci = :nit, nombre_completo = :nom, porcentaje_fidelidad = :por 
                WHERE id_cliente = :id";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'nit' => $nit,
            'nom' => $nombre,
            'por' => $porcentaje,
            'id'  => $id_cliente
        ]);

        header("Location: ../vms/clientes.php");
        exit;

    } catch (PDOException $e) {
        die("Error crítico al actualizar la ficha del cliente: " . $e->getMessage());
    }
} else {
    header("Location: ../vms/dashboard.php");
    exit;
}