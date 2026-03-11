<?php
session_start();

$respuesta1 = strtolower(trim($_POST["respuesta1"] ?? ""));
$respuesta2 = strtolower(trim($_POST["respuesta2"] ?? ""));

// Normalizar respuesta2 (escritura libre)
$respuesta2_limpia = strtolower(trim($respuesta2));

if ($respuesta1 == "batmovil" && ($respuesta2_limpia == "batcueva" || $respuesta2_limpia == "la batcueva" || $respuesta2_limpia == "bat cueva")) {

    $_SESSION["reto4"] = true;
    $_SESSION["sonido_final"] = "correcto";
    header("Location: ../final.php");

} else {

    $_SESSION["error_reto4"] = "Incorrecto. Pista: son los dos elementos mas iconicos de Batman, uno rueda y el otro es su hogar secreto...";
    $_SESSION["sonido_reto4"] = "incorrecto";
    header("Location: ../reto4.php");

}

exit();
?>