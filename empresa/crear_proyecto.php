<?php
session_start();
if (!isset($_SESSION['idempresa'])) { header("Location: login_empresa.php"); exit; }
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Crear Proyecto</title>
  <link rel="stylesheet" href="/reactivando_el_futuro/css/proyectoR.css">
</head>
<body>
  <div class="form-box">
    <h2>Crear Proyecto</h2>
    <form action="insertar_proyecto.php" method="POST">
      <label>Nombre del proyecto</label>
      <input type="text" name="nombre_proyecto" required>
      <label>Descripción</label>
      <textarea name="descripcion" rows="4"></textarea>
      <label>Fecha inicio</label>
      <input type="date" name="fecha_inicio">
      <label>Fecha fin</label>
      <input type="date" name="fecha_fin">
      <button type="submit">Crear</button>
    </form>
    <a href="index.php">← Volver</a>
  </div>
</body>
</html>
