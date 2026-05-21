<!DOCTYPE html>
<html>
<head>
<title>Recuperar contraseña</title>
</head>
<body>

<h2>Recuperar contraseña</h2>

<form action="enviar_recuperacion.php" method="POST">
    <label>Correo:</label>
    <input type="email" name="correo" required>
    <button type="submit">Enviar enlace</button>
</form>

</body>
</html>