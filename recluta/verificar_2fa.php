<?php
session_start();

if (!isset($_SESSION["temp_idreclutas"])) {

    header("Location: login_recluta.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>

    <meta charset="UTF-8">

    <title>Verificación 2FA</title>

    <link rel="stylesheet" href="../css/verificar_2fa.css">

</head>

<body>

<div class="container">

    <h2>Verificación en dos pasos</h2>

    <p class="texto">
        Ingresa el código enviado
    </p>

    <form action="validar_2fa.php" method="POST">

        <input
        type="text"
        name="codigo"
        placeholder="Ingrese el código"
        required>

        <button type="submit">
            Verificar
        </button>

    </form>

</div>

</body>
</html>