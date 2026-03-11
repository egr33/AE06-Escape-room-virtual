<?php
// mostrar pantalla de finalización sólo si se completó el reto 4
session_start();
if (!isset($_SESSION["reto4"])) { header("Location: reto4.php"); exit(); }
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Escape Room Batman – Completado</title>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Rajdhani:wght@500;600;700&family=Share+Tech+Mono&display=swap" rel="stylesheet">
    <link rel="icon" type="image/png" href="img/favicon.png">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div id="cabecera">
        <img src="./img/favicon.png" alt="Logo Batman" class="logo-batman">
        <div class="titulo-site">ESCAPE ROOM BATMAN</div>
    </div>

    <div id="contenido"> <!-- pantalla de finalización con mensaje y botón -->

        <div class="imagen-placeholder">
            <img src="./img/favicon.png" alt="Imagen logo Batman">
        </div>

        <div id="final-contenido">

            <div class="mensaje-final">PROTOCOLO COMPLETADO</div>

            <div class="texto-intro">
                El Acertijo cae de rodillas. Por primera vez en su vida, no tiene palabras.<br><br>
                Solo te mira. Y en sus ojos hay algo que nunca esperabas ver: miedo.<br><br>
                <em>"Bien jugado, Batman. Bien... jugado."</em><br><br>
                Pausa larga.<br><br>
                <em>"Pero los dos sabemos que esto no termina aqui.
                Que nunca termina. Que sin mi... sin este juego...
                tu tampoco tienes razon de existir."</em><br><br>
                Se equivoca.<br>
                Pero una pequeña parte de ti sabe que tiene un poco de razon.
            </div>

            <a href="index.php" class="boton-iniciar">VOLVER AL INICIO</a>

        </div>

    </div>

    <audio id="sfx" src="audio/correcto.mp3" preload="auto"></audio>
    <script>document.addEventListener("DOMContentLoaded",function(){document.getElementById("sfx").play();});</script>

</body>
</html>
