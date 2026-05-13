<?php
    function sendMail($to, $who, $emailWho, $subject, $message) {

        // Mensaje en formato HTML
        $htmlMessage = '
        <html>
        <head>
        <title></title>
        </head>
        <body>
        <h1>Mensajero en PHP</h1>
        <h4> Remitente: ' . $who . '<br> email: ' . $emailWho . '</h4>
        <p>' . $message . '</p>
        </body>
        </html>
        ';

        // Cabeceras necesarias para HTML
        $headers = "MIME-Version: 1.0" . "\r\n";
        $headers .= "Content-type: text/html; charset=UTF-8" . "\r\n";
        $headers .= "From: " . $emailWho . "\r\n";
        $headers .= "X-Mailer: PHP/" . phpversion();

        if (mail($to, $subject, $htmlMessage, $headers)) {
            $result = "Correo enviado correctamente.";
        } else {
            $result = "Error al enviar el correo.";
        }
        return $result;
    }
?>
