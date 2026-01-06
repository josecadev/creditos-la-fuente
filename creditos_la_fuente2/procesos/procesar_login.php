<?php
// procesos/procesar_login.php

session_start(); 
require_once '../includes/db.php'; // Conexión a la base de datos

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $correo = trim($_POST['correo']);
    $contraseña = trim($_POST['contraseña']);

    if (!empty($correo) && !empty($contraseña)) {
        $stmt = $conn->prepare("SELECT id_usuario, contraseña, rol_usuario FROM Usuario WHERE correo = ?");
        $stmt->bind_param("s", $correo);
        $stmt->execute();
        $resultado = $stmt->get_result();

        if ($resultado->num_rows === 1) {
            $usuario = $resultado->fetch_assoc();

            // Comparar la contraseña directamente sin usar hash
            if ($contraseña === $usuario['contraseña']) {
                $_SESSION['usuario_id'] = $usuario['id_usuario'];
                $_SESSION['usuario_rol'] = $usuario['rol_usuario'];

                header('Location: ../ventas.php');
                exit();
            } else {
                $_SESSION['error_login'] = "Contraseña incorrecta.";
            }
        } else {
            $_SESSION['error_login'] = "Correo no encontrado.";
        }
    } else {
        $_SESSION['error_login'] = "Todos los campos son obligatorios.";
    }

    header('Location: ../login.php');
    exit();
} else {
    header('Location: ../login.php');
    exit();
}
?>