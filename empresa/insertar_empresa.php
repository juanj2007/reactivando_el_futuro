<?php
require_once "../php/conexion.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Recibir datos del formulario
    $nombre = $_POST['nombre_empresa'];
    $direccion = $_POST['direccion'];
    $numero_empleados = (int) $_POST['numero_empleados'];
    $numero_vacantes = (int) $_POST['numero_vacantes'];
    $descripcion = $_POST['descripcion'];
    $cedes = $_POST['cedes'];
    $contacto = $_POST['contacto'];
    $correo = $_POST['correo_corporativo'];
    $clave = $_POST['clave']; 
    $tiempo = $_POST['tiempo_en_mercado']; 

    // Consulta SQL corregida
    $sql = "INSERT INTO empresas (
                nombre_empresa, direccion, numero_empleados, numero_vacantes,
                descripcion, cedes, contacto, correo_corporativo, clave, tiempo_en_mercado
            ) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die("Error en prepare(): " . $conn->error);
    }

    // Bind param corregido
    $stmt->bind_param(
        "ssiissssss",
        $nombre,
        $direccion,
        $numero_empleados,
        $numero_vacantes,
        $descripcion,
        $cedes,
        $contacto,
        $correo,
        $clave,
        $tiempo
    );

    // Ejecutar
    if (!$stmt->execute()) {
        die("Error al insertar: " . $stmt->error);
    }

    // Redirigir con mensaje
    echo "<script>
            alert('Empresa registrada correctamente.');
            window.location='login_empresa.php';
          </script>";
}
?>
