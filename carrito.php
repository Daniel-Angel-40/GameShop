<?php
declare(strict_types=1);
require_once("includes/inicio.php");
require_once("includes/carrito.php");
requerirLogin('checkout.php');
$titulo = "Carrito";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  exigirCsrf("carrito.php");
  $id = intval($_POST["id"] ?? 0);
  $cantidad = intval($_POST["cantidad"] ?? 0);
  $accion = $_POST["accion"] ?? null;

  $producto = $id === false ? null : buscarProducto($id);
  $lineas = lineasCarrito();

  switch ($accion) {
    case "agregar":
      if ($cantidad < 1 || $cantidad > 10) {
        guardarMensaje("danger", "La cantidad debe estar entre 1 y 10");
      } elseif ($id === 0 || $producto === null) {
        guardarMensaje("danger", "Ese producto no existe.");
      } elseif ($producto['stock'] === 0) {
        guardarMensaje("warning", "«" . $producto['titulo'] . "» esta agotado.");
      } elseif ($cantidad > $producto['stock']) {
        guardarMensaje("warning", "Solo pudes llevar " . $producto['stock'] . "unidad(es) de «" . $producto['titulo'] . "».");
      } else {
        agregarAlCarrito($producto, $cantidad);
        guardarMensaje("success", "«" . $producto['nombre'] . "» añadido al carrito.");
      }
      break;
    case "actualizar":
      actualizarCantidad($producto, $cantidad);
      break;
    case "eliminar":
      eliminarDelCarrito($id);
      break;
    case "vaciar":
      vaciarCarrito();
      break;
    default:
      print('<div class="alert alert-danger">Accion no valida</div>');
  }


  header("Location: carrito.php");
  exit;
}
require_once("includes/header.php");
?>
 
  <main class="container my-4">
    <?php
    $mensaje = leerMensaje();
    ?>
    <?php if ($mensaje): ?>
      <div class="alert alert-<?= $mensaje['tipo'] ?>">
        <?= e($mensaje['texto']) ?>
      </div>
    <?php endif; ?>



    <?php $lineas = lineasCarrito(); ?>

    <?php if (empty($lineas)): ?>
      <div class="text-center py-5">
        <h3>Tu carrito está vacío</h3>
        <a href="catalogo.php" class="btn btn-primary mt-3">← Volver al catálogo</a>
      </div>
    <?php else: ?>
      <div class="table-responsive">
        <table class="table table-striped align-middle">
          <thead>
            <tr>
              <th>Juego</th>
              <th class="text-end">Precio unitario</th>
              <th class="text-center">Cantidad</th>
              <th class="text-end">Subtotal</th>
              <th class="text-end">Accion</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($lineas as $l): ?>
              <tr>
                <td><?= e($l['producto']) ?></td>
                <td class="text-end"><?= precio_formateado($l['unitario']) ?></td>
                <td class="text-center"><?= $l['cantidad'] ?></td>
                <td class="text-end"><?= precio_formateado($l['subtotal']) ?></td>
                <td class="text-end"> <!-- Cambiar cantidad -->
                  <form method="post" action="carrito.php" class="d-flex gap-1">
                    <?= campoCsrf() ?>
                    <input type="hidden" name="accion" value="actualizar">
                    <input type="hidden" name="id" value="<?= $l['id'] ?>">
                    <input type="number" name="cantidad" value="<?= $l['cantidad'] ?>"
                      min="0" max="10" class="form-control form-control-sm">
                    <button type="submit" class="btn btn-sm btn-outlinesecondary">↻</button>
                  </form>
                  <!-- Eliminar -->
                  <form method="post" action="carrito.php">
                    <?= campoCsrf() ?>
                    <input type="hidden" name="accion" value="eliminar">
                    <input type="hidden" name="id" value="<?= $l['id'] ?>">
                    <button type="submit" class="btn btn-sm btn-outlinedanger">🗑</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>

    <?php
    $totales = totalesCarrito($lineas);
    ?>

    <?php if(!empty($lineas)): ?>
    <div class="col-lg-4 ms-auto">
      <div class="card shadow-sm">
        <div class="card-body">
          <h5 class="card-title text-center">Resumen del pedido</h5>

          <div class="d-flex justify-content-between">
            <span>Productos (<?= unidadesEnCarrito() ?>)</span>
            <span><?= precio_formateado($totales['productos']) ?></span>
          </div>

          <div class="d-flex justify-content-between">
            <span>Envío</span>
            <?php if ($totales['faltaEnvioGratis'] === 0.0): ?>
              <span class="text-success">Gratis</span>
            <?php else: ?>
              <span><?= precio_formateado($totales['envio']) ?></span>
            <?php endif; ?>
            <?php if ($totales['faltaEnvioGratis'] > 0): ?>
              <div class="small text-muted text-end">
                Te faltan <?= precio_formateado($totales['faltaEnvioGratis']) ?> para el envío gratis
              </div>
            <?php endif; ?>
          </div>

          <hr>

          <div class="d-flex justify-content-between fw-bold fs-5">
            <span>Total</span>
            <span><?= precio_formateado($totales['total']) ?></span>
          </div>

          <div class="d-flex justify-content-between small text-muted mt-2">
            <span>Base imponible</span>
            <span><?= precio_formateado($totales['base']) ?></span>
          </div>
          <div class="d-flex justify-content-between small text-muted">
            <span>IVA (21 %) incluido</span>
            <span><?= precio_formateado($totales['iva']) ?></span>
          </div>
          <br>
          <a
            name="finalizar-compra"
            id="finalizar-compra"
            class="btn btn-success w-100 mt-3"
            href="checkout.php"
            role="button"
            >Finalizar Compra</a
          >
        </div>
      </div>
    </div>
    <?php endif; ?>

    <?php if (!empty($_SESSION['carrito'])): ?>
      <form method="post" action="carrito.php">
        <?= campoCsrf() ?>
        <input type="hidden" name="accion" value="vaciar">
        <button type="submit" class="btn btn-sm btn-outlinedanger">Vaciar Carrito</button>
      </form>
    <?php endif; ?>
  </main>
  <!-- 5.- Sección Footer-->
  <footer class="bg-dark text-light py-4 mt-5">
    <div class="container">
      <div class="row">
        <div class="col-md-4 mb-3">
          <h6 class="fw-semibold">🎮 GameShop</h6>
          <p class="text-secondary small">
            Los mejores videojuegos al mejor precio
          </p>
        </div>
        <div class="col-md-4 mb-3">
          <h6 class="fw-semibold">Navegación</h6>
          <ul class="list-unstyled small">
            <li>
              <a href="index.php" class="text-secondary text-decoration-none">Inicio</a>
            </li>
            <li>
              <a href="catalogo.php" class="text-secondary text-decoration-none">Catálogo</a>
            </li>
            <li>
              <a href="#" class="text-secondary text-decoration-none">Contacto</a>
            </li>
          </ul>
        </div>
        <div class="col-md-4 mb-3">
          <h6 class="fw-semibold">Contacto</h6>
          <p class="text-secondary small">
            <i class="bi bi-envelope"></i> info@gameshop.com<br />
            <i class="bi bi-geo-alt"></i> Almoradí, España
          </p>
        </div>
      </div>
      <hr class="border-secondary" />
      <div class="d-flex justify-content-between small text-secondary">
        <span>&copy; 2026 GameShop · Todos los derechos reservados</span>
        <div class="d-flex gap-3">
          <a href="#" class="text-secondary text-decoration-none">Aviso legal</a>
          <a href="#" class="text-secondary text-decoration-none">Privacidad</a>
        </div>
      </div>
    </div>
  </footer>

  <!-- Incluimos Js Bootstrap-->
  <script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
    crossorigin="anonymous"></script>