<?php
// controladores/ingresos_control.php
session_start();
require_once '../config/conexion.php';

// Seguridad: Verificar sesión activa y origen correcto por POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['id_usuario'])) {
    
    $id_producto     = (int)$_POST['id_producto'];
    $cantidad_sumar  = (int)$_POST['cantidad'];
    $id_usuario_mve  = (int)$_SESSION['id_usuario']; // ID de quien está operando la interfaz

    // Validación estricta de variables en el lado del servidor
    if ($id_producto <= 0 || $cantidad_sumar <= 0) {
        header("Location: ../vms/ingresos.php");
        exit;
    }

    try {
        // Iniciamos una transacción para asegurar consistencia absoluta
        $pdo->beginTransaction();

        // 1. Insertar el registro de auditoría en la tabla de control histórico
        $sql_auditoria = "INSERT INTO ingresos_mercaderia (id_producto, id_usuario, cantidad_sumada) 
                          VALUES (:id_prod, :id_usu, :cant)";
        $stmt_aud = $pdo->prepare($sql_auditoria);
        $stmt_aud->execute([
            'id_prod' => $id_producto,
            'id_usu'  => $id_usuario_mve,
            'cant'    => $cantidad_sumar
        ]);

        // 2. Operación Matemática Directa: Modificar la tabla productos sumando la cantidad
        $sql_update_stock = "UPDATE productos 
                             SET stock_actual = stock_actual + :cant 
                             WHERE id_producto = :id_prod";
        $stmt_stock = $pdo->prepare($sql_update_stock);
        $stmt_stock->execute([
            'cant'    => $cantidad_sumar,
            'id_prod' => $id_producto
        ]);

        // Si ambas sentencias se ejecutaron correctamente, consolidamos los cambios
        $pdo->commit();

        $_SESSION['msg_ingreso'] = "El stock ha sido actualizado matemáticamente con éxito.";
        header("Location: ../vms/ingresos.php");
        exit;

    } catch (PDOException $e) {
        // En caso de cualquier falla del motor, revertimos todo para no corromper datos
        $pdo->rollBack();
        die("Error crítico de consistencia en almacén: " . $e->getMessage());
    }

} else {
    header("Location: ../vms/dashboard.php");
    exit;
}