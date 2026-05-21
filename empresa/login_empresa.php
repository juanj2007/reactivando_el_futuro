<?php session_start(); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login Empresa</title>
    <link rel="stylesheet" href="../css/login.css">
</head>
<body>

<div class="login-container">
    <h2>Ingreso Empresas</h2>

    <!-- RUTA CORRECTA -->
    <form action="verificar_login_empresa.php" method="POST">

        <label>Correo corporativo:</label>
        <input type="email" name="correo_corporativo" required>

        <label>Contraseña:</label>
        <input type="password" name="clave" required>

        <button type="submit">Ingresar</button>
    </form>

    <a href="registro_empresa.php" class="crear-cuenta">Crear Cuenta</a>
</div>

</body>
</html>

