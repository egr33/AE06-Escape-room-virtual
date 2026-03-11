<?php
// sólo permitir ver el reto final tras completar el anterior
session_start();
if (!isset($_SESSION["reto3"])) { header("Location: reto3.php"); exit(); }
$error = isset($_SESSION["error_reto4"]) ? $_SESSION["error_reto4"] : "";
$sonido = isset($_SESSION["sonido_reto4"]) ? $_SESSION["sonido_reto4"] : "";
// limpiar mensajes
$_SESSION["error_reto4"] = "";
$_SESSION["sonido_reto4"] = "";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Escape Room Batman – Reto Final</title>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Rajdhani:wght@500;600;700&family=Share+Tech+Mono&display=swap" rel="stylesheet">
    <link rel="icon" type="image/png" href="img/favicon.png">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div id="cabecera">
        <img src="./img/favicon.png" alt="Logo Batman" class="logo-batman">
        <div class="titulo-site">ESCAPE ROOM BATMAN</div>
        <div class="estado">Reto 4 de 4</div>
    </div>

    <div id="barra-progreso">
        <span class="paso completado">1</span>
        <span class="paso completado">2</span>
        <span class="paso completado">3</span>
        <span class="paso activo">4</span>
    </div>

    <div id="contenido"> <!-- contenido del reto 4: imagen, acertijo y formulario final -->

        <div class="imagen-placeholder">
            <img src="./img/imgBatman4.jpg" alt="Imagen de Batman reto 4">
        </div>

        <div id="acertijo-box">
            <p>
                "Ya casi terminamos, Batman. Y cuando terminemos... yo gano de todas formas.<br><br>
                Porque si fallas, Gotham arde. Y si aciertas... demostraras que te conozco
                mejor que tu mismo. Y eso me hace feliz de una forma que no puedo describir con palabras decentes.<br><br>
                Ultimo acertijo:<br><br>
                Tienes una bestia de metal que ruge y no necesita alas para devorar el asfalto.
                La sacas cuando la noche esta mas muerta. No es un coche. Es una extension de tu ira.<br><br>
                Y tienes un agujero en la tierra. Un nido. Un lugar donde guardas tus juguetes y tus secretos
                y donde nadie, nadie excepto yo, sabe que existes.<br><br>
                Dime como se llaman. Y reza para acertar."
            </p>
        </div>

        <?php if ($error != "") { ?>
            <div class="error-terminal"><?php echo htmlspecialchars($error); ?></div>
        <?php } ?>

        <form method="POST" action="proc/proc_reto4.php" id="form-reto4">

            <span class="pregunta-label">¿Cómo se llama la bestia de metal?</span>
            <?php /* Respuesta correcta: Batmóvil */ ?>
            <div class="opciones-grid">
                <label class="opcion">
                    <input type="radio" name="respuesta1" value="batwing">
                    <span class="opcion-contenido"><span class="opcion-letra">A</span><span class="opcion-texto">Batwing</span></span>
                </label>
                <label class="opcion">
                    <input type="radio" name="respuesta1" value="batmovil">
                    <span class="opcion-contenido"><span class="opcion-letra">B</span><span class="opcion-texto">Batmóvil</span></span>
                </label>
                <label class="opcion">
                    <input type="radio" name="respuesta1" value="tumbler">
                    <span class="opcion-contenido"><span class="opcion-letra">C</span><span class="opcion-texto">Tumbler</span></span>
                </label>
                <label class="opcion">
                    <input type="radio" name="respuesta1" value="batbike">
                    <span class="opcion-contenido"><span class="opcion-letra">D</span><span class="opcion-texto">Batbike</span></span>
                </label>
            </div>

            <span class="pregunta-label">¿Cómo se llama el nido secreto?</span>
            <?php /* Respuesta correcta: Batcueva */ ?>
            <div class="input-texto-wrapper">
                <input type="text" name="respuesta2" class="input-texto" placeholder="Escribe el nombre aquí..." autocomplete="off" spellcheck="false">
                <span class="input-cursor">_</span>
            </div>

            <button type="submit" class="boton-enviar">ENVIAR RESPUESTA FINAL</button>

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
