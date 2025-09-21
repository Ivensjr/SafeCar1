<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

function enviarEmailRedefinicao($destinatario, $link)
{
    $mail = new PHPMailer(true);

    try {
        // Configurações SMTP do Gmail
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'ivensjunior827@gmail.com'; // Seu Gmail
        $mail->Password   = 'bshsqwwdvhzignok';          // Senha de app
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        // Ignorar verificação SSL no localhost
        $mail->SMTPOptions = array(
            'ssl' => array(
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true
            )
        );

        $mail->setFrom('no-reply@safecar.com', 'SafeCar');
        $mail->addAddress($destinatario);

        $mail->isHTML(true);
        $mail->Subject = 'Redefinição de senha';
        $mail->Body    = "
            <p>Olá,</p>
            <p>Você solicitou redefinir sua senha. Clique no botão abaixo:</p>
            <p><a href='$link' style='background:#28a745;color:#fff;padding:10px 15px;text-decoration:none;'>Redefinir senha</a></p>
            <p>Se você não solicitou, ignore este e-mail.</p>
        ";
        $mail->CharSet = 'UTF-8';
        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log("Erro ao enviar e-mail: {$mail->ErrorInfo}");
        return false;
    }
}
