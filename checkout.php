<?php
declare(strict_types=1);
require_once("includes/inicio.php");
require_once("includes/carrito.php");

requerirLogin("checkout.php");

$lineas = lineasCarrito();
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

       try {
        $pedidoId = crearPedido($usuario['id'], $lineas, $totales, $envio);

       } catch (PDOException $e) {
        
        error_log("Error al guarda el pedido: " . $e->getMessage());
        guardarMensaje('danger', "No hemos podido guardar tu pedido. Intentalo de nuevo.");
        header('Location: carrito.php');
        exit;
       } catch (RuntimeException $e) {
        guardarMensaje('warning', $e->getMessage() . ' Revista tu carrito.');
        header('Location: carrito.php');
        exit;
       }

        vaciarCarrito();
        guardarMensaje('success', '¡Gracias por tu compra! Tu pedido se ha registrado correctamente.');
        header("Location: pedido.php?id=" . $pedidoId);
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
                value="<?= e($envio["nombre"]) ?>"
                placeholder="Tu nombre"
                style="width: 550px;"
            />
            <div class="invalid-feedback"><?= e($errores["nombre"] ?? '') ?></div>
        </div>
        <div class="mb-3">
            <label for="direccion" class="form-label">Direccion</label>
            <input
                type="text"
                class="form-control <?= isset($errores["direccion"]) ? 'is-invalid' : '' ?>"
                name="direccion"
                id="direccion"
                value="<?= e($envio["direccion"]) ?>"
                placeholder="Tu direccion"
            />
            <div class="invalid-feedback"><?= e($errores["direccion"] ?? '') ?></div>
        </div>
        <div class="mb-3">
            <label for="cp" class="form-label">Codigo Postal</label>
            <input
                type="text"
                class="form-control <?= isset($errores['cp']) ? 'is-invalid' : '' ?>"
                name="cp"
                id="cp"
                value="<?= e($envio["cp"]) ?>"
                placeholder="Tu codigo postal"
            />
            <div class="invalid-feedback"><?= e($errores['cp'] ?? '') ?></div>
        </div>
        <div class="mb-3">
            <label for="ciudad" class="form-label">Ciudad</label>
            <input
                type="text"
                class="form-control <?= isset($errores['ciudad']) ? 'is-invalid' : '' ?>"
                name="ciudad"
                id="ciudad"
                value="<?= e($envio["ciudad"]) ?>"
                placeholder="Tu ciudad"
            />
            <div class="invalid-feedback"><?= e($errores['ciudad'] ?? '') ?></div>
        </div>
        <button type="submit" class="btn btn-primary">
                Confirmar pedido · <?= e(precio_formateado($totales["total"]) )?> 
            </button>
    </form>

    <div class="col-md-5">
    <div class="card shadow-sm">
        <div class="card-body">
            <h5 class="card-title text-center">Resumen del pedido</h5>

            <?php foreach ($lineas as $l): ?>
                <div class="d-flex justify-content-between">
                    <span><?= $l['cantidad'] ?> × <?= e($l['producto']) ?></span>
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