<?php
session_start();
$conn = new mysqli('localhost', 'root', '', 'creditos_la_fuente');
if ($conn->connect_error) {
    die('Error de conexión: ' . $conn->connect_error);
}
include('includes/navbar.php');

// Aquí tomas el id del vendedor
$id_vendedor = $_SESSION['usuario_id'];

// Consultar productos con stock
$productos_query = "SELECT id_producto, nombre, precio_unitario, stock FROM Producto WHERE stock > 0";
$productos_result = mysqli_query($conn, $productos_query);

// Arreglo con productos
$productos = [];
while ($row = mysqli_fetch_assoc($productos_result)) {
    $productos[] = $row;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar Venta al Contado</title>
    <link rel="stylesheet" href="css/contado.css">
    <script src="js/scripts.js" defer></script> <!-- Cargar el archivo JS -->
</head>
<body>
    <h2>Registrar Venta al Contado</h2>

    <!-- Formulario de venta -->
    <form action="procesos/procesar_venta_contado.php" method="POST" id="form-venta">
        <label for="ci_nit">Carnet de Identidad (CI/NIT):</label>
        <input type="text" name="ci_nit" id="ci_nit" required placeholder="Ej: 12345678">

        <br><br>

        <label>Productos:</label>
        <div id="productos-container">
            <div class="producto-item">
                <select name="productos[0][id_producto]" required onchange="calcularTotal()">
                    <option value="">Seleccione un producto</option>
                    <?php foreach ($productos as $producto): ?>
                        <option value="<?php echo $producto['id_producto']; ?>" data-precio="<?php echo $producto['precio_unitario']; ?>">
                            <?php echo $producto['nombre']; ?> - Precio: <?php echo number_format($producto['precio_unitario'], 2); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <input type="number" name="productos[0][cantidad]" placeholder="Cantidad" required min="1" onchange="calcularTotal()">
            </div>
        </div>

        <button type="button" id="agregar-producto">Agregar otro producto</button>
        <br><br>

        <!-- Mostrar el total de la venta -->
        <h3 id="total-venta">Total: $0.00</h3>

        <button type="submit">Registrar Venta</button>
    </form>
    <footer>
        <p>&copy; 2025 Créditos La Fuente - Todos los derechos reservados</p>
    </footer>
</body>
</html>
