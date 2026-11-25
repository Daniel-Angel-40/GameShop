<?php
declare(strict_types=1);
require_once("includes/inicio.php");
require_once("includes/carrito.php");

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

    exigirCsrf("checkout.php");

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

<div style="display: flex; justify-content: space-between;">
    <form action="checkout.php" method="post">
        <?= campoCsrf() ?>
        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre</label>
            <input
                type="text"
                class="form-control <?= isset($errores["nombre"]) ? 'is-invalid' : '' ?>"
                name="nombre"
                id="nombre"
                value="<?= htmlspecialchars($envio["nombre"]) ?>"
                placeholder="Tu nombre"
                style="width: 550px;"
            />
            <div class="invalid-feedback"><?= htmlspecialchars($errores["nombre"] ?? '') ?></div>
        </div>
        <div class="mb-3">
            <label for="direccion" class="form-label">Direccion</label>
            <input
                type="text"
                class="form-control <?= isset($errores["direccion"]) ? 'is-invalid' : '' ?>"
                name="direccion"
                id="direccion"
                value="<?= htmlspecialchars($envio["direccion"]) ?>"
                placeholder="Tu direccion"
            />
            <div class="invalid-feedback"><?= htmlspecialchars($errores["direccion"] ?? '') ?></div>
        </div>
        <div class="mb-3">
            <label for="cp" class="form-label">Codigo Postal</label>
            <input
                type="text"
                class="form-control <?= isset($errores['cp']) ? 'is-invalid' : '' ?>"
                name="cp"
                id="cp"
                value="<?= htmlspecialchars($envio["cp"]) ?>"
                placeholder="Tu codigo postal"
            />
            <div class="invalid-feedback"><?= htmlspecialchars($errores['cp'] ?? '') ?></div>
        </div>
        <div class="mb-3">
            <label for="ciudad" class="form-label">Ciudad</label>
            <input
                type="text"
                class="form-control <?= isset($errores['ciudad']) ? 'is-invalid' : '' ?>"
                name="ciudad"
                id="ciudad"
                value="<?= htmlspecialchars($envio["ciudad"]) ?>"
                placeholder="Tu ciudad"
            />
            <div class="invalid-feedback"><?= htmlspecialchars($errores['ciudad'] ?? '') ?></div>
        </div>
        <button type="submit" class="btn btn-primary">
                Confirmar pedido · <?= htmlspecialchars(precio_formateado($totales["total"]) )?> 
            </button>
    </form>

    <div class="col-md-5">
    <div class="card shadow-sm">
        <div class="card-body">
            <h5 class="card-title text-center">Resumen del pedido</h5>

            <?php foreach ($lineas as $l): ?>
                <div class="d-flex justify-content-between">
                    <span><?= $l['cantidad'] ?> × <?= htmlspecialchars($l['producto']) ?></span>
                    <span><?= precio_formateado($l['subtotal']) ?></span>
                </div>
            <?php endforeach; ?>

            <hr>

            <div class="d-flex justify-content-between">
                <span>Envío</span>
                <?php if ($totales['faltaEnvioGratis'] === 0.0): ?>
                    <span class="text-success">Gratis</span>
                <?php else: ?>
                    <span><?= precio_formateado($totales['envio']) ?></span>
                <?php endif; ?>
            </div>

            <hr>

            <div class="d-flex justify-content-between fw-bold fs-5">
                <span>Total</span>
                <span><?= precio_formateado($totales['total']) ?></span>
            </div>

            <div class="d-flex justify-content-between small text-muted">
                <span>IVA (21 %) incluido</span>
                <span><?= precio_formateado($totales['iva']) ?></span>
            </div>
        </div>
    </div>
</div>  
</div>
</body>