<?php
// login.php

session_start();
?> 

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar Sesión - Créditos La Fuente</title>
    <link rel="stylesheet" href="css/login.css"> <!-- Link al CSS -->
</head>
<body>
  <div class="container">
    <div class="left-side">
      <div class="image-placeholder">
      
        <!-- Imagen o logo aquí -->
      </div>
    </div>

    <div class="right-side">
      <form class="formulario" action="procesos/procesar_login.php" method="POST">
        <h2>BIENVENIDO!</h2>
        <p>Ingrese a su cuenta.</p>

        <?php
        // Mostrar mensajes de error si existen
        if (isset($_SESSION['error_login'])) {
            echo '<p class="error-message">' . $_SESSION['error_login'] . '</p>';
            unset($_SESSION['error_login']);
        }
        ?>

        <label for="correo">Email</label>
        <input type="email" id="correo" name="correo" placeholder="johndoe@example.com" required>

        <label for="contraseña">Contraseña</label>
        <div class="password-container">
          <input type="password" id="contraseña" name="contraseña" placeholder="contraseña" required>
          
        </div>

        <div class="options">
          <label class="remember">
            <input type="checkbox"> Recuérdame
          </label>
          <a href="#" class="forgot-password">¿Has olvidado tu contraseña?</a>
        </div>

        <button type="submit" class="btn-primary">Iniciar sesión</button>

        <p class="register-link">¿No tienes una cuenta? <a href="#">Regístrate ahora</a></p>
      </form>
    </div>
  </div>

  <script>
    function togglePassword() {
      const input = document.getElementById('contraseña');
      input.type = input.type === "password" ? "text" : "password";
    }
  </script>
</body>
</html>