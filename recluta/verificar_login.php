<?php
session_start();

date_default_timezone_set('America/Bogota');

require_once __DIR__ . '/../php/conexion.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $correo = trim($_POST["correo"]);
    $clave = trim($_POST["clave"]);

    $sql = "SELECT 
                idreclutas,
                nombre_completo,
                clave,
                intentos_fallidos,
                autenticacion_2fa
            FROM reclutas
            WHERE correo=?";

    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die("Error SQL: " . $conn->error);
    }

    $stmt->bind_param("s", $correo);

    $stmt->execute();

    $resultado = $stmt->get_result();

    if ($resultado->num_rows === 1) {

        $usuario = $resultado->fetch_assoc();

        // CAPTCHA
        if ($usuario["intentos_fallidos"] >= 3) {

            $_SESSION['mostrar_captcha'] = true;

            if (
                !isset($_POST['captcha']) ||
                $_POST['captcha'] != $_SESSION['resultado_captcha']
            ) {

                echo "<script>
                alert('Captcha incorrecto');
                window.location='login_recluta.php';
                </script>";

                exit;
            }
        }

        $claveBD = $usuario["clave"];

        $loginCorrecto = false;

        // SI ES HASH
        if (password_get_info($claveBD)['algo'] !== null) {

            if (password_verify($clave, $claveBD)) {

                $loginCorrecto = true;
            }

        } else {

            // TEXTO PLANO ANTIGUO
            if ($clave === $claveBD) {

                $loginCorrecto = true;

                // MIGRAR AUTOMÁTICAMENTE A HASH
                $nuevoHash = password_hash(
                    $clave,
                    PASSWORD_DEFAULT
                );

                $updateHash = $conn->prepare("
                    UPDATE reclutas
                    SET clave=?
                    WHERE idreclutas=?
                ");

                $updateHash->bind_param(
                    "si",
                    $nuevoHash,
                    $usuario["idreclutas"]
                );

                $updateHash->execute();
            }
        }

        // LOGIN EXITOSO
        if ($loginCorrecto) {

            // RESET INTENTOS
            $reset = $conn->prepare("
                UPDATE reclutas
                SET intentos_fallidos=0
                WHERE idreclutas=?
            ");

            $reset->bind_param(
                "i",
                $usuario["idreclutas"]
            );

            $reset->execute();

            unset($_SESSION['mostrar_captcha']);
            unset($_SESSION['resultado_captcha']);

            // 2FA
            if ($usuario["autenticacion_2fa"] == 1) {

                $codigo = rand(100000, 999999);

                $guardarCodigo = $conn->prepare("
                    UPDATE reclutas
                    SET codigo_2fa=?,
                    expiracion_codigo=DATE_ADD(NOW(), INTERVAL 5 MINUTE)
                    WHERE idreclutas=?
                ");

                $guardarCodigo->bind_param(
                    "si",
                    $codigo,
                    $usuario["idreclutas"]
                );

                $guardarCodigo->execute();

                $_SESSION["temp_idreclutas"] =
                    $usuario["idreclutas"];

                $_SESSION["temp_nombre"] =
                    $usuario["nombre_completo"];

                echo "<script>

                alert('Tu código 2FA es: $codigo');

                window.location='verificar_2fa.php';

                </script>";

                exit;

            } else {

                $_SESSION["idreclutas"] =
                    $usuario["idreclutas"];

                $_SESSION["nombre"] =
                    $usuario["nombre_completo"];

                header("Location: index.php");
                exit;
            }

        } else {

            // SUMAR INTENTOS
            $nuevosIntentos =
                $usuario["intentos_fallidos"] + 1;

            $update = $conn->prepare("
                UPDATE reclutas
                SET intentos_fallidos=?
                WHERE idreclutas=?
            ");

            $update->bind_param(
                "ii",
                $nuevosIntentos,
                $usuario["idreclutas"]
            );

            $update->execute();

            if ($nuevosIntentos >= 3) {

                $_SESSION['mostrar_captcha'] = true;
            }

            echo "<script>

            alert('Contraseña incorrecta');

            window.location='login_recluta.php';

            </script>";
        }

    } else {

        echo "<script>

        alert('Correo no registrado');

        window.location='login_recluta.php';

        </script>";
    }
}
?>