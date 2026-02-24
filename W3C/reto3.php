<?php
session_start();
if (!isset($_SESSION["reto2"])) { header("Location: reto2.php"); exit(); }
$error = isset($_SESSION["error_reto3"]) ? $_SESSION["error_reto3"] : "";
$_SESSION["error_reto3"] = "";
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Escape Room Batman – Reto 3</title>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Rajdhani:wght@500;600;700&family=Share+Tech+Mono&display=swap" rel="stylesheet">
    <link rel="icon" type="image/svg+xml" href="favicon.svg">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div id="cabecera">
        <div class="titulo-site">ESCAPE ROOM BATMAN</div>
        <div class="estado">Reto 3 de 4</div>
    </div>

    <div id="barra-progreso">
        <span class="paso completado">1</span>
        <span class="paso completado">2</span>
        <span class="paso activo">3</span>
        <span class="paso">4</span>
    </div>

    <div id="contenido">

        <div class="imagen-placeholder">
            <img src="./img/imgBatman3.jpg" alt="Imagen de Batman reto 3">
        </div>

        <div id="acertijo-box">
            <p>
                "Sabes lo que es una mascara, Batman? Una mentira con estilo.<br><br>
                Tu llevas una. Yo llevo otra. La diferencia es que la mia es mas honesta.<br><br>
                Detras de tu mascara hay un nino rico con traumas de infancia.
                Un hombre que finge ser dos cosas a la vez y no es ninguna del todo.
                Alguien le sirve el te y le limpia la sangre de la ropa sin preguntar nada.
                Y hay un crio que sigues poniendo en peligro porque en el fondo...
                en el fondo eres tan egoista como yo.<br><br>
                Dime quien eres de verdad. Dime quien te sirve. Y dime a quien arrastras contigo a la oscuridad."
            </p>
        </div>

        <?php if ($error != "") { ?>
            <div class="error-terminal"><?php echo htmlspecialchars($error); ?></div>
        <?php } ?>

        <form method="POST" action="proc/proc_reto3.php">

            <span class="pregunta-label">¿Quién se esconde detrás de la máscara?</span>
            <div class="opciones-grid">
                <label class="opcion">
                    <input type="radio" name="respuesta1" value="clark kent">
                    <div class="opcion-contenido">
                        <span class="opcion-letra">A</span>
                        <span class="opcion-texto">Clark Kent</span>
                    </div>
                </label>
                <label class="opcion">
                    <input type="radio" name="respuesta1" value="tony stark">
                    <div class="opcion-contenido">
                        <span class="opcion-letra">B</span>
                        <span class="opcion-texto">Tony Stark</span>
                    </div>
                </label>
                <label class="opcion">
                    <input type="radio" name="respuesta1" value="peter parker">
                    <div class="opcion-contenido">
                        <span class="opcion-letra">C</span>
                        <span class="opcion-texto">Peter Parker</span>
                    </div>
                </label>
                <label class="opcion">
                    <input type="radio" name="respuesta1" value="bruce wayne">
                    <div class="opcion-contenido">
                        <span class="opcion-letra">D</span>
                        <span class="opcion-texto">Bruce Wayne</span>
                    </div>
                </label>
            </div>

            <span class="pregunta-label">¿Quién le limpia la sangre de la ropa?</span>
            <div class="opciones-grid">
                <label class="opcion">
                    <input type="radio" name="respuesta2" value="alfred">
                    <div class="opcion-contenido">
                        <span class="opcion-letra">A</span>
                        <span class="opcion-texto">Alfred</span>
                    </div>
                </label>
                <label class="opcion">
                    <input type="radio" name="respuesta2" value="james">
                    <div class="opcion-contenido">
                        <span class="opcion-letra">B</span>
                        <span class="opcion-texto">James</span>
                    </div>
                </label>
                <label class="opcion">
                    <input type="radio" name="respuesta2" value="harold">
                    <div class="opcion-contenido">
                        <span class="opcion-letra">C</span>
                        <span class="opcion-texto">Harold</span>
                    </div>
                </label>
                <label class="opcion">
                    <input type="radio" name="respuesta2" value="thomas">
                    <div class="opcion-contenido">
                        <span class="opcion-letra">D</span>
                        <span class="opcion-texto">Thomas</span>
                    </div>
                </label>
            </div>

            <span class="pregunta-label">¿A quién arrastra a la oscuridad?</span>
            <div class="opciones-grid">
                <label class="opcion">
                    <input type="radio" name="respuesta3" value="flash">
                    <div class="opcion-contenido">
                        <span class="opcion-letra">A</span>
                        <span class="opcion-texto">Flash</span>
                    </div>
                </label>
                <label class="opcion">
                    <input type="radio" name="respuesta3" value="aquaman">
                    <div class="opcion-contenido">
                        <span class="opcion-letra">B</span>
                        <span class="opcion-texto">Aquaman</span>
                    </div>
                </label>
                <label class="opcion">
                    <input type="radio" name="respuesta3" value="robin">
                    <div class="opcion-contenido">
                        <span class="opcion-letra">C</span>
                        <span class="opcion-texto">Robin</span>
                    </div>
                </label>
                <label class="opcion">
                    <input type="radio" name="respuesta3" value="nightwing">
                    <div class="opcion-contenido">
                        <span class="opcion-letra">D</span>
                        <span class="opcion-texto">Nightwing</span>
                    </div>
                </label>
            </div>

            <button type="submit" class="boton-enviar">ENVIAR RESPUESTA</button>

        </form>

    </div>

</body>
</html>
