<?php
declare(strict_types=1);
$titulo = "Perfil";
require_once("includes/inicio.php");
requerirLogin("perfil.php");
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    exigirCsrf("perfil.php");
    $accion = $_POST["accion"] ?? '';
    if($accion === "nombre"){
        $nombre = trim($_POST["name"] ?? '');
        if(cambiarNombre($_SESSION["usuario"], $_POST["name"] ?? '')){
            guardarMensaje("success", "Nombre actualizado");
            $_SESSION["usuario"]["nombre"] = $nombre;
        } else {
            guardarMensaje("error", "El nombre debe tener entre 2 y 50 caracteres");
        }
    }elseif($accion === "contra"){
        if(cambiarContrasenya($_SESSION["usuario"], $_POST["oldpassword"] ?? '', $_POST["newpassword"] ?? '')){
            guardarMensaje("success", "Contraseña actualizada");
        } else {
            guardarMensaje("error", "La contraseña no es igual o no cumple con los requisitos: min 8 carc, max 72 carc, debe tener 1 letra y 1 numero");
        }
    }
    header("Location: perfil.php");
    exit;
}
require_once("includes/header.php");
?>
<body>
    <?= leerMensaje() ?>
    <main>
        <table class="table">
            <thead>
            <tr>
                <th>Nombre</th>
                <th>Email</th>
            </tr>
            </thead>
            <tbody>
                <tr>
                <td><?= e($_SESSION["usuario"]["nombre"])?></td>
                <td><?= e($_SESSION["usuario"]["email"])?></td>
                </tr>
            </tbody>
        </table>

        <form action="perfil.php" method="post">
        <?= campoCsrf() ?>
            <input type="hidden" value="nombre" name="accion">
            <div class="mb-3">
                <label for="name" class="form-label">Cambiar Nombre</label>
                <input
                    type="text"
                    class="form-control"
                    name="name"
                    id="name"
                    aria-describedby="helpHelpId"
                    placeholder="Tu Nombre"
                />
            </div>
            <button
                type="submit"
                class="btn btn-primary"
            >
                Cambiar
            </button>
        </form>
        <form action="perfil.php" method="post">
        <?= campoCsrf() ?>
            <input type="hidden" name="accion" value="contra">
            <div class="mb-3">
                <label for="oldpassword" class="form-label">Contraseña original</label>
                <input
                    type="password"
                    class="form-control"
                    name="oldpassword"
                    id="oldpassword"
                    aria-describedby="helpHelpId"
                    placeholder="Contraseña actual"
                />
                <label for="newpassword" class="form-label">Contraseña Nueva</label>
                <input
                    type="password"
                    class="form-control"
                    name="newpassword"
                    id="newpassword"
                    aria-describedby="helpHelpId"
                    placeholder="Cambiar contraseña"
                />
            </div>
            <button
                type="submit"
                class="btn btn-primary"
            >
                Cambiar
            </button>
            
        </form>
    </main>
</body>

<?php require_once("includes/footer.php"); ?>
</html>