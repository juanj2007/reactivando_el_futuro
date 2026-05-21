<?php
session_start();
require_once __DIR__ . '/../php/conexion.php';
if (!isset($_SESSION['idempresa'])) { header("Location: login_empresa.php"); exit; }

$empresa_id = $_SESSION['idempresa'];
$nombre = $_POST['nombre_proyecto'] ?? '';
$descripcion = $_POST['descripcion'] ?? '';
$fecha_inicio = $_POST['fecha_inicio'] ?: null;
$fecha_fin = $_POST['fecha_fin'] ?: null;

// Crear tabla proyectos si no existe (opcional)
$conn->query("
CREATE TABLE IF NOT EXISTS proyectos (
  idproyectos INT AUTO_INCREMENT PRIMARY KEY,
  nombre_proyecto VARCHAR(200),
  descripcion TEXT,
  empresa_id INT,
  fecha_inicio DATE,
  fecha_fin DATE,
  fecha_publicacion DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
");

$sql = "INSERT INTO proyectos (nombre_proyecto, descripcion, empresa_id, fecha_inicio, fecha_fin) VALUES (?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
if (!$stmt) die("Error prepare: " . $conn->error);
$stmt->bind_param("ssiss", $nombre, $descripcion, $empresa_id, $fecha_inicio, $fecha_fin);
if ($stmt->execute()) {
    echo "<script>alert('Proyecto creado'); window.location='mis_proyectos.php';</script>";
} else {
    die("Error insert proyecto: ".$stmt->error);
}
