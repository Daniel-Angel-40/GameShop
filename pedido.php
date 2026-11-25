<?php

declare(strict_types=1);
require_once("includes/inicio.php");

requerirLogin('catalogo.php');


$pedido = $_SESSION["ultimo_pedido"] ?? null;

if ($pedido === null) {
    header("Location: catalogo.php");
    exit;
}

unset($_SESSION["ultimo_pedido"]);


$titulo = "Pedido confirmado";
require_once("includes/header.php");
?>

<div class="text-center py-4">
    <div class="display-4 mb-2">✅</div>
    <h1 class="h3">¡Gracias por tu compra, <?=
                                            htmlspecialchars($pedido['envio']['nombre']) ?>!</h1>
    <p class="lead mb-1">Número de pedido: <strong><?=
                                                    htmlspecialchars($pedido['numero']) ?></strong></p>
    <p class="text-muted">Guárdalo para cualquier consulta.</p>
</div>

<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card shadow-sm">
            <div class="card-body">
                <h2 class="h6 text-uppercase text-muted">Has
                    comprado</h2>
                <ul class="list-unstyled">
                    <?php foreach ($pedido['lineas'] as $l): ?>
                        <li class="d-flex justify-content-between">
                            <span><?= $l['cantidad'] ?> × <?=
                                                            htmlspecialchars($l['producto']) ?></span>
                            <span><?= precio_formateado($l['subtotal'])
                                    ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <p class="d-flex justify-content-between fw-bold bordertop pt-2">
                    <span>Total pagado</span><span><?=
                                                    precio_formateado($pedido['total']) ?></span>
                </p>
                <h2 class="h6 text-uppercase text-muted mt-4">Lo
                    enviaremos a</h2>
                <address class="mb-0">
                    <?= htmlspecialchars($pedido['envio']['nombre']) ?><br>
                    <?= htmlspecialchars($pedido['envio']['direccion']) ?><br>
                    <?= htmlspecialchars($pedido['envio']['cp']) ?> <?=
                                                        htmlspecialchars($pedido['envio']['ciudad']) ?>
                </address>
            </div>
        </div>
        <a href="catalogo.php" class="btn btn-primary w-100 mt-3">Seguir
            comprando</a>
    </div>
</div>
<?php require_once 'includes/footer.php'; ?>