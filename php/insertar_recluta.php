<?php
require_once __DIR__ . '/../php/conexion.php';

if (!$conn) {
    die("ERROR: No se pudo conectar a la base de datos.");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nombre = $_POST["nombre_completo"];
    $correo = $_POST["correo"];
    $contacto = $_POST["contacto"];
    $clave = $_POST["clave"]; // AHORA COINCIDE CON LA BD
    $nivel_estudio = $_POST["nivel_estudio"];
    $edad = $_POST["edad"];
    $especialidad = $_POST["especialidad"];
    $direccion = $_POST["direccion"];
    $fecha = date("Y-m-d H:i:s");

    // PDF
    $hojaPDF = file_get_contents($_FILES["hoja_de_vida"]["tmp_name"]);

    $sql = "INSERT INTO reclutas (nombre_completo, correo, contacto, clave, nivel_estudio, hoja_de_vida, edad, especialidad, direccion, fecha_registro)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die("Error en prepare(): " . $conn->error . "<br>Consulta: " . $sql);
    }

    $stmt->bind_param(
        "ssissbisss",
        $nombre,
        $correo,
        $contacto,
        $clave,
        $nivel_estudio,
        $hojaPDF,
        $edad,
        $especialidad,
        $direccion,
        $fecha
    );

    if ($stmt->execute()) {
        echo "<h2>✔ Registrado correctamente</h2>";
        echo "<a href='../opcion.html'>Volver al menú</a>";
    } else {
        echo "Error al registrar: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>
