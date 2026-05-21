<?php
session_start();

if (!isset($_SESSION['idreclutas'])) {
    header("Location: login_recluta.php");
    exit;
}

require_once "../php/conexion.php";

$id = $_SESSION['idreclutas'];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (!isset($_FILES["hoja_de_vida"])) {
        die("Error: archivo no recibido.");
    }

    if ($_FILES["hoja_de_vida"]["type"] !== "application/pdf") {
        die("<script>alert('Solo se permiten archivos PDF'); window.location='subir_cv.php';</script>");
    }

    $pdf = file_get_contents($_FILES["hoja_de_vida"]["tmp_name"]);

    $sql = "UPDATE reclutas SET hoja_de_vida=? WHERE idreclutas=?";
    $stmt = $conn->prepare($sql);

    $null = NULL;
    $stmt->bind_param("bi", $null, $id);
    $stmt->send_long_data(0, $pdf);

    if ($stmt->execute()) {
        echo "<script>alert('Hoja de vida cargada correctamente'); window.location='subir_cv.php';</script>";
    } else {
        die("Error al guardar CV: " . $stmt->error);
    }
}
?>
    