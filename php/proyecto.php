<?php
session_start();

// Verificar si el usuario recluta ha iniciado sesión
if (!isset($_SESSION['idreclutas'])) {
    header("Location: login_recluta.php");
    exit();
}

// Incluir conexión
require_once __DIR__ . '/../php/conexion.php';

// Consulta corregida (usa nombres_vacantes)
$sql = "
    SELECT 
        v.idvacantes,
        v.nombres_vacantes,
        v.numero_vacantes,
        e.nombre_empresa,
        e.descripcion
    FROM vacantes v
    INNER JOIN empresas e 
        ON v.empresas_idempresas = e.idempresas
";

$resultado = $conn->query($sql);

// Validar consulta
if (!$resultado) {
    die("Error en la consulta SQL: " . $conn->error);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Proyectos Disponibles</title>
    <link rel="stylesheet" href="../css/proyectoR.css">
</head>
<body>

<header>
    <h1>Proyectos y Vacantes Disponibles</h1>
    <a href="index.php" class="volver">← Volver al Panel</a>
</header>

<main class="lista-proyectos">

<?php while ($fila = $resultado->fetch_assoc()): ?>
    <div class="card-proyecto">

        <h2><?php echo htmlspecialchars($fila['nombres_vacantes']); ?></h2>

        <p><strong>Empresa:</strong> 
            <?php echo htmlspecialchars($fila['nombre_empresa']); ?>
        </p>

        <p><strong>Descripción:</strong><br>
            <?php echo nl2br(htmlspecialchars($fila['descripcion'])); ?>
        </p>

        <p><strong>Cupos Disponibles:</strong> 
            <?php echo $fila['numero_vacantes']; ?>
        </p>

        <button class="btn-postular">Postularme</button>

    </div>
<?php endwhile; ?>

</main>

</body>
</html>
