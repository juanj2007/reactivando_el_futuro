<?php
session_start();

require_once __DIR__ . '/../php/conexion.php';

if (!isset($_SESSION["temp_idreclutas"])) {

    header("Location: login_recluta.php");
    exit;
    
}
date_default_timezone_set('America/Bogota');

$id = $_SESSION["temp_idreclutas"];

$codigoIngresado = (string) trim($_POST["codigo"]);

$sql = "SELECT codigo_2fa, expiracion_codigo
        FROM reclutas
        WHERE idreclutas=?";

$stmt = $conn->prepare($sql);

if (!$stmt) {

    die("Error SQL: " . $conn->error);
}

$stmt->bind_param("i", $id);

$stmt->execute();

$resultado = $stmt->get_result();

if ($resultado->num_rows === 1) {

    $datos = $resultado->fetch_assoc();

    $codigoBD = (string) trim($datos["codigo_2fa"]);

    $expiracion = strtotime($datos["expiracion_codigo"]);

    // VALIDAR CÓDIGO
    if (
        $codigoIngresado === $codigoBD &&
        time() <= $expiracion
    ) {

        $_SESSION["idreclutas"] = $_SESSION["temp_idreclutas"];

        $_SESSION["nombre"] = $_SESSION["temp_nombre"];

        unset($_SESSION["temp_idreclutas"]);
        unset($_SESSION["temp_nombre"]);

        echo "<script>

        alert('Código correcto. Bienvenido');

        window.location='index.php';

        </script>";

    } else {

        echo "<script>

        alert('Código incorrecto o expirado');

        window.location='verificar_2fa.php';

        </script>";
    }

} else {

    echo "<script>

    alert('Error de verificación');

    window.location='login_recluta.php';

    </script>";
}