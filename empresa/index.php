<?php
session_start();
if (!isset($_SESSION['idempresas'])) {   // ← CAMBIADO
    header("Location: login_empresa.php");
    exit;
}
require_once __DIR__ . '/../php/conexion.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Panel Empresa</title>
  <link rel="stylesheet" href="/reactivando_el_futuro/css/empresa.css">
</head>
<body>
  <header>
    <div class="header-content">
      <h1>Panel - <?php echo htmlspecialchars($_SESSION['nombre_empresa']); ?></h1>
    </div>
    <nav>
      <ul>
        <li><a href="crear_vacante.php">Crear Vacante</a></li>
        <li><a href="mis_vacantes.php">Mis Vacantes</a></li>
        <li><a href="editar_empresa.php">Editar Perfil</a></li>
        <li><a href="../php/cerrar_sesion.php">Cerrar sesión</a></li>
      </ul>
    </nav>
  </header>

  <main class="contenido">
    <h2>Bienvenido, <?php echo htmlspecialchars($_SESSION['nombre_empresa']); ?></h2>
    <p>Desde aquí podrás crear y gestionar tus proyectos y vacantes.</p>
  </main>
</body>
</html>
