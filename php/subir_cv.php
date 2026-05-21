<?php
session_start();
include("conexion.php");

// ID del recluta en sesión
$id = $_SESSION['idreclutas'];

// Verificar archivo
if (isset($_FILES['archivo'])) {

    $nombreArchivo = $_FILES['archivo']['name'];
    $tmp = $_FILES['archivo']['tmp_name'];

    $extension = strtolower(pathinfo($nombreArchivo, PATHINFO_EXTENSION));

    // Solo permitir PDF
    if ($extension !== "pdf") {
        die("❌ Solo se permiten archivos PDF.");
    }

    // Ruta donde se guardará el archivo
    $nuevoNombre = "cv_" . $id . "_" . time() . ".pdf";
    $destino = "../uploads/cv/" . $nuevoNombre;

    // Mover archivo
    if (move_uploaded_file($tmp, $destino)) {

        // Guardarlo en la base de datos
        $sql = "UPDATE reclutas SET hoja_de_vida = ? WHERE idreclutas = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("si", $nuevoNombre, $id);
        $stmt->execute();

        echo "<h2>✔ Hoja de vida subida correctamente.</h2>";
        echo "<a href='../recluta/index.php'>Volver al inicio</a>";

    } else {
        echo "❌ Error al mover el archivo.";
    }

} else {
    echo "❌ No se recibió ningún archivo.";
}
?>
