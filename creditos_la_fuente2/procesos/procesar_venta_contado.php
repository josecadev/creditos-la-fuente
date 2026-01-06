<?php
session_start();
include('../includes/db.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (!isset($_SESSION['usuario_id'])) {
        die("Error: No estás autenticado.");
    }

    $id_vendedor = $_SESSION['usuario_id'];
    $ci_nit = $_POST['ci_nit'];
    $productos = $_POST['productos'];

    if (empty($productos)) {
        die("Error: No se han seleccionado productos.");
    }

    $descuento = 0;
    $id_descuento_aplicado = null;

    $cliente_query = "SELECT id_cliente, funcionario, fecha_registro FROM Cliente WHERE ci_nit = '$ci_nit'";
    $cliente_result = mysqli_query($conn, $cliente_query);

    if (!$cliente_result || mysqli_num_rows($cliente_result) == 0) {
        die("Error: Cliente no encontrado.");
    }

    $cliente_data = mysqli_fetch_assoc($cliente_result);
    $id_cliente = $cliente_data['id_cliente'];

    if ($cliente_data['funcionario'] == 1 && $descuento < 10) {
        $descuento = 10;
        $id_descuento_aplicado = 1;
    }

    $fecha_registro = new DateTime($cliente_data['fecha_registro']);
    $fecha_actual = new DateTime();
    $antiguedad = $fecha_registro->diff($fecha_actual)->m + ($fecha_registro->diff($fecha_actual)->y * 12);

    if ($antiguedad >= 6 && $descuento < 8) {
        $descuento = 8;
        $id_descuento_aplicado = 3;
    }

    foreach ($productos as $producto) {
        if ($producto['cantidad'] >= 3 && $descuento < 5) {
            $descuento = 5;
            $id_descuento_aplicado = 2;
            break;
        }
    }

    if (is_null($id_descuento_aplicado)) {
        $id_descuento_aplicado = 4;
    }

    $fecha_venta = date('Y-m-d');
    $id_tipo_venta = 1;

    $query_insert_venta = "INSERT INTO Venta (fecha, total, id_cliente, id_tipo_venta, id_usuario, id_descuento) 
                       VALUES ('$fecha_venta', 0, $id_cliente, $id_tipo_venta, $id_vendedor, $id_descuento_aplicado)";

    if (mysqli_query($conn, $query_insert_venta)) {
        $venta_id = mysqli_insert_id($conn);
        $total_venta_bruto = 0;

        foreach ($productos as $producto) {
            $id_producto = $producto['id_producto'];
            $cantidad = $producto['cantidad'];

            $producto_query = "SELECT precio_unitario FROM Producto WHERE id_producto = $id_producto";
            $producto_result = mysqli_query($conn, $producto_query);

            if (!$producto_result || mysqli_num_rows($producto_result) == 0) {
                die("Error: Producto no encontrado.");
            }

            $producto_data = mysqli_fetch_assoc($producto_result);
            $precio_unitario = $producto_data['precio_unitario'];
            $subtotal = $precio_unitario * $cantidad;
            $total_venta_bruto += $subtotal;

            $update_stock_query = "UPDATE Producto SET stock = stock - $cantidad WHERE id_producto = $id_producto";
            if (!mysqli_query($conn, $update_stock_query)) {
                die("Error: No se pudo actualizar el stock.");
            }

            $detalle_venta_query = "INSERT INTO DetalleVenta (cantidad, precio_unitario, subtotal, id_venta, id_producto) 
                                    VALUES ($cantidad, $precio_unitario, $subtotal, $venta_id, $id_producto)";
            if (!mysqli_query($conn, $detalle_venta_query)) {
                die("Error: No se pudo insertar el detalle de la venta.");
            }
        }

        $total_venta = $total_venta_bruto;
        if ($descuento > 0) {
            $total_venta -= $total_venta_bruto * ($descuento / 100);
        }

        $total_venta = number_format($total_venta, 2, '.', '');

        $update_venta_query = "UPDATE Venta SET total = $total_venta WHERE id_venta = $venta_id";
        if (mysqli_query($conn, $update_venta_query)) {

            require('../includes/fpdf/fpdf.php');

            class ReciboPDF extends FPDF {
                function Header() {
                    $this->SetFont('Arial','B',13);
                    $this->Cell(60);
                    $this->Cell(70,10,'RECIBO - COMPRA AL CONTADO',0,0,'C');
                    $this->Ln(20);

                    $this->Cell(60,10,'Producto',1,0,'C',0);
                    $this->Cell(30,10,'Precio',1,0,'C',0);
                    $this->Cell(30,10,'Cantidad',1,0,'C',0);
                    $this->Cell(40,10,'Subtotal',1,0,'C',0);
                    $this->Cell(30,10,'Total Final',1,1,'C',0);
                }

                function Footer() {
                    $this->SetY(-15);
                    $this->SetFont('Arial','I',8);
                    $this->Cell(0,10,'Página '.$this->PageNo().'/{nb}',0,0,'C');
                }
            }

            $query = "SELECT p.nombre AS producto, 
                            dv.precio_unitario, 
                            dv.cantidad, 
                            dv.subtotal, 
                            v.total, 
                            d.porcentaje AS descuento 
                    FROM DetalleVenta dv
                    JOIN Producto p ON dv.id_producto = p.id_producto
                    JOIN Venta v ON dv.id_venta = v.id_venta
                    LEFT JOIN Descuento d ON v.id_descuento = d.id_descuento
                    WHERE v.id_venta = $venta_id";

            $result = mysqli_query($conn, $query);

            $pdf = new ReciboPDF();
            $pdf->AliasNbPages();
            $pdf->AddPage();
            $pdf->SetFont('Arial','',10);

            while ($row = mysqli_fetch_assoc($result)) {
                $nombre = $row['producto'];
                $precio = number_format($row['precio_unitario'], 2);
                $cantidad = $row['cantidad'];
                $subtotal = number_format($row['subtotal'], 2);
                $descuento = $row['descuento'] ?? 0;
                $total_final = $row['subtotal'] - ($row['subtotal'] * ($descuento / 100));
                $total_final_format = number_format($total_final, 2);

                $pdf->Cell(60,10,$nombre,1,0,'C');
                $pdf->Cell(30,10,$precio,1,0,'C');
                $pdf->Cell(30,10,$cantidad,1,0,'C');
                $pdf->Cell(40,10,$subtotal,1,0,'C');
                $pdf->Cell(30,10,$total_final_format,1,1,'C');
            }

            $pdf->Cell(160,10,'TOTAL A PAGAR',1,0,'C');
            $pdf->Cell(30,10,number_format($total_venta, 2),1,1,'C');

            $pdf->Output();
            exit;

        } else {
            die("Error: No se pudo actualizar el total de la venta.");
        }
    } else {
        echo "❌ Error al registrar la venta.";
    }
}
?>




