<?php
session_start();

$respuesta1 = strtolower(trim($_POST["respuesta1"] ?? ""));
$respuesta2 = strtolower(trim($_POST["respuesta2"] ?? ""));
$respuesta3 = strtolower(trim($_POST["respuesta3"] ?? ""));

if ($respuesta1 == "murcielago" && $respuesta2 == "noche" && $respuesta3 == "gotham") {

    $_SESSION["reto1"] = true;
    $_SESSION["sonido_reto2"] = "correcto";
    header("Location: ../reto2.php");

} else {

    $_SESSION["error_reto1"] = "Incorrecto. Pista: piensa en lo que mas teme la oscuridad...";
    $_SESSION["sonido_reto1"] = "incorrecto";
    header("Location: ../reto1.php");

}

exit();
?>