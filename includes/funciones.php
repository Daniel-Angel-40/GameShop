<?php
declare(strict_types=1);

function badge_plataformas(string $plataforma): void
{

  switch ($plataforma) {

    case "switch":
      print('<div class="position-absolute top-0 start-0 m-2">
            <span class="badge text-bg-danger">
              Switch
            </span>
          </div>');
      break;
    case "ps5":
      print('<div class="position-absolute top-0 start-0 m-2">
            <span class="badge text-bg-primary">
              PS5
            </span>
          </div>');
      break;
    case "xbox":
      print('<div class="position-absolute top-0 start-0 m-2">
            <span class="badge text-bg-success">
              Xbox
            </span>
          </div>');
      break;
    case "pc":
      print('<div class="position-absolute top-0 start-0 m-2">
              <span class="badge text-bg-dark">
                PC
              </span>
            </div>');
      break;
  }
}

function precio_formateado(float $precio): string
{

  return number_format($precio, 2, ',', '.') . " €";
}


function obtenerDestacados(array $productos): array
{

  return array_values(array_filter($productos, fn($productos) => $productos['destacado']));
}


function estadoStock(int $stock): string
{

  if ($stock === 0) {
    return "Agotado";
  } elseif ($stock >= 1 && $stock <= 3) {
    return "Últimas unidades";
  } else {
    return "Disponible";
  }
}

function generarSlug(string $titulo): string 
{

  $slug = mb_strtolower($titulo, 'UTF-8');

  $slug = str_replace(
      ['á', 'é', 'í', 'ó', 'ú', 'ñ'],
      ['a', 'e', 'i', 'o', 'u', 'n'],
      $slug
  );

  $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);

  $slug = trim($slug, '-');

  return $slug;
}

function valorInventario(array $productos): float
{

  $total = 0.00;

  foreach ($productos as $p) {
    $total += $p['precio'] * $p['stock'];
  }
  return $total;
}

function calcularDescuento(float $precio, float $descuento): float{
  
  $descuento = $precio * ($descuento / 100);
  return round($precio - $descuento, 2);
}

function calcularAhorro(float $precio, float $descuento): float
{
  $ahorro = $precio * ($descuento / 100);
  return round($ahorro, 2);

}

function formatearFecha(string $fecha): string {

  return date('d/m/Y', strtotime($fecha));
}


function e(string $texto): string{
  return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
}

function numeroPedido(int $id): string {
  return 'GS-' . str_pad((string) $id, 6, '0', STR_PAD_LEFT);
}
?>