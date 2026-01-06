<?php
session_start();
$conn = new mysqli('localhost', 'root', '', 'creditos_la_fuente');
if ($conn->connect_error) {
    die('Error de conexión: ' . $conn->connect_error);
}
require('fpdf/fpdf.php');

class PDFC extends FPDF
{
    function Header()
    {
        $this->SetFont('Arial','B',13   );
        $this->Cell(60);
        $this->Cell(60,10,'RECIBO - COMPRA CREDITO',0,0,'C');
        $this->Ln(20);
        
        $this->Cell(40,10,'Producto',1,0,'C',0);
        $this->Cell(30,10,'Precio',1,0,'C',0);
        $this->Cell(30,10,'Plan Pagos',1,0,'C',0);
        $this->Cell(30,10,'Nro. Meses',1,0,'C',0);
        $this->Cell(30,10,'Interes %',1,0,'C',0);
        $this->Cell(30,10,'Precio Total',1,1,'C',0);
    }

    // Pie de página
    function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('Arial','I',8);
        $this->Cell(0,10,utf8_decode('Página') .$this->PageNo().'/{nb}',0,0,'C');
    }
}

$CpidVenta = $_GET['id'];

$ccconsulta = "SELECT 
    dc.id as idDetalleCredito,
    p.nombre as nombre_producto,
    FORMAT(p.precioUnitario, 2) as costo,
    pp.id as idPlanPagos,
    pp.meses as Meses,
    pp.porcenInteres as porcentajeInteres,
    FORMAT(dc.totalPagar, 2) as precioTotal
from DetalleCredito dc
join Producto p on dc.idProducto = p.id
join PlanPagos pp on dc.idPlanPagos = pp.id
join VentaPedido vp on dc.idVentaPedido = vp.id
where vp.id = $CpidVenta";

$rrresultado = mysqli_query($conexion, $ccconsulta);

$pdf = new PDFC();
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetFont('Arial','',10);

while ($row = $rrresultado->fetch_assoc()) {
    $pdf->Cell(40,10,$row['nombre_producto'],1,0,'C',0);
    $pdf->Cell(30,10,$row['costo'],1,0,'C',0);
    $pdf->Cell(30,10,$row['idPlanPagos'],1,0,'C',0);
    $pdf->Cell(30,10,$row['Meses'],1,0,'C',0);
    $pdf->Cell(30,10,$row['porcentajeInteres'],1,0,'C',0);
    $pdf->Cell(30,10,$row['precioTotal'],1,1,'C',0);

    // Guardar el idDetalleCredito para la siguiente consulta
    $idDetalleCredito = $row['idDetalleCredito'];
}

$cuotaConsulta = "
    SELECT @rownum := @rownum + 1 AS iD, c.fechaVencimiento AS fecha, 
    c.estado AS estado FROM Cuota c, (SELECT @rownum := 0) r
    WHERE c.idDetalleCredito = $idDetalleCredito";

$cuotaResultado = mysqli_query($conexion, $cuotaConsulta);

// Añadir una sección para las cuotas
$pdf->Ln(10);
$pdf->SetFont('Arial','B',12);
$pdf->Cell(180,10,'CUOTAS A PAGAR',0,1,'C');
$pdf->SetFont('Arial','',10);
$pdf->Cell(50,10,'ID Cuota',1,0,'C',0);
$pdf->Cell(80,10,'Fecha Vencimiento',1,0,'C',0);
$pdf->Cell(60,10,'Estado',1,1,'C',0);

while ($cuota = $cuotaResultado->fetch_assoc()) {
    $pdf->Cell(50,10,$cuota['iD'],1,0,'C',0);
    $pdf->Cell(80,10,$cuota['fecha'],1,0,'C',0);
    $pdf->Cell(60,10,$cuota['estado'],1,1,'C',0);
}

$pdf->Output();
?>