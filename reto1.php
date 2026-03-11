<?php
// arrancar sesión y leer mensajes anteriores (error y sonido)
session_start();
$error = isset($_SESSION["error_reto1"]) ? $_SESSION["error_reto1"] : "";
$sonido = isset($_SESSION["sonido_reto1"]) ? $_SESSION["sonido_reto1"] : "";
// borrar mensajes para evitar que reaparezcan en la siguiente carga
$_SESSION["error_reto1"] = "";
$_SESSION["sonido_reto1"] = "";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Escape Room Batman – Reto 1</title>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Rajdhani:wght@500;600;700&family=Share+Tech+Mono&display=swap" rel="stylesheet">
    <link rel="icon" type="image/png" href="img/favicon.png">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div id="cabecera">
        <img src="./img/favicon.png" alt="Logo Batman" class="logo-batman">
        <div class="titulo-site">ESCAPE ROOM BATMAN</div>
        <div class="estado">Reto 1 de 4</div>
    </div>

    <div id="barra-progreso">
        <span class="paso activo">1</span>
        <span class="paso">2</span>
        <span class="paso">3</span>
        <span class="paso">4</span>
    </div>

    <div id="contenido"> <!-- contenido del reto 1: imagen, acertijo y formulario -->

        <div class="imagen-placeholder">
            <img src="./img/imgBatman1.jpg" alt="Imagen de Batman reto 1">
        </div>

        <div id="acertijo-box">
            <p>
                "Cuantos cadaveres hacen falta para construir un heroe, Batman? Uno. Solo uno. El tuyo.<br><br>
                Pero antes de que todo acabe... respondeme esto:<br><br>
                Que criatura vive entre huesos y podredumbre, bebe el panico de los hombres
                como si fuera vino y llama hogar a la oscuridad mas absoluta?
                Cuando sale a cazar, el sol ya ha huido de miedo.
                Y siempre elige la ciudad mas corrompida, la mas enferma, la mas... mia."
            </p>
        </div>

        <?php if ($error != "") { ?>
            <div class="error-terminal"><?php echo htmlspecialchars($error); ?></div>
        <?php } ?>

        <form method="POST" action="proc/proc_reto1.php" id="form-reto1">

            <span class="pregunta-label">¿Qué criatura soy?</span>
            <?php /* Respuesta correcta: Murciélago */ ?>
            <div class="opciones-grid">
                <label class="opcion">
                    <input type="radio" name="respuesta1" value="aguila">
                    <span class="opcion-contenido"><span class="opcion-letra">A</span><span class="opcion-texto">Águila</span></span>
                </label>
                <label class="opcion">
                    <input type="radio" name="respuesta1" value="dragon">
                    <span class="opcion-contenido"><span class="opcion-letra">B</span><span class="opcion-texto">Dragón</span></span>
                </label>
                <label class="opcion">
                    <input type="radio" name="respuesta1" value="murcielago">
                    <span class="opcion-contenido"><span class="opcion-letra">C</span><span class="opcion-texto">Murciélago</span></span>
                </label>
                <label class="opcion">
                    <input type="radio" name="respuesta1" value="fantasma">
                    <span class="opcion-contenido"><span class="opcion-letra">D</span><span class="opcion-texto">Fantasma</span></span>
                </label>
            </div>

            <span class="pregunta-label">¿Sale a cazar de noche?</span>
            <?php /* Respuesta correcta: Verdadero */ ?>
            <div class="opciones-grid opciones-grid--dos">
                <label class="opcion opcion--vf">
                    <input type="radio" name="respuesta2" value="noche">
                    <span class="opcion-contenido opcion-contenido--vf opcion-contenido--verdadero">
                        <span class="vf-icono">✅</span>
                        <span class="opcion-texto">Verdadero</span>
                    </span>
                </label>
                <label class="opcion opcion--vf">
                    <input type="radio" name="respuesta2" value="dia">
                    <span class="opcion-contenido opcion-contenido--vf opcion-contenido--falso">
                        <span class="vf-icono">❌</span>
                        <span class="opcion-texto">Falso</span>
                    </span>
                </label>
            </div>

            <span class="pregunta-label">¿En qué ciudad vive?</span>
            <?php /* Respuesta correcta: Gotham */ ?>
            <div class="select-wrapper">
                <select name="respuesta3" class="select-custom">
                    <option value="">-- Elige la ciudad --</option>
                    <option value="metropolis">Metrópolis</option>
                    <option value="nueva york">Nueva York</option>
                    <option value="central city">Central City</option>
                    <option value="gotham">Gotham</option>
                </select>
                <span class="select-arrow">▼</span>
            </div>

            <button type="submit" class="boton-enviar">ENVIAR RESPUESTA</button>

        </form>

        <script src="validacion.js"></script>
        <?php if ($sonido == "incorrecto"): ?>
        <audio id="sfx" src="audio/incorrecto.mp3" preload="auto"></audio>
        <script>document.addEventListener("DOMContentLoaded",function(){document.getElementById("sfx").play();});</script>
        <?php elseif ($sonido == "correcto"): ?>
        <audio id="sfx" src="audio/correcto.mp3" preload="auto"></audio>
        <script>document.addEventListener("DOMContentLoaded",function(){document.getElementById("sfx").play();});</script>
        <?php endif; ?>

    </div>
</body>
</html>