<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

function enviarEmailRedefinicao($destinatario, $link) {
    $mail = new PHPMailer(true);
    try {
        // Configurações do servidor SMTP do Mailtrap
        $mail->isSMTP();
        $mail->Host = 'sandbox.smtp.mailtrap.io'; // Host do Mailtrap
        $mail->SMTPAuth = true;
        $mail->Username = '0eecc4cd962067'; // Cole aqui o username do Mailtrap
        $mail->Password = '5cde';   // Cole aqui a senha do Mailtrap
        $mail->Port = 2525; // Porta padrão do Mailtrap

        $mail->setFrom('no-reply@safecar.com', 'SafeCar');
        $mail->addAddress($destinatario);

        $mail->isHTML(true);
        $mail->Subject = 'Redefinição de senha';
        $mail->Body    = "Clique no link para redefinir sua senha: <a href='$link'>$link</a>";

        $mail->send();
        return true;
    } catch (Exception $e) {
        echo "Erro ao enviar e-mail: {$mail->ErrorInfo}";
        return false;
    }
}