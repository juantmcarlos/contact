<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mensajero</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <p class=volver><a href="index.html">Volver</a></p>

        <h1>Mensajero</h1><br>
    </header>
    <main>
        <?php
            require_once 'Contact.php';
            require_once 'Message.php';
            require_once 'fnSendEmail.php';

            $to = "juantmcarlos@gmail.com";
            $contact = new Contact($_POST['name'], $_POST['email']);
            $message = new Message($_POST['subject'], $_POST['textMessage']);

            // sendMail($to, $who, $emailWho, $subject, $message)
            $result = sendMail($to, $contact->getName(), $contact->getEmail(), $message->getSubject(), $message->getTextMessage());

            echo "<div class='respuesta'>";
            echo "<h3>" . $result . "</h3>";
            echo "<div class='contacto'>";
            echo "<p>Destinatario: " . $to . "</p>";
            echo "<p>Remitente: " . $contact->getName() . " --- " . $contact->getEmail() . "</p>";
            echo "</div>";
            echo "<div class='mensaje'>";
            echo "<p>Asunto: " . $message->getSubject() . "</p>";
            echo "<p>Mensaje:</p>";
            echo "<p><em>" . $message->getTextMessage() . "</em></p>";
            echo "</div>";
            echo "</div>";
        ?>
    </main>
    <footer>
        <hr>
        <p><span class="firma">@juantmcarlos</span></p>
    </footer>
</body>
</html>