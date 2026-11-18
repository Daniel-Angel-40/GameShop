<?php

function usuarioActual(): ?array {
    return $_SESSION["usuario"] ?? null;
}

function iniciarSesion(array $usuario): void {
    
    session_regenerate_id(true);

    $datos = [
        "id" => $usuario["id"],
        "nombre" => $usuario["nombre"],
        "email" => $usuario["email"]
    ];

    $_SESSION["usuario"] = $datos;
}
?>