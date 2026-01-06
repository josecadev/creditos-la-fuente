<?php
session_start();
require_once '../includes/fpdf/fpdf.php';

$conn = new mysqli('localhost', 'root', '', 'creditos_la_fuente');
if ($conn->connect_error) {
    die('Error de conexión: ' . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ci_cliente = $_POST['ci_cliente'];
    $id_producto = $_POST['producto'];
    $plan = explode('-', $_POST['plan']); // "3-10"
    $num_meses = intval($plan[0]);
    $interes = intval($plan[1]);
    $fecha_inicio = $_POST['fecha_inicio'];

    // 1. Verificar compra previa al contado
    $query = "SELECT COUNT(*) AS compras_contado
              FROM Venta v
              JOIN Cliente c ON v.id_cliente = c.id_cliente
              WHERE c.ci_nit = '$ci_cliente' AND v.id_tipo_venta = 1";
    $resultado = mysqli_query($conn, $query);
    $fila = mysqli_fetch_assoc($resultado);

    if ($fila['compras_contado'] == 0) {
        $_SESSION['mensaje'] = "El cliente debe haber comprado al contado antes de comprar a crédito.";
        header('Location: ../generar_plan_pagos.php');
        exit();
    }

    // 2. Obtener ID del cliente
    $queryCliente = "SELECT id_cliente FROM Cliente WHERE ci_nit = '$ci_cliente'";
    $resultadoCliente = mysqli_query($conn, $queryCliente);
    $cliente = mysqli_fetch_assoc($resultadoCliente);

    if (!$cliente) {
        $_SESSION['mensaje'] = "Cliente no encontrado.";
        header('Location: ../generar_plan_pagos.php');
        exit();
    }

    $id_cliente = $cliente['id_cliente'];

    // 3. Ejecutar procedimiento almacenado
    $sql = "CALL generar_plan_pagos_credito($id_cliente, $id_producto, $num_meses, '$fecha_inicio')";
    if (!mysqli_query($conn, $sql)) {
        $_SESSION['mensaje'] = "Error al generar el plan de pagos.";
        header('Location: ../generar_plan_pagos.php');
        exit();
    }

    // 4. Obtener el último ID del plan
    $consultaID = "SELECT MAX(id_plan) AS id_plan FROM PlanPago";
    $resID = mysqli_query($conn, $consultaID);
    $plan = mysqli_fetch_assoc($resID);
    $id_plan = $plan['id_plan'];

    if (!$id_plan) {
        $_SESSION['mensaje'] = "No se pudo obtener el ID del plan generado.";
        header('Location: ../generar_plan_pagos.php');
        exit();
    }

    // 5. Datos del producto y cliente
    $producto = mysqli_fetch_assoc(mysqli_query($conn, "SELECT nombre, precio_unitario FROM Producto WHERE id_producto = $id_producto"));
    $nombre_producto = $producto['nombre'];
    $precio_unitario = $producto['precio_unitario'];
    $precio_total = $precio_unitario + ($precio_unitario * $interes / 100);

    // 6. Obtener cuotas del plan
    $cuotas_result = mysqli_query($conn, "SELECT numero_cuota, monto, fecha_vencimiento, pagada FROM Cuota WHERE id_plan = $id_plan ORDER BY numero_cuota ASC");

    // 7. Crear PDF con FPDF
    $pdf = new FPDF();
    $pdf->AddPage();
    $pdf->SetFont('Arial','B',14);
    $pdf->Cell(0,10,'RECIBO DE PLAN DE PAGOS',0,1,'C');

    $pdf->SetFont('Arial','',11);
    $pdf->Cell(50,8,'Producto:',0);
    $pdf->Cell(0,8,$nombre_producto,0,1);
    $pdf->Cell(50,8,'Precio Unitario:',0);
    $pdf->Cell(0,8,"$" . number_format($precio_unitario, 2),0,1);
    $pdf->Cell(50,8,'Interes aplicado:',0);
    $pdf->Cell(0,8,"$interes%",0,1);
    $pdf->Cell(50,8,'Total Financiar:',0);
    $pdf->Cell(0,8,"$" . number_format($precio_total, 2),0,1);
    $pdf->Ln(10);

    // Tabla de cuotas
    $pdf->SetFont('Arial','B',12);
    $pdf->Cell(40,10,'# Cuota',1);
    $pdf->Cell(60,10,'Fecha Vencimiento',1);
    $pdf->Cell(40,10,'Monto',1);
    $pdf->Cell(40,10,'Estado',1);
    $pdf->Ln();

    $pdf->SetFont('Arial','',11);
    while ($cuota = mysqli_fetch_assoc($cuotas_result)) {
        $pdf->Cell(40,10,$cuota['numero_cuota'],1);
        $pdf->Cell(60,10,$cuota['fecha_vencimiento'],1);
        $pdf->Cell(40,10,"$" . number_format($cuota['monto'], 2),1);
        $estado = $cuota['pagada'] ? 'Pagada' : 'Pendiente';
        $pdf->Cell(40,10,$estado,1);
        $pdf->Ln();
    }

    // 8. Mostrar o descargar el PDF
    $pdf->Output("I", "recibo_plan_pagos.pdf"); // I: inline, D: download
    exit();
}
?>
