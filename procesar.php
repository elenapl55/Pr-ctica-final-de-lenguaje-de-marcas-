<?php
   $nombre= $_POST["nombre"];
   $email= $_GET["email"];

   echo"   <html>
            <head>
                <title> Mensaje recibido </title>
                <link rel='stylesheet' href='style.css'>
            </head>
            <body>
                <h1 class='titulo-halloween'> ¡Gracias, $nombre! </h1>
                <p class='frase'>Ya tenemos registrados tus datos, gracias por usar nuestra plataforma</p>
                
            </body>
            </html>";

    echo '<div class="resultado">';
    echo "Nombre".$nombre."<br>";
    echo "Email".$email. "<br>";
    echo '</div>';
?>

  