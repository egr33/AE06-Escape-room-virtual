<?php
session_start();

$respuesta1 = strtolower(trim($_POST["respuesta1"] ?? ""));
$respuesta2 = strtolower(trim($_POST["respuesta2"] ?? ""));

if ($respuesta1 == "joker" && $respuesta2 == "arkham") {

    $_SESSION["reto2"] = true;
    $_SESSION["sonido_reto3"] = "correcto";
    header("Location: ../reto3.php");

} else {

    $_SESSION["error_reto2"] = "Incorrecto. Pista: es el villano mas conocido de Batman y vive en un lugar muy especial...";
    $_SESSION["sonido_reto2"] = "incorrecto";
    header("Location: ../reto2.php");

}

exit();
?>
