<?php
session_start();

if (!isset($_SESSION["idreclutas"])) {
    header("Location: login_recluta.php");
    exit;
}

require_once __DIR__ . '/../php/conexion.php';

$id = $_SESSION["idreclutas"];

$sql = "SELECT 
            nombre_completo,
            correo,
            contacto,
            nivel_estudio,
            edad,
            ocupacion,
            direccion,
            autenticacion_2fa,
            foto_perfil
        FROM reclutas
        WHERE idreclutas = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();

$datos = $stmt->get_result()->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mi Perfil</title>
    <link rel="stylesheet" href="../css/perfil.css">
</head>
<body>

<div class="contenedor">

    <h2>Mi Perfil</h2>

    <!-- FOTO PERFIL -->
    <div style="text-align:center; margin-bottom:20px;">

        <?php if(!empty($datos['foto_perfil'])): ?>

            <img 
            src="data:image/jpeg;base64,<?php echo base64_encode($datos['foto_perfil']); ?>"
            width="150"
            height="150"
            style="border-radius:50%; object-fit:cover;">

        <?php else: ?>

            <img 
            src="../images/default-user.png"
            width="150"
            height="150"
            style="border-radius:50%; object-fit:cover;">

        <?php endif; ?>

    </div>

    <form action="perfil_update.php" method="POST" enctype="multipart/form-data">

        <label>Actualizar foto de perfil</label>
        <input type="file" name="foto_perfil" accept="image/*">

        <label>Nombre completo</label>
        <input type="text"
        value="<?php echo $datos['nombre_completo']; ?>"
        disabled>

        <label>Correo</label>
        <input type="email"
        value="<?php echo $datos['correo']; ?>"
        disabled>

        <label>Número de contacto</label>
        <input type="number"
        name="contacto"
        value="<?php echo $datos['contacto']; ?>"
        required>

        <label>Nivel de estudio</label>
        <input type="text"
        name="nivel_estudio"
        value="<?php echo $datos['nivel_estudio']; ?>"
        required>

        <label>Ocupación</label>
        <input type="text"
        name="ocupacion"
        value="<?php echo $datos['ocupacion']; ?>"
        required>

        <label>Dirección</label>
        <input type="text"
        name="direccion"
        value="<?php echo $datos['direccion']; ?>"
        required>

        <label>Actualizar hoja de vida (PDF)</label>
        <input type="file"
        name="hoja_de_vida"
        accept="application/pdf">
        <h3>Cambiar contraseña</h3>

        <label>Contraseña actual</label>
        <input type="password" name="clave_actual">

        <label>Nueva contraseña</label>
        <input type="password" name="clave_nueva">

        <label>Confirmar nueva contraseña</label>
        <input type="password" name="confirmar_clave">

        <br><br>

        <label>
            Activar autenticación en dos pasos
        </label>

        <input
        type="checkbox"
        name="auth2fa"
        value="1"

        <?php
        if($datos['autenticacion_2fa'] == 1){
            echo "checked";
        }
        ?>
        >

        <br><br>

        <button type="submit">
            Actualizar perfil
        </button>

    </form>

    <a href="/reactivando_el_futuro/recluta/index.php">
        ← inicio
    </a>

</div>

</body>
</html>