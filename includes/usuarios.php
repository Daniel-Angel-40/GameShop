<?php
declare(strict_types=1);

const ARCHIVO_USUARIOS = __DIR__ . '/../datos/usuarios.json';

function obtenerUsuarios(): array {

    if(!is_file(ARCHIVO_USUARIOS)) {
        return [];
    }

    $usuarios = json_decode((string) file_get_contents(ARCHIVO_USUARIOS), true);

    return is_array($usuarios) ? $usuarios : [];
}

function guardarUsuarios(array $usuarios): void {

    file_put_contents(
        ARCHIVO_USUARIOS,
        json_encode($usuarios, JSON_PRETTY_PRINT |
         JSON_UNESCAPED_UNICODE),
        LOCK_EX
    );
}

function buscarUsuarioPorEmail(string $email): ?array {
    $email = mb_strtolower(trim($email));

    $usuarios = obtenerUsuarios();

    foreach($usuarios as $usuario){
        if($usuario["email"] === $email){
            return $usuario;
        }
    }
    return null;
}

function crearUsuario(string $nombre, string $email, string $password): array {

    $usuarios = obtenerUsuarios();

    if(empty($usuarios)){
        $id = 1;
    } else {
    $id = max(array_column($usuarios, "id")) + 1;
    }
    $usuario = [
        "id" => $id,
        "nombre" => $nombre,
        "email" => mb_strtolower($email),
        "password" => password_hash($password, PASSWORD_DEFAULT),
        "creado" => date('Y-m-d H:i:s')
    ];

    $usuarios[] = $usuario;
    guardarUsuarios($usuarios);

    return $usuario;
}
?>