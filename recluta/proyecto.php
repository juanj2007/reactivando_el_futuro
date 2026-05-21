<?php
require_once __DIR__ . '/../php/conexion.php';

// Consulta de vacantes + empresa
$sql = "
    SELECT 
        v.idvacantes,
        v.numero_vacantes,
        v.nombres_vacantes,
        e.nombre AS nombre_empresa,
        e.descripcion
    FROM vacantes v
    INNER JOIN empresas e ON v.empresas_idempresas = e.idempresas
";

$resultado = $conn->query($sql);

if (!$resultado) {
    die("ERROR SQL → " . $conn->error . "<br> Consulta usada: <br><pre>$sql</pre>");
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Empresas Registradas</title>
    <link rel="stylesheet" href="../css/base_recluta.css">  
    <link rel="stylesheet" href="../css/empresaR.css"> 
</head>

<body>

<header>
    <div class="header-content">
        <img src="../images/logo.PNG" class="logo" alt="Logo">
        <h1>Reactivando el Futuro</h1>
    </div>
    <nav>
        <ul>
            <li><a href="index.php">Inicio</a></li>
            <li><a href="empresa.php">Empresas</a></li>
            <li><a href="perfil.php">Perfil</a></li>
            <li><a href="subir_cv.php">Subir Hoja de Vida</a></li>
            <li><a href="/reactivando_el_futuro/php/cerrar_sesion.php">Cerrar sesión</a></li>
        </ul>
    </nav>
</header>

<main class="contenido">
    <h2>Vacantes Disponibles</h2>
    <?php while ($fila = $resultado->fetch_assoc()) { ?>
        <div class="proyecto-card">
            <h3><?php echo $fila['nombre_vacante']; ?></h3>
            <p><strong>Empresa:</strong> <?php echo $fila['nombre_empresa']; ?></p>
            <p><?php echo $fila['descripcion']; ?></p>
            <a class="btn-postular" href="#">Postularme</a>
        </div>
    <?php } ?>
</main>

<footer>
    <p>© 2025 Reactivando el Futuro</p>
</footer>

</body>
</html>
