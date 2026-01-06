<?php
// Configuración de conexión
$servername = "localhost";
$username   = "root";
$password   = "";
$database   = "creditos_la_fuente"; // Asegúrate que esta base esté creada
$port       = 3306;

// Crear conexión
$conn = new mysqli($servername, $username, $password, $database, $port);

// Verificar conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Opcional: Establecer codificación UTF-8
$conn->set_charset("utf8");
?>