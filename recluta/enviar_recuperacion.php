<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../PHPMailer/src/Exception.php';
require '../PHPMailer/src/PHPMailer.php';
require '../PHPMailer/src/SMTP.php';

$conn = new mysqli("localhost","root","","reactivando");

$correo = $_POST['correo'];

$sql = "SELECT * FROM reclutas WHERE correo='$correo'";
$result = $conn->query($sql);

if($result->num_rows > 0){

    $mail = new PHPMailer(true);

    try{

        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;

        $mail->Username = 'juanjosesaldarriagacorrea@gmail.com';
        $mail->Password = 'wxemidebzwzybamx';

        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        $mail->setFrom('juanjosesaldarriagacorrea@gmail.com','Reactivando el Futuro');
        $mail->addAddress($correo);

        $mail->isHTML(true);
        $mail->Subject = 'Recuperación de contraseña';

        // 🔥 LINK CORRECTO
        $mail->Body = "
        <h3>Recuperación de contraseña</h3>
        <p>Haz clic en el siguiente enlace:</p>

        <a href='http://localhost/reactivando_el_futuro/recluta/reset_password.php?correo=$correo'>
        Cambiar contraseña
        </a>
        ";

        $mail->send();

        echo "Correo enviado correctamente.";

    }catch(Exception $e){
        echo "Error: {$mail->ErrorInfo}";
    }

}else{
    echo "El correo no está registrado.";
}
?>