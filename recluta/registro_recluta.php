<?php
// Este archivo solo muestra el formulario
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Reclutas</title>
    <link rel="stylesheet" href="../css/registro_recluta.css"> 
</head>

<body>

    <div class="container">

        <h2>Registro de Recluta</h2>

        <form action="insertar_recluta.php" method="POST" enctype="multipart/form-data">

            <label>Nombre completo</label>
            <input type="text" name="nombre_completo" required>

            <label>Correo electrónico</label>
            <input type="email" name="correo" required>

            <label>Número de contacto</label>
            <input type="number" name="contacto" required>

            <label>Contraseña</label>
            <input type="password" name="clave" required>

            <label>Nivel de estudio</label>
            <input type="text" name="nivel_estudio" required>

            <label>Edad</label>
            <input type="number" name="edad" required>

            <label>Ocupación</label>
            <input type="text" name="ocupacion" required>

            <label>Dirección</label>
            <input type="text" name="direccion" required>

            <label>Hoja de vida (PDF)</label>
            <input type="file" name="hoja_de_vida" accept="application/pdf" required>

            <button type="submit">Registrar Recluta</button>

        </form>

        <a href="../opcion.html" class="volver">← Volver</a>

    </div>

</body>
</html>
