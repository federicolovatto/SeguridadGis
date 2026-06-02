<?php
$destinatario = 'federicolovatto@gmail.com';

$nombre = isset($_POST['nombre']) ? trim($_POST['nombre']) : '';
$apellido = isset($_POST['apellido']) ? trim($_POST['apellido']) : '';
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$mensaje = isset($_POST['mensaje']) ? trim($_POST['mensaje']) : '';

$asunto = 'Consulta desde el sitio web';

$carta = "De: $nombre $apellido\n";
$carta .= "Email: $email\n\n";
$carta .= "Mensaje:\n$mensaje\n";

$headers = "From: $email\r\n";

$sent = mail($destinatario, $asunto, $carta, $headers);

if($sent){
    echo "<script>alert('Correo enviado con éxito'); window.location='index.html';</script>";
}else{
    echo "<script>alert('Error al enviar el correo, intente más tarde'); window.location='index.html';</script>";
}

?>