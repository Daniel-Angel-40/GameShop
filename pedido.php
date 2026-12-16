<?php
declare(strict_types=1);
require_once("includes/inicio.php");

requerirLogin('pedido.php?id=' . (int) ($_GET['id'] ?? 0));

$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
$pedido = $id ? obtenerPedido($id, (int) usuarioActual()['id']) : null;

if ($pedido === null) {
    guardarMensaje('warning', 'Ese pedido no existe.');
    header("Location: catalogo.php");
    exit;
}

$colores = [
    'pendiente' => 'warning',
    'enviado'   => 'info',
    'entregado' => 'success',
    'cancelado' => 'danger',
];

$titulo = "Pedido " . numeroPedido($id);
require_once("includes/header.php");
?>

<div class="text-center py-4">
    <div class="display-4 mb-2">✅</div>
    <h1 class="h3">¡Gracias por tu compra, <?= e($pedido['nombre']) ?>!</h1>
    <p class="lead mb-1">Número de pedido: <strong><?= numeroPedido($id) ?></strong></p>
    <p class="mb-1">
        <?= e(formatearFecha(substr($pedido['creado'], 0, 10))) ?>
        <span class="badge text-bg-<?= $colores[$pedido['estado']] ?? 'secondary' ?>">
            <?= e($pedido['estado']) ?>
        </span>
    </p>
    <p class="text-muted">Guárdalo para cualquier consulta.</p>
</div>

<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card shadow-sm">
            <div class="card-body">
                <h2 class="h6 text-uppercase text-muted">Has comprado</h2>
                <ul class="list-unstyled">
                    <?php foreach ($pedido['lineas'] as $l): ?>
                        <li class="d-flex justify-content-between">
                            <span><?= $l['cantidad'] ?> × <?= e($l['nombre']) ?> (<?= e($l['plataforma']) ?>)</span>
                            <span><?= precio_formateado($l['subtotal']) ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <p class="d-flex justify-content-between border-top pt-2">
                    <span>Envío</span>
                    <span><?= precio_formateado($pedido['gastos_envio']) ?></span>
                </p>
                <p class="d-flex justify-content-between fw-bold">
                    <span>Total pagado</span>
                    <span><?= precio_formateado($pedido['total']) ?></span>
                </p>
                <h2 class="h6 text-uppercase text-muted mt-4">Lo enviaremos a</h2>
                <address class="mb-0">
                    <?= e($pedido['nombre']) ?><br>
                    <?= e($pedido['direccion']) ?><br>
                    <?= e($pedido['cp']) ?> <?= e($pedido['ciudad']) ?>
                </address>
            </div>
        </div>
        <a href="catalogo.php" class="btn btn-primary w-100 mt-3">Seguir comprando</a>
    </div>
</div>
<?php require_once 'includes/footer.php'; ?>