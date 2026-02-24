<?php
session_start();
if (!isset($_SESSION["reto3"])) { header("Location: reto3.php"); exit(); }
$error = isset($_SESSION["error_reto4"]) ? $_SESSION["error_reto4"] : "";
$_SESSION["error_reto4"] = "";
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Escape Room Batman – Reto Final</title>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Rajdhani:wght@500;600;700&family=Share+Tech+Mono&display=swap" rel="stylesheet">
    <link rel="icon" type="image/svg+xml" href="favicon.svg">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div id="cabecera">
        <div class="titulo-site">ESCAPE ROOM BATMAN</div>
        <div class="estado">Reto 4 de 4</div>
    </div>

    <div id="barra-progreso">
        <span class="paso completado">1</span>
        <span class="paso completado">2</span>
        <span class="paso completado">3</span>
        <span class="paso activo">4</span>
    </div>

    <div id="contenido">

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

        <form method="POST" action="proc/proc_reto4.php">

            <span class="pregunta-label">¿Cómo se llama la bestia de metal?</span>
            <div class="opciones-grid">
                <label class="opcion">
                    <input type="radio" name="respuesta1" value="batwing">
                    <div class="opcion-contenido">
                        <span class="opcion-letra">A</span>
                        <span class="opcion-texto">Batwing</span>
                    </div>
                </label>
                <label class="opcion">
                    <input type="radio" name="respuesta1" value="batmovil">
                    <div class="opcion-contenido">
                        <span class="opcion-letra">B</span>
                        <span class="opcion-texto">Batmóvil</span>
                    </div>
                </label>
                <label class="opcion">
                    <input type="radio" name="respuesta1" value="tumbler">
                    <div class="opcion-contenido">
                        <span class="opcion-letra">C</span>
                        <span class="opcion-texto">Tumbler</span>
                    </div>
                </label>
                <label class="opcion">
                    <input type="radio" name="respuesta1" value="batbike">
                    <div class="opcion-contenido">
                        <span class="opcion-letra">D</span>
                        <span class="opcion-texto">Batbike</span>
                    </div>
                </label>
            </div>

            <span class="pregunta-label">¿Cómo se llama el nido secreto?</span>
            <div class="opciones-grid">
                <label class="opcion">
                    <input type="radio" name="respuesta2" value="batcueva">
                    <div class="opcion-contenido">
                        <span class="opcion-letra">A</span>
                        <span class="opcion-texto">Batcueva</span>
                    </div>
                </label>
                <label class="opcion">
                    <input type="radio" name="respuesta2" value="mansion">
                    <div class="opcion-contenido">
                        <span class="opcion-letra">B</span>
                        <span class="opcion-texto">Mansión Wayne</span>
                    </div>
                </label>
                <label class="opcion">
                    <input type="radio" name="respuesta2" value="torre">
                    <div class="opcion-contenido">
                        <span class="opcion-letra">C</span>
                        <span class="opcion-texto">Torre de los Héroes</span>
                    </div>
                </label>
                <label class="opcion">
                    <input type="radio" name="respuesta2" value="fortaleza">
                    <div class="opcion-contenido">
                        <span class="opcion-letra">D</span>
                        <span class="opcion-texto">Fortaleza de la Soledad</span>
                    </div>
                </label>
            </div>

            <button type="submit" class="boton-enviar">ENVIAR RESPUESTA FINAL</button>

        </form>

    </div>

</body>
</html>
