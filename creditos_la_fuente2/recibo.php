<?php
// Conexión a la base de datos
$servername = "localhost";
$username = "tu_usuario"; // Cambia esto
$password = "tu_contraseña"; // Cambia esto
$dbname = "creditos_la_fuente";

$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Obtener productos de la base de datos
$sql = "SELECT nombre, precio, cantidad FROM ventas WHERE id_venta = ?"; // Ajusta la consulta según tu estructura
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_venta); // Asegúrate de definir $id_venta
$stmt->execute();
$result = $stmt->get_result();

$total_pagar = 0;
$descuentos = 0;

echo "<h1>RECIBO - COMPRA AL CONTADO</h1>";
echo "<table border='1' cellpadding='5' cellspacing='0'>";
echo "<tr><th>Producto</th><th>Precio</th><th>Cantidad</th><th>Costo Total</th><th>Descuento</th><th>Total Pagar</th></tr>";

while ($producto = $result->fetch_assoc()) {
    $costo_total = $producto["precio"] * $producto["cantidad"];
    $descuento = ($costo_total * 0.1); // Supongamos un descuento del 10%
    $total = $costo_total - $descuento;

    echo "<tr>
            <td>{$producto['nombre']}</td>
            <td>{$producto['precio']}</td>
            <td>{$producto['cantidad']}</td>
            <td>{$costo_total}</td>
            <td>{$descuento}</td>
            <td>{$total}</td>
          </tr>";

    $total_pagar += $total;
    $descuentos += $descuento;
}

echo "<tr><td colspan='5'><strong>Total Cancelar</strong></td><td><strong>{$total_pagar}</strong></td></tr>";
echo "</table>";
$stmt->close();
$conn->close();
?>