<?php session_start(); session_destroy(); session_start(); ?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Escape Room Batman</title>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Rajdhani:wght@500;600;700&family=Share+Tech+Mono&display=swap" rel="stylesheet">
    <link rel="icon" type="image/svg+xml" href="favicon.svg">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div id="cabecera">
        <div class="titulo-site">ESCAPE ROOM BATMAN</div>
    </div>

    <div id="contenido">

        <div class="imagen-placeholder">
            <img src="./img/imgAcertijo.jpg" alt="Imagen del Acertijo"> 
        </div>

        <div class="texto-intro">
            Buenas noches, Batman.<br><br>
            No, no cierres esto. Ya sé que lo estás intentando. Ya sé que Alfred está detrás de ti
            diciéndote que desconectes el servidor. No lo hagas.<br><br>
            He pasado seis meses construyendo esto. Seis meses preparando cuatro preguntas.
            Solo cuatro. Para ti. Porque eres el único que merece jugar conmigo.<br><br>
            <strong>Las reglas son simples: respondes bien, Gotham sigue en pie.
            Fallas... y aprenderás lo que se siente cuando el más listo de la sala
            decide que ya está harto de fingir que pierde.</strong><br><br>
            El reloj ya corre, Batman. Siempre ha estado corriendo.
        </div>

        <a href="reto1.php" class="boton-iniciar">INICIAR</a>

    </div>

</body>
</html>
