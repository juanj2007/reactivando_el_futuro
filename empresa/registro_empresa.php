<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Empresa</title>
    <link rel="stylesheet" href="../css/registro_empresa.css">
</head>

<body>

<div class="container">

    <h2>Registro de Empresa</h2>

    <form action="insertar_empresa.php" method="POST">

        <label>Nombre de la Empresa</label>
        <input type="text" name="nombre_empresa" required>

        <label>Dirección</label>
        <input type="text" name="direccion" required>

        <label>Número de Empleados</label>
        <input type="number" name="numero_empleados" required>

        <label>Número de Vacantes Disponibles</label>
        <input type="number" name="numero_vacantes" required>

        <label>Descripción</label>
        <textarea name="descripcion" required></textarea>

        <label>Sedes</label>
        <input type="text" name="cedes" required>

        <label>Contacto</label>
        <input type="number" name="contacto" required>

        <label>Correo Corporativo</label>
        <input type="email" name="correo_corporativo" required>

        <label>Años en el mercado</label>
        <input type="number" name="anos_mercado" required>

        <label>Contraseña</label>
        <input type="password" name="clave" required>

        <button type="submit">Registrar Empresa</button>
    </form>

    <a href="../opcion.html" class="volver">← Volver</a>

</div>

</body>
</html>
