<?php
session_start();

$respuesta1 = strtolower(trim($_POST["respuesta1"]));
$respuesta2 = strtolower(trim($_POST["respuesta2"]));
$respuesta3 = strtolower(trim($_POST["respuesta3"]));

if ($respuesta1 == "bruce wayne" && $respuesta2 == "alfred" && $respuesta3 == "robin") {

    $_SESSION["reto3"] = true;
    header("Location: ../reto4.php");

} else {

    $_SESSION["error_reto3"] = "Incorrecto. Pista: piensa en la familia secreta de Batman...";
    header("Location: ../reto3.php");

}

exit();
?>
