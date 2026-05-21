<?php
require_once __DIR__ . '/../php/conexion.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $correo = $_POST["correo"];
    $clave = $_POST["clave"];

    $sql = "SELECT idreclutas, nombre_completo, clave 
            FROM reclutas 
            WHERE correo = ?";

    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die("Error en prepare(): " . $conn->error);
    }

    $stmt->bind_param("s", $correo);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows === 1) {

        $usuario = $resultado->fetch_assoc();

        if ($usuario["clave"] === $clave) {

            session_start();
            $_SESSION["idreclutas"] = $usuario["idreclutas"];
            $_SESSION["nombre"] = $usuario["nombre_completo"];

            header("Location: index.php");
            exit;
        } 
        else {
            echo "<script>alert('Contraseña incorrecta'); window.location='login_recluta.php';</script>";
        }

    } else {
        echo "<script>alert('Correo no registrado'); window.location='login_recluta.php';</script>";
    }
}
?>
