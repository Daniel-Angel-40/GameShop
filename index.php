<?php

declare(strict_types=1);

$plataformas = array(
  array("nombre" => "PlayStation 5", "icono" => "🟦", "id" => "ps5"),
  array("nombre" => "Xbox Series", "icono" => "🟩", "id" => "xbox"),
  array("nombre" => "Nintendo Switch", "icono" => "🔴", "id" => "switch"),
  array("nombre" => "PC / Steam", "icono" => "🖥️", "id" => "pc"),
  array("nombre" => "Móvil", "icono" => "📱", "id" => "movil"),
  array("nombre" => "Nintendo 3DS", "icono" => "🕹️", "id" => "3ds")
);
$titulo = "Inicio";
include_once("includes/header.php");
include_once("includes/funciones.php");
include_once("juegos.php");
?>

<body>
  <!-- 2.- Sección Hero más categorías-->
  <div
    class="p-5 mb-4 rounded-3 text-white"
    style="background: linear-gradient(135deg, #26215c, #534ab7)">
    <div class="row align-items-center">
      <div class="col-md-8">
        <h1 class="display-6 fw-semibold">
          Los mejores videojuegos al mejor precio
        </h1>
        <p class="lead opacity-75">
          Envío gratis en pedidos superiores a 30 &euro;
        </p>
        <a href="catalogo.php" class="btn btn-light me-2">Ver catálogo</a>
        <a href="#" class="btn btn-outline-light">Ver ofertas</a>
      </div>
      <div class="col-md-4 text-center fs-1">🕹️</div>
    </div>
  </div>
  <!-- ======================================================
            CATEGORÍAS POR PLATAFORMA
            ====================================================== -->
  <h5 class="mb-3">Explorar por plataforma</h5>
  <div class="row g-3 mb-5">
    <?php

    foreach ($plataformas as $plataforma) {
      printf('<div class="col-6 col-md-4 col-lg-2">
          <a href="catalogo.php?plataforma='.$plataforma["id"].'" class="card text-center text-decoration-none h-100 py-3">
            <div class="fs-2">%s</div>
            <small class="text-muted">%s</small>
          </a>
        </div>', htmlspecialchars($plataforma["icono"]), htmlspecialchars($plataforma["nombre"]));
    }
    ?>
  </div>




  <!-- 3.- Grid de Productos Destacados-->
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0">Destacados</h5>
    <a href="catalogo.php" class="btn btn-sm btn-outline-secondary">Ver todos →</a>
  </div>

  <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4 mb-5">
    <?php

    $productos_destacados = obtenerDestacados($productos);
    $cantProductos = count($productos);
    $cantProductosDestc = count($productos_destacados);
    $valorInventario = valorInventario($productos);
    $valorInventario = precio_formateado($valorInventario);

    foreach ($productos_destacados as $clave => $valor) {
      $url = "producto.php?slug=". urlencode(generarSlug($valor['titulo']));
      print('
    <!-- Col 1-->
    <div class="col">
      <div class="card h-100 shadow-sm">
        <!-- Imagen / emoji del juego -->
        <div
          class="card-img-top bg-light d-flex align-items-center justify-content-center fs-1 position-relative"
          style="height: 120px">' . htmlspecialchars($valor['emoji']) .

        '<!-- Badge de plataforma (esquina superior izquierda) -->
          ');
      badge_plataformas($valor['plataforma']);


      print('
          <!-- Badge OFERTA si tiene precio anterior -->
          ');
      if ($valor['precio_antes'] != null) {

        $resultado = calcularPorcentaje($valor['precio'], $valor['precio_antes']);
        print('<div class="position-absolute top-0 end-0 m-2">
            <span class="badge text-bg-danger">
            -' . $resultado . '%
              </span>
          </div>');
      }

      print('
        </div>
        <!-- Cuerpo de la card -->
        <div class="card-body d-flex flex-column">
          <h6 class="card-title mb-1">
            ' . htmlspecialchars(($valor['titulo'])) . '
          </h6>
          <small class="text-muted">
           ' . htmlspecialchars($valor['genero']) . '
          </small>
          <small class="d-block">'.htmlspecialchars(estadoStock($valor['stock'])).'</small>
          <!-- Precio -->
          <div
            class="mt-auto pt-3 d-flex justify-content-between align-items-center">
            <div>
              <span class="fw-semibold text-primary fs-6">' . htmlspecialchars(precio_formateado($valor['precio'])) . '</span>');
      if ($valor['precio_antes'] != null) {
        print('<small class="text-muted text-decoration-line-through ms-1">' . htmlspecialchars(precio_formateado($valor['precio_antes'])) .
          '</small>');
      }


      if ($valor['stock'] === 0) {
        print('</div>
            <!-- Botón añadir al carrito-->
            <a href="#" class="btn btn-sm btn-primary text-decoration-line-through ms-1 bg-danger opacity-50 disabled">No disponible</a>
          </div>
        </div>
        <!-- Pie de la card: enlace a ficha del producto -->
        <div class="card-footer bg-transparent">
          <a href="'.$url.'" class="btn btn-sm btn-outline-secondary w-100">Ver ficha</a>
        </div>
      </div>
    </div>');
      } else {


        print('</div>
            <!-- Botón añadir al carrito-->
            <form action="carrito.php" method="post">
            <input type="hidden" name="id" value="'.$valor["id"].'">
            <input type="hidden" name="cantidad" value="1">
            <button type="submit" name="accion" value="agregar" class="btn btn-sm btn-primary">+ Carrito</button>
        </form>
          </div>
        </div>
        <!-- Pie de la card: enlace a ficha del producto -->
        <div class="card-footer bg-transparent">
          <a href="producto.php?id='.$valor['id'].'" class="btn btn-sm btn-outline-secondary w-100">Ver ficha</a>
        </div>
      </div>
    </div>');
      }
    }
    print("Mostrando $cantProductosDestc de $cantProductos productos · Valor del inventario: $valorInventario");
    ?>
  </div>



  <!-- 4.- Banner de registro-->
  <div class="card mb-5 border-0 bg-body-secondary">
    <div
      class="card-body d-flex justify-content-between align-items-center flex-wrap gap-3">
      <div>
        <h6 class="mb-1">Crea tu cuenta y consigue 5€ de descuento</h6>
        <small class="text-muted">Accede a tus pedidos, lista de deseos y ofertas
          exclusivas.</small>
      </div>
      <a href="#" class="btn btn-primary">Crear cuenta gratis</a>
    </div>
  </div>
  </main>
  <!-- 5.- Sección Footer-->
  <?php
  require_once("includes/footer.php");
  ?>