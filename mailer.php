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
        $mail->addAddress($email); 

        $mail->isHTML(true); 
        $mail->Subject = 'Verify your account'; 
        $mail->Body    = '<p>Click <a 
        href="https://yoursite.com/verify.php?token='.$token.'">here</a> to verify 
        your account.</p>'; 

        $mail->send(); 
        echo 'Email sent!'; 
    } catch (Exception $e) { 
        echo "Email could not be sent. Error: {$mail->ErrorInfo}"; 
    } 
}

function sendPasswordResetEmail($email, $token){
    $mail = new PHPMailer(true);
    try { 
        $mail->isSMTP();
        $mail->Host = 'sandbox.smtp.mailtrap.io';
        $mail->SMTPAuth = true;
        $mail->Port = 2525;
        $mail->Username = '418dbbc9d2b6fd';
        $mail->Password = 'fafa29ec1f0fd1';

        $mail->setFrom('no-reply@yoursite.com', 'Your Site'); 
        $mail->addAddress($email); 

        $mail->isHTML(true); 
        $mail->Subject = 'Reset your password'; 
        $mail->Body    = '<p>Click <a 
        href="https://yoursite.com/reset_password.php?token='.$token.'">here</a> to reset 
        your password. This link expires in 1 hour.</p>'; 

        $mail->send(); 
    } catch (Exception $e) { 
        throw new Exception("Password reset email could not be sent. Error: {$mail->ErrorInfo}"); 
    } 
}