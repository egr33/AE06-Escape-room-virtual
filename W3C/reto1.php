<?php
session_start();
$error = isset($_SESSION["error_reto1"]) ? $_SESSION["error_reto1"] : "";
$_SESSION["error_reto1"] = "";
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Escape Room Batman – Reto 1</title>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Rajdhani:wght@500;600;700&family=Share+Tech+Mono&display=swap" rel="stylesheet">
    <link rel="icon" type="image/svg+xml" href="favicon.svg">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div id="cabecera">
        <div class="titulo-site">ESCAPE ROOM BATMAN</div>
        <div class="estado">Reto 1 de 4</div>
    </div>

    <div id="barra-progreso">
        <span class="paso activo">1</span>
        <span class="paso">2</span>
        <span class="paso">3</span>
        <span class="paso">4</span>
    </div>

    <div id="contenido">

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

        <form method="POST" action="proc/proc_reto1.php">

            <span class="pregunta-label">¿Qué criatura soy?</span>
            <div class="opciones-grid">
                <label class="opcion">
                    <input type="radio" name="respuesta1" value="aguila">
                    <div class="opcion-contenido">
                        <span class="opcion-letra">A</span>
                        <span class="opcion-texto">Águila</span>
                    </div>
                </label>
                <label class="opcion">
                    <input type="radio" name="respuesta1" value="dragon">
                    <div class="opcion-contenido">
                        <span class="opcion-letra">B</span>
                        <span class="opcion-texto">Dragón</span>
                    </div>
                </label>
                <label class="opcion">
                    <input type="radio" name="respuesta1" value="murcielago">
                    <div class="opcion-contenido">
                        <span class="opcion-letra">C</span>
                        <span class="opcion-texto">Murciélago</span>
                    </div>
                </label>
                <label class="opcion">
                    <input type="radio" name="respuesta1" value="fantasma">
                    <div class="opcion-contenido">
                        <span class="opcion-letra">D</span>
                        <span class="opcion-texto">Fantasma</span>
                    </div>
                </label>
            </div>

            <span class="pregunta-label">¿Cuándo sale a cazar?</span>
            <div class="opciones-grid">
                <label class="opcion">
                    <input type="radio" name="respuesta2" value="dia">
                    <div class="opcion-contenido">
                        <span class="opcion-letra">A</span>
                        <span class="opcion-texto">De día</span>
                    </div>
                </label>
                <label class="opcion">
                    <input type="radio" name="respuesta2" value="noche">
                    <div class="opcion-contenido">
                        <span class="opcion-letra">B</span>
                        <span class="opcion-texto">De noche</span>
                    </div>
                </label>
                <label class="opcion">
                    <input type="radio" name="respuesta2" value="tarde">
                    <div class="opcion-contenido">
                        <span class="opcion-letra">C</span>
                        <span class="opcion-texto">Al atardecer</span>
                    </div>
                </label>
                <label class="opcion">
                    <input type="radio" name="respuesta2" value="siempre">
                    <div class="opcion-contenido">
                        <span class="opcion-letra">D</span>
                        <span class="opcion-texto">Siempre</span>
                    </div>
                </label>
            </div>

            <span class="pregunta-label">¿En qué ciudad vive?</span>
            <div class="opciones-grid">
                <label class="opcion">
                    <input type="radio" name="respuesta3" value="metropolis">
                    <div class="opcion-contenido">
                        <span class="opcion-letra">A</span>
                        <span class="opcion-texto">Metrópolis</span>
                    </div>
                </label>
                <label class="opcion">
                    <input type="radio" name="respuesta3" value="nueva york">
                    <div class="opcion-contenido">
                        <span class="opcion-letra">B</span>
                        <span class="opcion-texto">Nueva York</span>
                    </div>
                </label>
                <label class="opcion">
                    <input type="radio" name="respuesta3" value="central city">
                    <div class="opcion-contenido">
                        <span class="opcion-letra">C</span>
                        <span class="opcion-texto">Central City</span>
                    </div>
                </label>
                <label class="opcion">
                    <input type="radio" name="respuesta3" value="gotham">
                    <div class="opcion-contenido">
                        <span class="opcion-letra">D</span>
                        <span class="opcion-texto">Gotham</span>
                    </div>
                </label>
            </div>

            <button type="submit" class="boton-enviar">ENVIAR RESPUESTA</button>

        </form>

    </div>

</body>
</html>
