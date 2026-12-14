<?php
declare(strict_types=1);

function buscarUsuarioPorEmail(string $email): ?array {
    
    $stmt = db()->prepare(
        'SELECT id, nombre, email, password, rol FROM usuarios WHERE email = :email'
    );
    $stmt->execute([':email' => mb_strtolower(trim($email))]);
    $usuario = $stmt->fetch();

    return $usuario === false ? null : $usuario;
}

function crearUsuario(string $nombre, string $email, string $password): array {

    $usuario = [
        'nombre' => trim($nombre),
        'email' => mb_strtolower(trim($email)),
        'password' => password_hash($password, PASSWORD_DEFAULT),
        'rol' => 'cliente'
    ];

    $stmt = db()->prepare(
        'INSERT INTO usuarios (nombre, email, password, rol) VALUES (:nombre, :email, :password, :rol)'
    );

    $stmt->execute([
        ':nombre' => $usuario['nombre'],
        ':email' => $usuario['email'],
        ':password' => $usuario['password'],
        ':rol' => $usuario['rol']
    ]);

    $usuario['id'] = (int) db()->lastInsertId();

    return $usuario;
}

function validarRegistro(string $nombre, string $email, string $password, string $password2): array {

    $errores = [];

    if(strlen($nombre) < 2 || strlen($nombre) > 50){

        $errores["nombre"] = "El nombre debe tener entre 2 y 50
        caracteres.";
    }

    $email = trim($email);

    if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $errores["email"] = "Escribe un email válido.";
    }

    if(buscarUsuarioPorEmail($email) !== null){
        $errores["email"] = "Ya existe una cuenta con ese email.";
    }

    if(strlen($password) < 8){
        $errores["password"] = "La contraseña debe tener al menos
        8 caracteres.";
    }

    if(strlen($password) > 72){
        $errores["password"] = "La contraseña no puede superar los
        72 caracteres.";
    }

    if(!preg_match('/^(?=.*[A-Za-z])(?=.*\d).+$/', $password)){
        $errores["password"] = "La contraseña debe tener al menos
        una letra y un número.";
    }

    if($password !== $password2){
        $errores["password2"] = "Las contraseñas no coinciden.";
    }

    return $errores;
}

function actualizarHash(array $usuario, string $passwordUsuario): void{

    $stmt = db()->prepare(
        'UPDATE usuarios SET password = :password WHERE id = :id'
    );

    $stmt->execute([
        ':password' => password_hash($passwordUsuario, PASSWORD_DEFAULT),
        ':id' => $usuario['id']
    ]);
}

/*
function cambiarNombre($usuario, $nombreNuevo): bool{

    $nombreNuevo = trim($nombreNuevo);

    if(strlen($nombreNuevo) < 2 || strlen($nombreNuevo) > 50){
        return false;
    }

    $datos = json_decode(file_get_contents(ARCHIVO_USUARIOS), true) ?: [];

    if(strlen($nombreNuevo) > 2 && strlen($nombreNuevo) < 50){
        foreach($datos as &$u){
            if($u["email"] === $usuario["email"]){
                $u["nombre"] = $nombreNuevo;
                break;
            }
        }
    }
    unset($u);

    file_put_contents(ARCHIVO_USUARIOS, json_encode($datos, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);
    return true;
}

function cambiarContrasenya($usuario, $oldPassword, $newPassword): bool {

    if(strlen($newPassword) < 8){
        return false;
    }

    if(strlen($newPassword) > 72){
        return false;
    }

    if(!preg_match('/^(?=.*[A-Za-z])(?=.*\d).+$/', $newPassword)){
        return false;
    }

    $datos = json_decode(file_get_contents(ARCHIVO_USUARIOS), true) ?: [];
    $cambiada = false;

    foreach($datos as &$u){
        if($u["email"] === $usuario["email"]){

            if(!password_verify($oldPassword, $u["password"])){
                break;
            }
            $u["password"] = password_hash($newPassword, PASSWORD_DEFAULT);
            $cambiada = true;
            break;
        }
    }
    unset($u);

    if(!$cambiada){
        return false;
    }

    file_put_contents(
        ARCHIVO_USUARIOS,
        json_encode($datos, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
        LOCK_EX
    );
    return true;
}
*/
?>