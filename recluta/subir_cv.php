<?php
session_start();

if (!isset($_SESSION['idreclutas'])) {
    header("Location: login_recluta.php");
    exit;
}

require_once "../php/conexion.php";

$id = $_SESSION['idreclutas'];

$sql = "SELECT hoja_de_vida FROM reclutas WHERE idreclutas = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$resultado = $stmt->get_result();
$datos = $resultado->fetch_assoc();
$tiene_cv = !empty($datos['hoja_de_vida']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Subir Hoja de Vida</title>
    <link rel="stylesheet" href="../css/subir_cv.css">
</head>
<body>

    <div class="contenedor">

        <h2>Subir Hoja de Vida</h2>

        <?php if ($tiene_cv): ?>
            <p class="estado">✔ Ya tienes una hoja de vida cargada.</p>
        <?php else: ?>
            <p class="estado">❌ No has subido una hoja de vida aún.</p>
        <?php endif; ?>

        <form action="procesar_cv.php" method="POST" enctype="multipart/form-data">

            <label>Selecciona tu PDF:</label>
            <input type="file" name="hoja_de_vida" accept="application/pdf" required>

            <button type="submit">Subir Hoja de Vida</button>

        </form>

        <a href="index.php" class="volver">← Volver al Panel</a>

    </div>

</body>
</html>
