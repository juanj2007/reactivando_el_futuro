<?php

$conn = new mysqli("localhost","root","","reactivando");

$correo = $_POST['correo'];
$clave = $_POST['clave'];

$sql = "UPDATE reclutas SET clave='$clave' WHERE correo='$correo'";

if($conn->query($sql)){
    echo "Contraseña actualizada correctamente.";
}else{
    echo "Error al actualizar.";
}
?>