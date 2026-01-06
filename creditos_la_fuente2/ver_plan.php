<?php
session_start();
$conn = new mysqli('localhost', 'root', '', 'creditos_la_fuente');
if ($conn->connect_error) {
    die('Error de conexión: ' . $conn->connect_error);
}

if (!isset($_SESSION['resumen_plan'])) {
    header('Location: generar_plan_pagos.php');
    exit();
}

$plan = $_SESSION['resumen_plan'];
$id_producto = $plan['id_producto'];
$id_cliente = $plan['id_cliente'];
$numero_meses = $plan['numero_meses'];
$interes = $plan['interes'];
$fecha_inicio = $plan['fecha_inicio'];

$result = $conn->query("SELECT nombre, precio_unitario FROM Producto WHERE id_producto = $id_producto");
$producto = $result->fetch_assoc();
$nombre_producto = $producto['nombre'];
$precio_unitario = $producto['precio_unitario'];

$precio_total = $precio_unitario + ($precio_unitario * $interes / 100);

$result = $conn->query("
    SELECT PlanPago.id_plan
    FROM PlanPago
    JOIN Venta ON Venta.id_venta = PlanPago.id_venta
    WHERE Venta.id_cliente = $id_cliente
    ORDER BY PlanPago.id_plan DESC
    LIMIT 1
");
$plan_pago = $result->fetch_assoc();
$id_plan = $plan_pago['id_plan'];

$cuotas = $conn->query("SELECT * FROM Cuota WHERE id_plan = $id_plan ORDER BY numero_cuota ASC");
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Ver Plan de Pagos</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Resumen Plan de Pagos</h2>

    <table border="1" cellpadding="10" cellspacing="0" width="100%">
        <tr>
            <th>Producto</th>
            <th>Precio</th>
            <th>Plan</th>
            <th>Meses</th>
            <th>Interés %</th>
            <th>Total a Pagar</th>
        </tr>
        <tr>
            <td><?= $nombre_producto ?></td>
            <td><?= number_format($precio_unitario, 2) ?></td>
            <td><?= $id_plan ?></td>
            <td><?= $numero_meses ?></td>
            <td><?= $interes ?></td>
            <td><?= number_format($precio_total, 2) ?></td>
        </tr>
    </table>

    <h3 style="margin-top: 2rem;">Detalle de Cuotas</h3>

    <table border="1" cellpadding="10" cellspacing="0" width="100%">
        <tr>
            <th>Número de Cuota</th>
            <th>Fecha Vencimiento</th>
            <th>Estado</th>
        </tr>
        <?php while ($fila = $cuotas->fetch_assoc()): ?>
            <tr>
                <td><?= $fila['numero_cuota'] ?></td>
                <td><?= $fila['fecha_vencimiento'] ?></td>
                <td><?= $fila['pagada'] ? 'Pagada' : 'Pendiente' ?></td>
            </tr>
        <?php endwhile; ?>
    </table>
</div>

</body>
</html>

