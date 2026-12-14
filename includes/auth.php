<?php

function usuarioActual(): ?array {
    return $_SESSION["usuario"] ?? null;
}

function iniciarSesion(array $usuario): void {
    
    session_regenerate_id(true);
    renovarCsrf();
    $datos = [
        "id" => $usuario["id"],
        "nombre" => $usuario["nombre"],
        "email" => $usuario["email"],
        "rol" => $usuario["rol"]
    ];

    $_SESSION["usuario"] = $datos;
}

function cerrarSesion(): void{

    $_SESSION = [];

    $p = session_get_cookie_params();
    setcookie(session_name(), '', [
        'expires' => time() - 3000,
        'path' => $p['path'],
        'domain' => $p['domain'],
        'secure' => $p['secure'],
        'httponly' => $p['httponly'],
        'samesite' => $p['samesite'] ?? 'Lax'
    ]);

    session_destroy();
}

function requerirLogin(string $paginaActual): void{
    if(usuarioActual() === null){
        guardarMensaje('warning', 'Inicia sesion antes para continuar.');
        header('Location: login.php?volver='. urldecode($paginaActual));
        exit;
    }
}

function destinoSeguro(string $volver): string{

    return in_array($volver, PAGINAS_VOLVER, true) ? $volver : 'catalogo.php';
}

function requerirInvitado(): void{
    if(usuarioActual() !== null){
        header("Location: catalogo.php");
        exit;
    }
}
?>