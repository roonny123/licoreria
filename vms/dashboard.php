<?php
// vms/dashboard.php
session_start();

if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.php");
    exit;
}

$nombre_usuario = $_SESSION['nombre'];
$rol_usuario    = $_SESSION['rol'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de Control - Licorería</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background-color: #f4f6f9; }
        .navbar { background-color: #2c3e50; color: white; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; }
        .navbar h2 { margin: 0; font-size: 20px; }
        .navbar a { color: #f39c12; text-decoration: none; font-weight: bold; }
        .container { max-width: 1000px; margin: 40px auto; padding: 0 20px; }
        .bienvenida { background: white; padding: 20px; border-radius: 6px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); margin-bottom: 30px; }
        .bienvenida h1 { margin: 0 0 5px 0; color: #2c3e50; }
        .menu-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; }
        .menu-card { background: white; padding: 25px; border-radius: 6px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); text-align: center; text-decoration: none; color: #333; display: flex; flex-direction: column; justify-content: center; border-bottom: 4px solid #bdc3c7; transition: transform 0.2s; }
        .menu-card:hover { transform: translateY(-3px); }
        .menu-card h3 { margin: 0 0 8px 0; font-size: 18px; color: #2c3e50; }
        .menu-card p { margin: 0; color: #7f8c8d; font-size: 13px; }
        
        /* Colores distintivos de módulos */
        .m-ventas { border-bottom-color: #c0392b; }
        .m-ingresos { border-bottom-color: #e67e22; }
        .m-productos { border-bottom-color: #2980b9; }
        .m-proveedores { border-bottom-color: #27ae60; }
        .m-usuarios { border-bottom-color: #9b59b6; }
        .m-reportes { border-bottom-color: #f1c40f; }
    </style>
</head>
<body>

<div class="navbar">
    <h2>Sistema de Control de Ventas e Inventario - Licorería</h2>
    <a href="../controladores/cerrar_sesion.php">Cerrar Sesión &rarr;</a>
</div>

<div class="container">
    <div class="bienvenida">
        <h1>Bienvenido, <?php echo htmlspecialchars($nombre_usuario); ?></h1>
        <p>Rol asignado: <strong><?php echo $rol_usuario; ?></strong> | Sistema de Gestión Comercial en Ejecución Nivel Humano.</p>
    </div>

    <div class="menu-grid">
        <a href="ventas.php" class="menu-card m-ventas">
            <h3>Punto de Venta (Caja)</h3>
            <p>Registrar ventas, carritos y aplicar descuentos automáticos.</p>
        </a>

        <a href="ingresos.php" class="menu-card m-ingresos">
            <h3>Ingreso de Almacén</h3>
            <p>Abastecer botellas y sumar stock al inventario actual.</p>
        </a>

        <?php if ($rol_usuario === 'Administrador'): ?>
            <a href="productos.php" class="menu-card m-productos">
                <h3>Catálogo de Productos</h3>
                <p>Crear, editar, eliminar licores y amarrar reglas de oferta.</p>
            </a>

            <a href="proveedores.php" class="menu-card m-proveedores">
                <h3>Gestión de Proveedores</h3>
                <p>Administrar empresas distribuidoras y contactos.</p>
            </a>

            <a href="usuarios.php" class="menu-card m-usuarios">
                <h3>Control de Usuarios</h3>
                <p>Administrar el personal de tienda y sus accesos.</p>
            </a>

            <a href="reportes.php" class="menu-card m-reportes">
                <h3>Balances y Reportes</h3>
                <p>Ver estados financieros, recaudación líquida y auditoría de cajas.</p>
            </a>
        <?php endif; ?>
    </div>
</div>

</body>
</html>