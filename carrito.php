<?php
require_once("includes/carrito.php");
require_once("includes/funciones.php");
require_once("juegos.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $id = intval($_POST["id"] ?? 0);
  $cantidad = intval($_POST["cantidad"] ?? 0);
  $accion = $_POST["accion"] ?? null;

  $producto = buscarProducto($productos, $id);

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
        guardarMensaje("success", "«" . $producto['titulo'] . "» añadido al carrito.");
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
?>
<!doctype html>
<html lang="es">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Inicio</title>
  <!-- Incluimos Bootstrap-->
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
    rel="stylesheet"
    integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
    crossorigin="anonymous" />
  <link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />
  <!-- CSS propio -->
  <link rel="stylesheet" href="css/miestilo.css" />
</head>

<body>
  <!-- 1.- Sección menú de navegación-->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
      <!-- Logo -->
      <a class="navbar-brand fw-semibold" href="index.php">🎮 GameShop</a>
      <!-- Botón colapso móvil -->
      <button
        class="navbar-toggler"
        type="button"
        data-bs-toggle="collapse"
        data-bs-target="#navMenu">
        <span class="navbar-toggler-icon"></span>
      </button>
      <!-- Links de navegación -->
      <div class="collapse navbar-collapse" id="navMenu">
        <ul class="navbar-nav me-auto">
          <li class="nav-item"><a class="nav-link" href="index.php">Inicio</a></li>
          <li class="nav-item"><a class="nav-link" href="catalogo.php">Catálogo</a></li>
          <li class="nav-item"><a class="nav-link" href="#">Contacto</a></li>
        </ul>
        <!-- Zona derecha: carrito + login -->
        <div class="d-flex align-items-center gap-3">
          <!-- Carrito con badge -->
          <a href="#" class="btn btn-outline-light btn-sm position-relative">
            <i class="bi bi-cart3"></i>
            <span
              class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">1</span>
          </a>
          <!-- Login / Usuario (UD3 en adelante) -->
          <span class="text-light small">Hola, Paco</span>
          <a href="#" class="btn btn-outline-secondary btn-sm">Salir</a>
        </div>
      </div>
    </div>
  </nav>
  <main class="container my-4">
    <?php
    $mensaje = leerMensaje();
    ?>
    <?php if ($mensaje): ?>
      <div class="alert alert-<?= $mensaje['tipo'] ?>">
        <?= htmlspecialchars($mensaje['texto']) ?>
      </div>
    <?php endif; ?>



    <?php $lineas = lineasCarrito($productos); ?>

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
                <td><?= htmlspecialchars($l['producto']) ?></td>
                <td class="text-end"><?= precio_formateado($l['unitario']) ?></td>
                <td class="text-center"><?= $l['cantidad'] ?></td>
                <td class="text-end"><?= precio_formateado($l['subtotal']) ?></td>
                <td class="text-end"> <!-- Cambiar cantidad -->
                  <form method="post" action="carrito.php" class="d-flex gap-1">
                    <input type="hidden" name="accion" value="actualizar">
                    <input type="hidden" name="id" value="<?= $l['id'] ?>">
                    <input type="number" name="cantidad" value="<?= $l['cantidad'] ?>"
                      min="0" max="10" class="form-control form-control-sm">
                    <button type="submit" class="btn btn-sm btn-outlinesecondary">↻</button>
                  </form>
                  <!-- Eliminar -->
                  <form method="post" action="carrito.php">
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
    $numeroProductos = 0;
    foreach ($lineas as $l) {
      $numeroProductos += $l['cantidad'];
    }
    ?>

    <div class="col-lg-4 ms-auto">
      <div class="card shadow-sm">
        <div class="card-body">
          <h5 class="card-title text-center">Resumen del pedido</h5>

          <div class="d-flex justify-content-between">
            <span>Productos (<?= $numeroProductos ?>)</span>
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
        </div>
      </div>
    </div>

    <?php if (!empty($_SESSION['carrito'])): ?>
      <form method="post" action="carrito.php">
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