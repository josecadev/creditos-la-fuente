<?php
session_start();

// Verifica si el usuario ha iniciado sesión
if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit();
}

// Incluir el navbar desde la carpeta correcta
include('includes/navbar.php');

// Obtener el rol (por si se usa más adelante)
$rol_usuario = $_SESSION['usuario_rol'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Créditos La Fuente - Panel de Administración</title>
    <link rel="stylesheet" href="css/administracion.css">
</head>
<body>

    <div class="container">
        <section class="empresa-info">
            <h2>Bienvenido al Panel de Administración</h2>
            <p>Créditos La Fuente es una tienda especializada en la venta de electrodomésticos, tanto al contado como a crédito. Esta página es el punto de acceso principal para la gestión interna del sistema.</p>
            <p>Aquí podrás acceder a las opciones de gestión de ventas, usuarios, reportes y más, según tu rol.</p>
        </section>

        <section class="empresa-info">
            <h2>Información de la Empresa</h2>
            <p>Créditos La Fuente tiene como misión proporcionar productos de calidad a precios accesibles, con opciones de financiamiento que faciliten la compra de electrodomésticos.</p>
        </section>

        <section class="empresa-imagen">
            <h2>Conoce más sobre nuestra tienda</h2>
            <img src="https://static.grupojoly.com/clip/6834ed40-f9bb-49b9-81f3-527d9efc8be9_source-aspect-ratio_1600w_0.jpg" alt="Imagen de la tienda Créditos La Fuente" class="img-fluid">
            <p>La imagen muestra nuestro local y parte de los productos que ofrecemos a nuestros clientes. Nuestro objetivo es brindarte un servicio de calidad.</p>
        </section>
    </div>

    <footer>
        <p>&copy; 2025 Créditos La Fuente - Todos los derechos reservados</p>
    </footer>

    <script src="js/scripts.js"></script>
</body>
</html>