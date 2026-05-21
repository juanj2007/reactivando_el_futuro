<?php
session_start();
require_once "../php/conexion.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Acceso no permitido.");
}

$correo = $_POST["correo_corporativo"] ?? "";
$clave  = $_POST["clave"] ?? "";

// DEBUG: mostrar datos si están vacíos
if (empty($correo) || empty($clave)) {
    die("Faltan campos: correo o clave vacíos.");
}

$sql = "SELECT idempresas, nombre_empresa, clave 
        FROM empresas 
        WHERE correo_corporativo = ?";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Error en prepare(): " . $conn->error);
}

$stmt->bind_param("s", $correo);
$stmt->execute();
$resultado = $stmt->get_result();

// DEBUG: mostrar si encontró fila
if ($resultado->num_rows === 0) {
    die("El correo no existe en la base de datos.");
}

$empresa = $resultado->fetch_assoc();

// DEBUG: mostrar claves para verificar
if ($empresa["clave"] !== $clave) {
    die("Clave incorrecta. BD: " . $empresa["clave"] . " — Ingresada: " . $clave);
}

// SI TODO ESTÁ CORRECTO:
$_SESSION["idempresas"] = $empresa["idempresas"];
$_SESSION["nombre_empresa"] = $empresa["nombre_empresa"];

header("Location: index.php");
exit;
?>
