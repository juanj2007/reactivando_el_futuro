<?php
require_once __DIR__ . '/../php/conexion.php';

if (!$conn) {
    die("ERROR: No se pudo conectar a la base de datos.");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nombre = $_POST["nombre_completo"];
    $correo = $_POST["correo"];
    $contacto = $_POST["contacto"];

    // HASH DE CONTRASEÑA
    $clave = password_hash($_POST["clave"], PASSWORD_DEFAULT);

    $nivel_estudio = $_POST["nivel_estudio"];
    $edad = $_POST["edad"];
    $ocupacion = $_POST["ocupacion"];
    $direccion = $_POST["direccion"];

    $fecha = date("Y-m-d H:i:s");

    $hojaPDF = file_get_contents($_FILES["hoja_de_vida"]["tmp_name"]);

    $sql = "INSERT INTO reclutas
    (
        nombre_completo,
        correo,
        contacto,
        clave,
        nivel_estudio,
        hoja_de_vida,
        edad,
        ocupacion,
        direccion,
        fecha_registro,
        intentos_fallidos,
        autenticacion_2fa
    )
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 0, 0)";

    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die("Error en prepare(): " . $conn->error);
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
        $ocupacion,
        $direccion,
        $fecha
    );

    if ($stmt->execute()) {

        echo "<h2>✔ Registrado correctamente</h2>";
        echo "<a href='login_recluta.php'>Ir al Login</a>";

    } else {

        echo "Error al registrar: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>