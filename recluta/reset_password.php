<?php
$correo = $_GET['correo'];
?>

<!DOCTYPE html>
<html>
<head>
<title>Cambiar contraseña</title>
</head>
<body>

<h2>Cambiar contraseña</h2>

<form action="guardar_password.php" method="POST">

<input type="hidden" name="correo" value="<?php echo $correo; ?>">

<label>Nueva contraseña:</label>
<input type="password" name="clave" required>

<button type="submit">Actualizar contraseña</button>

</form>

</body>
</html>