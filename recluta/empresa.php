<?php
require_once "../php/conexion.php";

// Obtener todas las empresas (columnas actualizadas)
$sql = "SELECT 
            idempresas,
            nombre_empresa,
            direccion,
            numero_empleados,
            numero_vacantes,
            descripcion,
            cedes,
            contacto,
            correo_corporativo,
            tiempo_en_mercado
        FROM empresas";

$resultado = $conn->query($sql);

// Validar si hubo error en la consulta
if (!$resultado) {
    die("ERROR SQL: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Empresas Registradas</title>

    <!-- Ruta CORRECTA del CSS -->
    <link rel="stylesheet" href="../css/empresaR.css">
    <header>
    <div class="header-content">
        <img src="/reactivando_el_futuro/images/logo.PNG" class="logo" alt="Logo">
        <h1>Reactivando el Futuro</h1>
    </div>

    <nav>
        <ul>
            <li><a href="index.php">inicio</a></li>
            <li><a href="perfil.php">Perfil</a></li>
            <li><a href="subir_cv.php">Subir Hoja de Vida</a></li>
            <li><a href="/reactivando_el_futuro/php/cerrar_sesion.php">Cerrar sesión</a></li>
        </ul>
    </nav>
</header>
</head>

<body>

<h2>Empresas Registradas</h2>

<div class="contenedor-empresas">
    <?php while ($empresa = $resultado->fetch_assoc()): ?>

        <div class="card-empresa">

            <h3><?php echo $empresa["nombre_empresa"]; ?></h3>

            <p><strong>Dirección:</strong> 
                <?php echo $empresa["direccion"]; ?>
            </p>

            <p><strong>Años en el mercado:</strong> 
                <?php echo $empresa["tiempo_en_mercado"]; ?>
            </p>

            <p><strong>Descripción:</strong> 
                <?php echo $empresa["descripcion"]; ?>
            </p>

            <p><strong>Vacantes disponibles:</strong> 
                <?php echo $empresa["numero_vacantes"]; ?>
            </p>

            <p><strong>Contacto:</strong> 
                <?php echo $empresa["contacto"]; ?>
            </p>

            <p><strong>Correo corporativo:</strong> 
                <?php echo $empresa["correo_corporativo"]; ?>
            </p>

        </div>

    <?php endwhile; ?>
</div>

</body>
</html>
