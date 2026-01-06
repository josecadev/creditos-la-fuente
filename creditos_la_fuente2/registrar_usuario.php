<?php
session_start();  // Inicia la sesión

$conn = new mysqli('localhost', 'root', '', 'creditos_la_fuente');

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

include('includes/navbar.php');

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST["nombre"];
    $apellido = $_POST["apellido"];
    $correo = $_POST["correo"];
    $contraseña = $_POST["contraseña"];
    $rol_usuario = $_POST["rol_usuario"];

    // Validaciones
    if (!preg_match("/^[A-ZÁÉÍÓÚÑ][a-záéíóúñ]+(?: [A-ZÁÉÍÓÚÑ][a-záéíóúñ]+)*$/", $nombre)) {
        $mensaje .= "<p class='error'>❌ El nombre debe comenzar con mayúscula y contener solo letras.</p>";
    }

    if (!preg_match("/^[A-ZÁÉÍÓÚÑ][a-záéíóúñ]+(?: [A-ZÁÉÍÓÚÑ][a-záéíóúñ]+)*$/", $apellido)) {
        $mensaje .= "<p class='error'>❌ El apellido debe comenzar con mayúscula y contener solo letras.</p>";
    }

    if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $mensaje .= "<p class='error'>❌ El correo electrónico no es válido.</p>";
    }

    if (!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z\d]).{7,}$/", $contraseña)) {
        $mensaje .= "<p class='error'>❌ La contraseña debe tener al menos 7 caracteres, incluyendo una mayúscula, una minúscula, un número y un carácter especial.</p>";
    }

    // Si no hay errores, insertar en la base de datos
    if (empty($mensaje)) {
        // Verificar que el correo no esté registrado
        $check = $conn->prepare("SELECT id_usuario FROM Usuario WHERE correo = ?");
        $check->bind_param("s", $correo);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $mensaje .= "<p class='error'>❌ El correo ya está registrado.</p>";
        } else {
            $stmt = $conn->prepare("INSERT INTO Usuario (nombre, apellido, correo, contraseña, rol_usuario) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssss", $nombre, $apellido, $correo, $contraseña, $rol_usuario);

            if ($stmt->execute()) {
                $mensaje .= "<p class='exito'>✅ Usuario registrado exitosamente.</p>";
            } else {
                $mensaje .= "<p class='error'>❌ Error al registrar usuario: " . $stmt->error . "</p>";
            }

            $stmt->close();
        }

        $check->close();
    }

    // Guardar el mensaje en la sesión
    $_SESSION['mensaje'] = $mensaje;

    // Redirigir para evitar que los mensajes se queden en la misma página
    header("Location: registrar_usuario.php");
    exit();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar Usuario</title>
    <link rel="stylesheet" href="css/usuario.css">
</head>
<body>
    <h2>Registrar Nuevo Usuario</h2>

    <!-- Mostrar mensaje de la sesión (si existe) -->
    <?php
    if (isset($_SESSION['mensaje'])) {
        echo "<div class='mensajes'>" . $_SESSION['mensaje'] . "</div>";
        unset($_SESSION['mensaje']);  // Limpiar el mensaje después de mostrarlo
    }
    ?>

    <form method="POST" action="registrar_usuario.php">
        <label for="nombre">Nombre:</label><br>
        <input type="text" id="nombre" name="nombre" required><br><br>

        <label for="apellido">Apellido:</label><br>
        <input type="text" id="apellido" name="apellido" required><br><br>

        <label for="correo">Correo:</label><br>
        <input type="email" id="correo" name="correo" required><br><br>

        <label for="contraseña">Contraseña:</label><br>
        <input type="password" id="contraseña" name="contraseña" required
        pattern="^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z\d]).{7,}$"
        title="Debe tener mayúscula, minúscula, número y carácter especial."><br><br>

        <label for="rol_usuario">Rol de Usuario:</label><br>
        <select id="rol_usuario" name="rol_usuario" required>
            <option value="">Seleccionar...</option>
            <option value="Vendedor">Vendedor</option>
            <option value="Administrador">Administrador</option>
            <option value="Gerente">Gerente</option>
        </select><br><br>

        <input type="submit" value="Registrar Usuario">
    </form>

    <footer>
        <p>&copy; 2025 Créditos La Fuente - Todos los derechos reservados</p>
    </footer>
</body>
</html>
