<?php

use PHPMailer/PHPMailer/PHPMailer;
use PHPMailer/PHPMailer/Exception;

if(isset($_POST['name']) && isset($_POST['email'])){
    $name = $_POST['name'];
    $email = $_POST['email']
    $subject = $_POST['subject']
    $body = $_POST['body']

    require_once "PHPMailer/PHPMailer.php"
    require_once "PHPMailer/SMTP.php"
    require_once "PHPMailer/Exception.php"

    $mail = new PHPMailer();

    //smtp setting
    $mail ->isSMTP();
    $mail ->Host = "smtp.gmail.com"
    $mail ->SMTPAuth = true;
    $mail ->username = "federicolovatto@gmail.com";
    $mail ->Password = "Maximo2020";
    $mail ->Port = 465;
    $mail ->SMTPSecure = "ssl";

    //email setting
    $mail ->isHTML = "true";
    $mail ->setFrom = ($email,$name);
    $mail ->addAddress = "federicolovatto@gmail.com";
    $mail ->subject = ("$email($subject)");

    if($email-->send()){
        $status = "success";
        $response = "Email enviado"
    }else{
        $status = "failed";
        $response = "Email NO enviado"
    }

}



?>