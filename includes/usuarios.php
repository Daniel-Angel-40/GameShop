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
    
}
?>