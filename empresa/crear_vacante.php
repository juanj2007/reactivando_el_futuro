<?php
session_start();
if (!isset($_SESSION['idempresa'])) { header("Location: login_empresa.php"); exit; }
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Crear Vacante</title>
  <link rel="stylesheet" href="/reactivando_el_futuro/css/proyectoR.css">
</head>
<body>
  <div class="form-box">
    <h2>Crear Vacante</h2>
    <form action="insertar_vacante.php" method="POST">
      <label>Nombre vacante</label>
      <input type="text" name="nombres_vacantes" required>
      <label>Descripción</label>
      <textarea name="descripcion" rows="4"></textarea>
      <label>Número de puestos</label>
      <input type="number" name="numero_vacantes" min="1" value="1">
      <button type="submit">Crear Vacante</button>
    </form>
    <a href="index.php">← Volver</a>
  </div>
</body>
</html>
