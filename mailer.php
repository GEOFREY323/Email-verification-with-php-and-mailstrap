<?php
require 'vendor/autoload.php'; 
use PHPMailer\PHPMailer\PHPMailer; 
use PHPMailer\PHPMailer\Exception; 

function sendVerificationEmail($email, $token){

    $mail = new PHPMailer(true);
    try { 
        $mail->isSMTP();
        $mail->Host = 'sandbox.smtp.mailtrap.io';
        $mail->SMTPAuth = true;
        $mail->Port = 2525;
        $mail->Username = '418dbbc9d2b6fd';
        $mail->Password = 'fafa29ec1f0fd1';

        $mail->setFrom('no-reply@yoursite.com', 'Your Site'); 
        $mail->addAddress('someone@example.com'); 

        $mail->isHTML(true); 
        $mail->Subject = 'Verify your account'; 
        $mail->Body    = '<p>Click <a 
        href="https://yoursite.com/verify.php?token=abc123">here</a> to verify 
        your account.</p>'; 

        $mail->send(); 
        echo 'Email sent!'; 
    } catch (Exception $e) { 
        echo "Email could not be sent. Error: {$mail->ErrorInfo}"; 
    } 
}