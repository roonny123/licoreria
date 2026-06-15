<?php
// controladores/carrito_acciones_avanzadas.php
session_start();
require_once '../config/conexion.php';

$accion = $_GET['accion'] ?? '';

if ($accion === 'buscar_cliente') {
    $nit = trim($_POST['nit_ci']);
    $stmt = $pdo->prepare("SELECT * FROM clientes WHERE nit_ci = ? LIMIT 1");
    $stmt->execute([$nit]);
    $c = $stmt->fetch();
    if ($c) {
        $_SESSION['cliente_seleccionado'] = ['id' => $c['id_cliente'], 'nombre' => $c['nombre_completo'], 'desc' => (float)$c['porcentaje_fidelidad']];
    } else {
        $_SESSION['cliente_seleccionado'] = ['id' => 1, 'nombre' => 'Cliente Minorista', 'desc' => 0.00];
    }
}

if ($accion === 'add_producto') {
    $id = (int)$_POST['id_producto']; $cant = (int)$_POST['cantidad'];
    $sql = "SELECT p.*, r.cantidad_minima, r.precio_especial, r.nombre_regla FROM productos p LEFT JOIN reglas_descuento r ON p.id_regla = r.id_regla WHERE p.id_producto = ?";
    $stmt = $pdo->prepare($sql); $stmt->execute([$id]); $p = $stmt->fetch();
    
    if($p) {
        $nueva_cant = $cant + ($_SESSION['carrito'][$id]['cantidad'] ?? 0);
        $precio_f = ($p['id_regla'] && $nueva_cant >= $p['cantidad_minima']) ? $p['precio_especial'] : $p['precio_unitario'];
        $_SESSION['carrito'][$id] = ['id' => $id, 'nombre' => $p['nombre_articulo'], 'cantidad' => $nueva_cant, 'precio_normal' => (float)$p['precio_unitario'], 'precio_final' => (float)$precio_f];
    }
}

if ($accion === 'add_combo') {
    $id_combo = (int)$_POST['id_combo'];
    $c = $pdo->query("SELECT * FROM combos_cabecera WHERE id_combo = $id_combo")->fetch();
    if($c) {
        $_SESSION['carrito_combos'][] = ['id' => $c['id_combo'], 'nombre' => $c['nombre_combo'], 'precio' => (float)$c['precio_combo']];
    }
}

if ($accion === 'vaciar') {
    $_SESSION['carrito'] = []; $_SESSION['carrito_combos'] = [];
    $_SESSION['cliente_seleccionado'] = ['id' => 1, 'nombre' => 'Cliente Minorista', 'desc' => 0.00];
}

header("Location: ../vms/ventas.php");
exit;
