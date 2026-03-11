<?php
// inicio de sesión limpio al cargar la página principal
session_start(); session_destroy(); session_start(); ?>


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Escape Room Batman</title>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Rajdhani:wght@500;600;700&family=Share+Tech+Mono&display=swap" rel="stylesheet">
    <link rel="icon" type="image/png" href="img/favicon.png">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div id="cabecera">
        <img src="./img/favicon.png" alt="Logo Batman" class="logo-batman">
        <div class="titulo-site">ESCAPE ROOM BATMAN</div>
    </div>

    <div id="contenido">

        <div class="imagen-placeholder">
            <div id="carouselExampleIndicators" class="carousel slide">
                <div class="carousel-indicators">
                    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1" aria-label="Slide 2"></button>
                    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2" aria-label="Slide 3"></button>
                    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="3" aria-label="Slide 4"></button>
                    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="4" aria-label="Slide 5"></button>
                </div>
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <img src="./img/imgAcertijo.jpg" class="d-block w-100" alt="El Acertijo">
                    </div>
                    <div class="carousel-item">
                        <img src="./img/imgBatman1.jpg" class="d-block w-100" alt="Imagen de Batman reto 1">
                    </div>
                    <div class="carousel-item">
                        <img src="./img/imgBatman2.jpg" class="d-block w-100" alt="Imagen de Batman reto 2">
                    </div>
                    <div class="carousel-item">
                        <img src="./img/imgBatman3.jpg" class="d-block w-100" alt="Imagen de Batman reto 3">
                    </div>
                    <div class="carousel-item">
                        <img src="./img/imgBatman4.jpg" class="d-block w-100" alt="Imagen de Batman reto 4">
                    </div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>