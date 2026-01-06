<?php
// Conexión a la base de datos
$conn = new mysqli('localhost', 'root', '', 'creditos_la_fuente');

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}
include('includes/navbar.php');

// Verificar si el formulario fue enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST["nombre"];
    $apellido = $_POST["apellido"];
    $ci_nit = $_POST["ci_nit"];
    $telefono = $_POST["telefono"];
    $direccion = $_POST["direccion"];
    $funcionario = isset($_POST["funcionario"]) ? 1 : 0;

    // Verificar si ya existe el CI/NIT en la base de datos
    $check = $conn->prepare("SELECT id_cliente FROM Cliente WHERE ci_nit = ?");
    $check->bind_param("s", $ci_nit);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        echo "<p>❌ Ya existe un cliente con ese CI/NIT.</p>";
    } else {
        // Llamar al procedimiento almacenado para insertar el cliente
        $stmt = $conn->prepare("CALL RegistrarCliente(?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssi", $nombre, $apellido, $ci_nit, $telefono, $direccion, $funcionario);

        if ($stmt->execute()) {
            echo "<p>✅ Cliente registrado exitosamente.</p>";
        } else {
            echo "<p>❌ Error al registrar cliente: " . $stmt->error . "</p>";
        }
        $stmt->close();
    }

    $check->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar Cliente</title>
    <link rel="stylesheet" href="css/cliente.css"> 
    <style>
        .error {
            color: red;
            font-size: 12px;
        }
    </style>
    <script>
        function validarFormulario() {
            let isValid = true;
            
            // Limpiar mensajes de error previos
            document.getElementById('nombreError').textContent = '';
            document.getElementById('apellidoError').textContent = '';
            document.getElementById('ci_nitError').textContent = '';
            document.getElementById('telefonoError').textContent = '';
            document.getElementById('direccionError').textContent = '';

            // Validación Nombre (solo letras, la primera mayúscula)
            const nombre = document.getElementById("nombre").value;
            const apellido = document.getElementById("apellido").value;
            if (!/^[A-Z][a-z]+$/.test(nombre)) {
                document.getElementById("nombreError").textContent = 'El nombre debe comenzar con mayúscula y contener solo letras.';
                isValid = false;
            }
            if (!/^[A-Z][a-z]+$/.test(apellido)) {
                document.getElementById("apellidoError").textContent = 'El apellido debe comenzar con mayúscula y contener solo letras.';
                isValid = false;
            }

            // Validación CI/NIT (debe tener exactamente 8 dígitos)
            const ci_nit = document.getElementById("ci_nit").value;
            if (ci_nit.length !== 8 || isNaN(ci_nit)) {
                document.getElementById("ci_nitError").textContent = 'El CI/NIT debe tener exactamente 8 dígitos.';
                isValid = false;
            }

            // Validación Teléfono (debe tener exactamente 8 dígitos numéricos)
            const telefono = document.getElementById("telefono").value;
            if (telefono.length !== 8 || isNaN(telefono)) {
                document.getElementById("telefonoError").textContent = 'El teléfono debe tener exactamente 8 dígitos numéricos.';
                isValid = false;
            }

            // Validación Dirección (no debe estar vacía)
            const direccion = document.getElementById("direccion").value;
            if (direccion === "") {
                document.getElementById("direccionError").textContent = 'La dirección no puede estar vacía.';
                isValid = false;
            }

            return isValid;
        }
    </script>
</head>
<body>
    <h2>Registrar Nuevo Cliente</h2>
    <form method="POST" action="registrar_cliente.php" onsubmit="return validarFormulario()">
        <label for="nombre">Nombre:</label><br>
        <input type="text" id="nombre" name="nombre" required><br>
        <span id="nombreError" class="error"></span><br><br>

        <label for="apellido">Apellido:</label><br>
        <input type="text" id="apellido" name="apellido" required><br>
        <span id="apellidoError" class="error"></span><br><br>

        <label for="ci_nit">CI/NIT:</label><br>
        <input type="text" id="ci_nit" name="ci_nit" required><br>
        <span id="ci_nitError" class="error"></span><br><br>

        <label for="telefono">Teléfono:</label><br>
        <input type="text" id="telefono" name="telefono" required><br>
        <span id="telefonoError" class="error"></span><br><br>

        <label for="direccion">Dirección:</label><br>
        <input type="text" id="direccion" name="direccion" required><br>
        <span id="direccionError" class="error"></span><br><br>

        <label for="funcionario">¿Funcionario?:</label>
        <input type="checkbox" id="funcionario" name="funcionario"><br><br>

        <input type="submit" value="Registrar Cliente">
    </form>
    <footer>
        <p>&copy; 2025 Créditos La Fuente - Todos los derechos reservados</p>
    </footer>
</body>
</html>