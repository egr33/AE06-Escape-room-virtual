<?php
session_start();

$respuesta1 = strtolower(trim($_POST["respuesta1"] ?? ""));
$respuesta2 = strtolower(trim($_POST["respuesta2"] ?? ""));
$respuesta3 = strtolower(trim($_POST["respuesta3"] ?? ""));

// Normalizar respuesta2 (escritura libre)
$respuesta2_limpia = strtolower(trim($respuesta2));

if ($respuesta1 == "bruce wayne" && ($respuesta2_limpia == "alfred" || $respuesta2_limpia == "alfred pennyworth") && $respuesta3 == "robin") {

    $_SESSION["reto3"] = true;
    $_SESSION["sonido_reto4"] = "correcto";
    header("Location: ../reto4.php");

} else {

    $_SESSION["error_reto3"] = "Incorrecto. Pista: piensa en la familia secreta de Batman...";
    $_SESSION["sonido_reto3"] = "incorrecto";
    header("Location: ../reto3.php");

}

exit();
?>