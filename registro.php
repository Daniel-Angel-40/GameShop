<?php
declare(strict_types=1);
require_once("includes/inicio.php");
requerirInvitado();
$errores = [];

$datos = ["nombre" => "", "email" => ""];

if($_SERVER["REQUEST_METHOD"] === "POST"){
    exigirCsrf("registro.php");
    $datos["nombre"] = trim((string) ($_POST["nombre"] ?? ""));
    $datos["email"] = trim((string) ($_POST["email"] ?? ""));
    $password = (string) ($_POST["password"] ?? "");
    $password2 = (string) ($_POST["password2"] ?? "");

    $errores = validarRegistro($datos["nombre"], $datos["email"], $password, $password2);

    if (empty($errores)) {
        
        crearUsuario($datos["nombre"], $datos["email"], $password);
        $_SESSION["exito"] = "¡Usuario creado con exito!";
        header("Location: login.php");
        exit;
    }   
}

$titulo = "Crear cuenta";
require_once("includes/header.php");
?>

    
<form action="registro.php" method="post">
    <?= campoCsrf() ?>
    <div class="mb-3">
        <label for="nombre" class="form-label">Nombre</label>
        <input
            type="text"
            class="form-control <?= isset($errores['nombre']) ? 'is-invalid' : '' ?>"
            name="nombre"
            id="nombre"
            value="<?= htmlspecialchars($datos['nombre']) ?>"
            aria-describedby="nameHelpId"
            placeholder="Nombre"
        />
        <small id="nameHelpId" class="form-text text-body-secondary"
            >Introduce tu nombre</small
        >
        <?php if (isset($errores['nombre'])): ?>
            <div class="invalid-feedback"><?= htmlspecialchars($errores['nombre']) ?></div>
        <?php endif; ?>
    </div>
    <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input
            type="email"
            class="form-control <?= isset($errores['email']) ? 'is-invalid' : '' ?>"
            name="email"
            id="email"
            value="<?= htmlspecialchars($datos['email']) ?>"
            aria-describedby="emailHelpId"
            placeholder="abc@mail.com"
        />
        <small id="emailHelpId" class="form-text text-body-secondary"
            >Introduce tu correo electronico</small
        >
        <?php if (isset($errores['email'])): ?>
            <div class="invalid-feedback"><?= htmlspecialchars($errores['email']) ?></div>
        <?php endif; ?>
    </div>

    <div class="mb-3">
        <label for="password" class="form-label">Contraseña</label>
        <input
            type="password"
            autocomplete="new-password"
            class="form-control <?= isset($errores['password']) ? 'is-invalid' : '' ?>"
            name="password"
            id="password"
            placeholder="Contraseña"
        />
        <?php if (isset($errores['password'])): ?>
            <div class="invalid-feedback"><?= htmlspecialchars($errores['password']) ?></div>
        <?php endif; ?>
    </div>
    <div class="mb-3">
        <label for="password2" class="form-label">Repite la contraseña</label>
        <input
            type="password"
            autocomplete="new-password"
            class="form-control <?= isset($errores['password2']) ? 'is-invalid' : '' ?>"
            name="password2"
            id="password2"
            placeholder="Repite la contraseña"
        />
        <?php if(isset($errores['password2'])): ?>
            <div class="inva;od-feedback"><?= htmlspecialchars($errores['password2']) ?></div>
        <?php endif; ?>
    </div>

    <button
        type="submit"
        class="btn btn-primary"
    >
        Crear Cuenta
    </button>
    
    
</form>


<?php require_once("includes/footer.php"); ?>