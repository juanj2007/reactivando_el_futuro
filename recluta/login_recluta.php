<?php
session_start();

$mostrarCaptcha = false;
$num1 = 0;
$num2 = 0;

if (isset($_SESSION['mostrar_captcha']) && $_SESSION['mostrar_captcha'] == true) {

    $mostrarCaptcha = true;


    $num1 = rand(1, 9);
    $num2 = rand(1, 9);

    $_SESSION['resultado_captcha'] = $num1 + $num2;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login Reclutas</title>
    <link rel="stylesheet" href="../css/login.css">
</head>
<body>

<div class="login-container">

    <h2>Ingreso de Reclutas</h2>

    <form action="verificar_login.php" method="POST">

        <label>Correo electrónico:</label>
        <input type="email" name="correo" required>

        <label>Contraseña:</label>
        <input type="password" name="clave" required>

        <?php if($mostrarCaptcha): ?>

            <label>
                Captcha:
                ¿Cuánto es <?php echo $num1; ?> + <?php echo $num2; ?>?
            </label>

            <input type="text" name="captcha" required>

        <?php endif; ?>

        <button type="submit">Ingresar</button>

        <a href="recuperar_password.php" class="recuperar">
            ¿Olvidaste tu contraseña?
        </a>

    </form>

    <a href="registro_recluta.php" class="crear-cuenta">
        Crear Cuenta
    </a>

    <a href="../opcion.html" class="volver">
        ← Volver
    </a>

</div>

</body>
</html>