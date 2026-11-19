<?php
declare(strict_types=1);
require_once("includes/inicio.php");

requerirLogin("checkout.php");

$lineas = lineasCarrito($productos);
$totales = totalesCarrito($lineas);

if(empty($lineas)) {
    guardarMensaje('info', 'Tu carrito esta vacio.');
    header('Location: carrito.php');
    exit;
}

$usuario = usuarioActual();
$errores = [];
$envio = [
    'nombre' => $usuario["nombre"],
    'direccion' => '',
    'cp' => '',
    'ciudad' => ''
];

if($_SERVER["REQUEST_METHOD"] === "POST"){

    foreach(array_keys($envio) as $campo){
        $envio[$campo] = trim((string) ($_POST[$campo] ?? ''));
    }

    if(strlen($envio["nombre"]) < 2){
        $errores['nombre'] = "Escribe el nombre de quien recibe
        el pedido.";
    }

    if(strlen($envio["direccion"]) < 5){
        $errores['direccion'] = "Escribe la dirección completa.";
    }

    if(!preg_match('/^\d{5}$/', $envio["cp"])){
        $errores['cp'] = "El código postal tiene 5 cifras.";
    }

    if(strlen($envio["ciudad"]) < 2){
        $errores['ciudad'] = "Escribe la ciudad.";
    }

    if(empty($errores)){

        $_SESSION['ultimo_pedido'] = [
            'numero' => 'GS-'. date('Ymd') . '-' . random_int(1000, 9999),
            'lineas' => $lineas,
            'total' => $totales['total'],
            'envio' => $envio
        ];

        vaciarCarrito();

        header("Location: pedido.php");
        exit;
    }
}
$titulo = "Finalizar compra";
require_once("includes/header.php");
?>

<body>

    <form action="checkout.php" method="post">
        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre</label>
            <input
                type="text"
                class="form-control"
                name="nombre"
                id="nombre"
                value="<?= htmlspecialchars($_SESSION["ultimo_pedido"]["envio"]["nombre"]) ?>"
                aria-describedby="nameHelpId"
                placeholder="Tu nombre"
            />
        </div>
        <div class="mb-3">
            <label for="direccion" class="form-label">Direccion</label>
            <input
                type="text"
                class="form-control"
                name="direccion"
                id="direccion"
                value="<?= htmlspecialchars($_SESSION["ultimo_pedido"]["envio"]["direccion"]) ?>"
                aria-describedby="direccionHelpId"
                placeholder="Tu direccion"
            />
        </div>
        <div class="mb-3">
            <label for="cp" class="form-label">Codigo Postal</label>
            <input
                type="text"
                class="form-control"
                name="cp"
                id="cp"
                value="<?= htmlspecialchars($_SESSION["ultimo_pedido"]["envio"]["cp"]) ?>"
                aria-describedby="direccionHelpId"
                placeholder="Tu codigo postal"
            />
        </div>
        <div class="mb-3">
            <label for="ciudad" class="form-label">Ciudad</label>
            <input
                type="text"
                class="form-control"
                name="ciudad"
                id="ciudad"
                value="<?= htmlspecialchars($_SESSION["ultimo_pedido"]["envio"]["ciudad"]) ?>"
                aria-describedby="direccionHelpId"
                placeholder="Tu ciudad"
            />
        </div>
    </form>

</body>