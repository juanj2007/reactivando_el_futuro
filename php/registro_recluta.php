<?php
require "../php/conexion.php";

$nombre    = $_POST['nombre_completo'];
$correo    = $_POST['correo'];
$contacto  = $_POST['contacto'];
$nivel     = $_POST['nivel_estudio'];
$edad      = $_POST['edad'];
$esp       = $_POST['especialidad'];
$dir       = $_POST['direccion'];
$pass      = $_POST['contrasena'];

/* Subida PDF */
$archivo = $_FILES['hoja_de_vida'];

if ($archivo['type'] !== 'application/pdf') {
    die("Error: Solo se permiten archivos PDF.");
}

$destino = "../uploads/" . basename($archivo['name']);
move_uploaded_file($archivo['tmp_name'], $destino);

$sql = "INSERT INTO reclutas (nombre_completo, correo, contacto, nivel_estudio, edad, especialidad, direccion, hoja_de_vida, contrasena)
        VALUES ('$nombre', '$correo', '$contacto', '$nivel', '$edad', '$esp', '$dir', '$destino', '$pass')";

if ($conexion->query($sql)) {
    header("Location: login_recluta.php");
    exit;
} else {
    echo "Error al registrar: " . $conexion->error;
}
?>
