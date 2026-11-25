<?php
declare(strict_types=1);
require_once("includes/inicio.php");
requerirLogin("checkout.php");
if($_SERVER['REQUEST_METHOD'] !== "POST") {
    exigirCsrf("catalogo.php");
    header("Location: catalogo.php");
    exit;
}

cerrarSesion();

session_id(session_create_id());
session_start();

guardarMensaje("info", "Has cerrado la sesion.");

header("Location: catalogo.php");
exit;
?>