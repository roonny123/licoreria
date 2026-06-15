<?php
// controladores/carrito_acciones.php
session_start();
require_once '../config/conexion.php';

$accion = isset($_GET['accion']) ? $_GET['accion'] : '';

if ($accion === 'agregar' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_producto = (int)$_POST['id_producto'];
    $cantidad    = (int)$_POST['cantidad'];

    if ($id_producto <= 0 || $cantidad <= 0) {
        header("Location: ../vms/ventas.php");
        exit;
    }

    try {
        // Consultamos el producto y si tiene una regla de descuento amarrada
        $sql = "SELECT p.*, r.cantidad_minima, r.precio_especial, r.nombre_regla 
                FROM productos p 
                LEFT JOIN reglas_descuento r ON p.id_regla = r.id_regla 
                WHERE p.id_producto = :id LIMIT 1";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['id' => $id_producto]);
        $prod = $stmt->fetch();

        if (!$prod) {
            $_SESSION['msg_caja'] = "El producto no existe.";
            header("Location: ../vms/ventas.php");
            exit;
        }

        // Si ya hay unidades de este producto en el carrito, sumamos la cantidad actual para evaluar la regla completa
        $cantidad_total_evaluar = $cantidad;
        if (isset($_SESSION['carrito'][$id_producto])) {
            $cantidad_total_evaluar += $_SESSION['carrito'][$id_producto]['cantidad'];
        }

        // Validación estricta de Stock
        if ($cantidad_total_evaluar > $prod['stock_actual']) {
            $_SESSION['msg_caja'] = "Operación abortada: No hay suficiente stock en almacén. Stock actual disponible: " . $prod['stock_actual'] . " unidades.";
            header("Location: ../vms/ventas.php");
            exit;
        }

        // --- EVALUACIÓN LÓGICA Y MATEMÁTICA DE LA REGLA DE DESCUENTO ---
        $precio_final_aplicar = $prod['precio_unitario'];
        $nombre_regla_activa  = "Precio Regular Fijo";

        // Si el producto posee una regla asignada y la cantidad total alcanza o supera el mínimo requerido
        if ($prod['id_regla'] !== null && $cantidad_total_evaluar >= $prod['cantidad_minima']) {
            $precio_final_aplicar = $prod['precio_especial']; // Se aplica el precio rebajado por unidad
            $nombre_regla_activa  = "¡Descuento Aplicado!: " . $prod['nombre_regla'];
        }

        // Insertamos o actualizamos los valores calculados en la sesión
        $_SESSION['carrito'][$id_producto] = [
            'id'            => $prod['id_producto'],
            'nombre'        => $prod['nombre_articulo'],
            'cantidad'      => $cantidad_total_evaluar,
            'precio_normal' => (float)$prod['precio_unitario'],
            'precio_final'  => (float)$precio_final_aplicar,
            'regla_nombre'  => $nombre_regla_activa
        ];

        // RE-EVALUACIÓN DE CONTINGENCIA: Si el primer artículo no tenía descuento pero al sumar unidades ya califica,
        // modificamos el precio final de todo el bloque de golpe para que sea justo para el cliente
        if ($prod['id_regla'] !== null && $_SESSION['carrito'][$id_producto]['cantidad'] >= $prod['cantidad_minima']) {
            $_SESSION['carrito'][$id_producto]['precio_final'] = (float)$prod['precio_especial'];
            $_SESSION['carrito'][$id_producto]['regla_nombre'] = "¡Descuento Aplicado!: " . $prod['nombre_regla'];
        }

    } catch (PDOException $e) {
        die("Error en motor transaccional de caja: " . $e->getMessage());
    }
}

if ($accion === 'vaciar') {
    $_SESSION['carrito'] = [];
}

header("Location: ../vms/ventas.php");
exit;