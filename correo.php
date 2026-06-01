<?php
    $destinatario = 'federicolovatto@gmail.com';

    $nombre = $_POST['nombre'];
    $asunto = $_POST['asunto'];
    $mensaje = $_POST['mensaje'];
    $email = $_POST['email'];

    $destinatario = "federicolovatto@gmail.com"
    $asunto = "Enviado desde la web de mermeladas";

    $carta = "De: $nombre \n"
    $carta .= "Email: $email \n"
    $carta .= "Asunto: $asunto \n"
    $carta .= "Mensaje: $mensaje \n"
    
    mail($destinatario,$asunto,$carta);
    echo "<script> alert('Correo enviado con exito') </script>"
    //echo "<script languaje='javascript' type='text/javascript'>window.close();</script>";

?>