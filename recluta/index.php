<?php
session_start();

if (!isset($_SESSION['idreclutas'])) {
    header("Location: login_recluta.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel del Recluta</title>
    <link rel="stylesheet" href="../css/base_recluta.css">
    <link rel="stylesheet" href="/reactivando_el_futuro/css/indexR.css">

</head>

<body>

<header>
    <div class="header-content">
        <img src="/reactivando_el_futuro/images/logo.PNG" class="logo" alt="Logo">
        <h1>Reactivando el Futuro</h1>
    </div>

    <nav>
        <ul>
            <li><a href="empresa.php">Empresas</a></li>
            <li><a href="perfil.php">Perfil</a></li>
            <li><a href="subir_cv.php">Subir Hoja de Vida</a></li>
            <li><a href="/reactivando_el_futuro /php/cerrar_sesion.php">Cerrar sesión</a></li>
        </ul>
    </nav>
</header>


<main class="contenido">
    <h2>Bienvenido, <?php echo $_SESSION['nombre']; ?> 👋</h2>
    <p>Explora oportunidades laborales, sube tu hoja de vida y encuentra la empresa ideal para ti.</p>

    <section class="cards">

        <div class="card">
            <h3>Empresas Registradas</h3>
            <p>Consulta todas las empresas participantes del programa.</p>
            <a href="empresa.php" class="btn">Ver Empresas</a>
        </div>
        <div class="card">
            <h3>Subir Hoja de Vida</h3>
            <p>Actualiza tu perfil cargando tu hoja de vida en PDF.</p>
            <a href="subir_cv.php" class="btn">Subir CV</a>
        </div>

    </section>
</main>


<footer>
    <p>&copy; 2025 Reactivando el Futuro</p>
</footer>

</body>
</html>

