<?php
session_start();
$conn = new mysqli('localhost', 'root', '', 'creditos_la_fuente');
if ($conn->connect_error) {
    die('Error de conexión: ' . $conn->connect_error);
}
include('includes/navbar.php');
?> 

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Generar Plan de Pagos</title>
    <link rel="stylesheet" href="css/planpago.css">
</head>
<body>
<div class="container">
    <h2>Generar Plan de Pagos</h2>

    <?php if (isset($_SESSION['mensaje'])): ?>
        <div class="mensaje"><?= $_SESSION['mensaje'] ?></div>
        <?php unset($_SESSION['mensaje']); ?>
    <?php endif; ?>

    <form action="procesos/procesar_plan_pago.php" method="POST">
        <label for="ci_cliente">CI/NIT del Cliente:</label>
        <input type="text" id="ci_cliente" name="ci_cliente" required>

        <label for="producto">Producto:</label>
        <select id="producto" name="producto" required>
            <option value="">-- Selecciona un Producto --</option>
            <?php
            $productos = $conn->query("SELECT id_producto, nombre, precio_unitario FROM Producto");
            while ($producto = $productos->fetch_assoc()): ?>
                <option value="<?= $producto['id_producto'] ?>" data-precio="<?= $producto['precio_unitario'] ?>">
                    <?= $producto['nombre'] . " ($" . $producto['precio_unitario'] . ")" ?>
                </option>
            <?php endwhile; ?>
        </select>

        <label for="plan">Plan de pagos:</label>
        <select id="plan" name="plan" required>
            <option value="">-- Selecciona un Plan --</option>
            <option value="3-10">3 meses - 10% interés</option>
            <option value="6-15">6 meses - 15% interés</option>
            <option value="8-20">8 meses - 20% interés</option>
            <option value="10-25">10 meses - 25% interés</option>
            <option value="12-30">12 meses - 30% interés</option>
        </select>

        <label for="fecha_inicio">Fecha de inicio de pagos:</label>
        <input type="date" id="fecha_inicio" name="fecha_inicio" required>

        <div id="preview"></div>

        <button type="submit" class="btn-primary">Generar Plan</button>
    </form>
</div>
<footer>
        <p>&copy; 2025 Créditos La Fuente - Todos los derechos reservados</p>
    </footer>

<script src="../plan_pagos.js"></script>
</body>
</html>

