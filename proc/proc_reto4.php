<?php
session_start();

$respuesta1 = strtolower(trim($_POST["respuesta1"]));
$respuesta2 = strtolower(trim($_POST["respuesta2"]));

if ($respuesta1 == "batmovil" && $respuesta2 == "batcueva") {

    $_SESSION["reto4"] = true;
    header("Location: ../final.php");

} else {

    $_SESSION["error_reto4"] = "Incorrecto. Pista: son los dos elementos mas iconicos de Batman, uno rueda y el otro es su hogar secreto...";
    header("Location: ../reto4.php");

}

exit();
?>
