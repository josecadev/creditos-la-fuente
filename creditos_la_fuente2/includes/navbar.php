<?php
// include/navbar.php

// Asegúrate de que la sesión esté iniciada
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Verifica si el usuario está autenticado
if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../login.php');
    exit();
}

$rol_usuario = $_SESSION['usuario_rol'];
?>

<!-- Barra de navegación -->
<nav>
    <ul>
        <?php if ($rol_usuario == 'Vendedor'): ?>
            <li><a href="registrar_venta_contado.php">Registrar venta al contado</a></li>
            <li><a href="generar_plan_pagos.php">Generar plan de pago</a></li>
            <li><a href="registrar_cliente.php">Registro de clientes</a></li>
        <?php elseif ($rol_usuario == 'Administrador'): ?>
            <li><a href="registrar_usuario.php">Gestionar Usuarios</a></li>
        <?php elseif ($rol_usuario == 'gerente'): ?>
            <li><a href="#">Ver Reportes</a></li>
            <li><a href="#">Análisis de Ventas</a></li>
        <?php endif; ?>
        <li><a href="logout.php">Cerrar sesión</a></li>
    </ul>
</nav>