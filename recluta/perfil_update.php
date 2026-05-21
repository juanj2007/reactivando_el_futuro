<?php
session_start();

if (!isset($_SESSION["idreclutas"])) {
    header("Location: login_recluta.php");
    exit;
}

require_once __DIR__ . '/../php/conexion.php';

$id = $_SESSION["idreclutas"];

$contacto = $_POST['contacto'];
$nivel_estudio = $_POST['nivel_estudio'];
$ocupacion = $_POST['ocupacion'];
$direccion = $_POST['direccion'];

$auth2fa = isset($_POST['auth2fa']) ? 1 : 0;

// CONTRASEÑAS
$clave_actual = $_POST['clave_actual'];
$clave_nueva = $_POST['clave_nueva'];
$confirmar_clave = $_POST['confirmar_clave'];

// FOTO PERFIL
$foto_perfil = null;

if (!empty($_FILES["foto_perfil"]["name"])) {

    $foto_perfil = file_get_contents(
        $_FILES["foto_perfil"]["tmp_name"]
    );
}

// PDF
$hoja_pdf = null;

if (!empty($_FILES["hoja_de_vida"]["name"])) {

    $fileType = $_FILES["hoja_de_vida"]["type"];

    if ($fileType !== "application/pdf") {
        die("Solo se permiten PDF.");
    }

    $hoja_pdf = file_get_contents(
        $_FILES["hoja_de_vida"]["tmp_name"]
    );
}

// OBTENER CLAVE ACTUAL BD
$sqlClave = "SELECT clave FROM reclutas WHERE idreclutas=?";

$stmtClave = $conn->prepare($sqlClave);
$stmtClave->bind_param("i", $id);
$stmtClave->execute();

$resultadoClave = $stmtClave->get_result();
$usuario = $resultadoClave->fetch_assoc();

$sql = "UPDATE reclutas SET

contacto=?,
nivel_estudio=?,
ocupacion=?,
direccion=?,
autenticacion_2fa=?";

$params = [
    $contacto,
    $nivel_estudio,
    $ocupacion,
    $direccion,
    $auth2fa
];

$types = "isssi";

// CAMBIO DE CONTRASEÑA
if (
    !empty($clave_actual) ||
    !empty($clave_nueva) ||
    !empty($confirmar_clave)
) {

    // VALIDAR CLAVE ACTUAL
    if (!password_verify($clave_actual, $usuario["clave"])) {

        echo "<script>
        alert('La contraseña actual es incorrecta');
        window.location='perfil.php';
        </script>";

        exit;
    }

    // VALIDAR COINCIDENCIA
    if ($clave_nueva !== $confirmar_clave) {

        echo "<script>
        alert('Las nuevas contraseñas no coinciden');
        window.location='perfil.php';
        </script>";

        exit;
    }

    // VALIDAR LONGITUD
    if (strlen($clave_nueva) < 6) {

        echo "<script>
        alert('La nueva contraseña debe tener mínimo 6 caracteres');
        window.location='perfil.php';
        </script>";

        exit;
    }

    // HASH NUEVO
    $claveHash = password_hash(
        $clave_nueva,
        PASSWORD_DEFAULT
    );

    $sql .= ", clave=?";

    $params[] = $claveHash;
    $types .= "s";
}

// FOTO
if ($foto_perfil !== null) {

    $sql .= ", foto_perfil=?";

    $params[] = $foto_perfil;
    $types .= "s";
}

// PDF
if ($hoja_pdf !== null) {

    $sql .= ", hoja_de_vida=?";

    $params[] = $hoja_pdf;
    $types .= "s";
}

$sql .= " WHERE idreclutas=?";

$params[] = $id;
$types .= "i";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Error SQL: " . $conn->error);
}

$stmt->bind_param($types, ...$params);

if ($stmt->execute()) {

    echo "<script>
    alert('Perfil actualizado correctamente');
    window.location='perfil.php';
    </script>";

} else {

    die("Error al actualizar: " . $stmt->error);
}
?>