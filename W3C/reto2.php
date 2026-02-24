<?php
session_start();
if (!isset($_SESSION["reto1"])) { header("Location: reto1.php"); exit(); }
$error = isset($_SESSION["error_reto2"]) ? $_SESSION["error_reto2"] : "";
$_SESSION["error_reto2"] = "";
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Escape Room Batman – Reto 2</title>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Rajdhani:wght@500;600;700&family=Share+Tech+Mono&display=swap" rel="stylesheet">
    <link rel="icon" type="image/svg+xml" href="favicon.svg">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div id="cabecera">
        <div class="titulo-site">ESCAPE ROOM BATMAN</div>
        <div class="estado">Reto 2 de 4</div>
    </div>

    <div id="barra-progreso">
        <span class="paso completado">1</span>
        <span class="paso activo">2</span>
        <span class="paso">3</span>
        <span class="paso">4</span>
    </div>

    <div id="contenido">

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

        <form method="POST" action="proc/proc_reto2.php">

            <span class="pregunta-label">¿De quién hablo?</span>
            <div class="opciones-grid">
                <label class="opcion">
                    <input type="radio" name="respuesta1" value="penguin">
                    <div class="opcion-contenido">
                        <span class="opcion-letra">A</span>
                        <span class="opcion-texto">Penguin</span>
                    </div>
                </label>
                <label class="opcion">
                    <input type="radio" name="respuesta1" value="joker">
                    <div class="opcion-contenido">
                        <span class="opcion-letra">B</span>
                        <span class="opcion-texto">Joker</span>
                    </div>
                </label>
                <label class="opcion">
                    <input type="radio" name="respuesta1" value="bane">
                    <div class="opcion-contenido">
                        <span class="opcion-letra">C</span>
                        <span class="opcion-texto">Bane</span>
                    </div>
                </label>
                <label class="opcion">
                    <input type="radio" name="respuesta1" value="riddler">
                    <div class="opcion-contenido">
                        <span class="opcion-letra">D</span>
                        <span class="opcion-texto">Riddler</span>
                    </div>
                </label>
            </div>

            <span class="pregunta-label">¿Dónde lo encierran?</span>
            <div class="opciones-grid">
                <label class="opcion">
                    <input type="radio" name="respuesta2" value="blackgate">
                    <div class="opcion-contenido">
                        <span class="opcion-letra">A</span>
                        <span class="opcion-texto">Blackgate</span>
                    </div>
                </label>
                <label class="opcion">
                    <input type="radio" name="respuesta2" value="belle reve">
                    <div class="opcion-contenido">
                        <span class="opcion-letra">B</span>
                        <span class="opcion-texto">Belle Reve</span>
                    </div>
                </label>
                <label class="opcion">
                    <input type="radio" name="respuesta2" value="arkham">
                    <div class="opcion-contenido">
                        <span class="opcion-letra">C</span>
                        <span class="opcion-texto">Arkham</span>
                    </div>
                </label>
                <label class="opcion">
                    <input type="radio" name="respuesta2" value="ravencroft">
                    <div class="opcion-contenido">
                        <span class="opcion-letra">D</span>
                        <span class="opcion-texto">Ravencroft</span>
                    </div>
                </label>
            </div>

            <button type="submit" class="boton-enviar">ENVIAR RESPUESTA</button>

        </form>

    </div>

</body>
</html>
