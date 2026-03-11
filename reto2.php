<?php
// comprobar que el jugador completó el reto anterior
session_start();
if (!isset($_SESSION["reto1"])) { header("Location: reto1.php"); exit(); }
$error = isset($_SESSION["error_reto2"]) ? $_SESSION["error_reto2"] : "";
$sonido = isset($_SESSION["sonido_reto2"]) ? $_SESSION["sonido_reto2"] : "";
// limpiar mensajes antiguos
$_SESSION["error_reto2"] = "";
$_SESSION["sonido_reto2"] = "";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Escape Room Batman – Reto 2</title>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Rajdhani:wght@500;600;700&family=Share+Tech+Mono&display=swap" rel="stylesheet">
    <link rel="icon" type="image/png" href="img/favicon.png">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div id="cabecera">
        <img src="./img/favicon.png" alt="Logo Batman" class="logo-batman">
        <div class="titulo-site">ESCAPE ROOM BATMAN</div>
        <div class="estado">Reto 2 de 4</div>
    </div>

    <div id="barra-progreso">
        <span class="paso completado">1</span>
        <span class="paso activo">2</span>
        <span class="paso">3</span>
        <span class="paso">4</span>
    </div>

    <div id="contenido"> <!-- contenido del reto 2: imagen, acertijo y formulario -->

        <div class="imagen-placeholder">
            <img src="./img/imgBatman2.jpg" alt="Imagen de Batman reto 2">
        </div>

        <div id="acertijo-box">
            <p>
                "Sabes lo que me gusta de ti, Batman? Que nunca te rindes. Es tan... predecible. Tan patetico.<br><br>
                Hay un hombre que no nacio malo. El mundo lo rompio y el mundo pago el precio.
                Se pinta la carne de blanco como un cadaver que todavia camina.
                Su cabello es el color de la envidia y la bilis.
                Su sonrisa es lo ultimo que ven muchos antes de que todo se apague.<br><br>
                Yo lo admiro. Tu lo temes. El vive encadenado en un lugar que huele a locura y desinfectante.
                Un lugar con el nombre de una familia muerta."
            </p>
        </div>

        <?php if ($error != "") { ?>
            <div class="error-terminal"><?php echo htmlspecialchars($error); ?></div>
        <?php } ?>

        <form method="POST" action="proc/proc_reto2.php" id="form-reto2">

            <span class="pregunta-label">¿De quién hablo?</span>
            <?php /* Respuesta correcta: Joker */ ?>
            <div class="opciones-grid">
                <label class="opcion">
                    <input type="radio" name="respuesta1" value="penguin">
                    <span class="opcion-contenido"><span class="opcion-letra">A</span><span class="opcion-texto">Penguin</span></span>
                </label>
                <label class="opcion">
                    <input type="radio" name="respuesta1" value="joker">
                    <span class="opcion-contenido"><span class="opcion-letra">B</span><span class="opcion-texto">Joker</span></span>
                </label>
                <label class="opcion">
                    <input type="radio" name="respuesta1" value="bane">
                    <span class="opcion-contenido"><span class="opcion-letra">C</span><span class="opcion-texto">Bane</span></span>
                </label>
                <label class="opcion">
                    <input type="radio" name="respuesta1" value="riddler">
                    <span class="opcion-contenido"><span class="opcion-letra">D</span><span class="opcion-texto">Riddler</span></span>
                </label>
            </div>

            <span class="pregunta-label">¿Dónde lo encierran?</span>
            <?php /* Respuesta correcta: Arkham */ ?>
            <div class="tarjetas-grid">
                <label class="tarjeta">
                    <input type="radio" name="respuesta2" value="blackgate">
                    <span class="tarjeta-contenido">
                        <span class="tarjeta-icono">⛓</span>
                        <span class="tarjeta-nombre">Blackgate</span>
                        <span class="tarjeta-desc">Prisión de alta seguridad</span>
                    </span>
                </label>
                <label class="tarjeta">
                    <input type="radio" name="respuesta2" value="belle reve">
                    <span class="tarjeta-contenido">
                        <span class="tarjeta-icono">💀</span>
                        <span class="tarjeta-nombre">Belle Reve</span>
                        <span class="tarjeta-desc">Instalación federal</span>
                    </span>
                </label>
                <label class="tarjeta">
                    <input type="radio" name="respuesta2" value="arkham">
                    <span class="tarjeta-contenido">
                        <span class="tarjeta-icono">🧠</span>
                        <span class="tarjeta-nombre">Arkham</span>
                        <span class="tarjeta-desc">Asilo de locos</span>
                    </span>
                </label>
                <label class="tarjeta">
                    <input type="radio" name="respuesta2" value="ravencroft">
                    <span class="tarjeta-contenido">
                        <span class="tarjeta-icono">🏫</span>
                        <span class="tarjeta-nombre">Ravencroft</span>
                        <span class="tarjeta-desc">Instituto psiquiátrico</span>
                    </span>
                </label>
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
