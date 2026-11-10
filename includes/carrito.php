<?php


require_once("juegos.php");
require_once("includes/config.php");
require_once("includes/funciones.php");

function obtenerCarrito(): array {
    return $_SESSION['carrito'] ?? [];
}

function agregarAlCarrito(array $producto, int $cantidad): int {
    
    $id = $producto["id"];
    $limite = min($producto["stock"], MAX_POR_PRODUCTO);
    $actual = $_SESSION['carrito'][$id] ?? 0;

    $nueva = max(0, min($actual + $cantidad, $limite));

    $_SESSION['carrito'][$id] = $nueva;
    
    return $nueva;
}

function guardarMensaje(string $tipo, string $texto): void{
    $_SESSION['mensaje'] = ['tipo' => $tipo, 'texto' => $texto];
}

function leerMensaje(): ?array{
    $mensaje = $_SESSION['mensaje'] ?? null;
    unset($_SESSION['mensaje']);
    return $mensaje;
}

function lineasCarrito(array $productos): array{
    $lineas = [];

    foreach(obtenerCarrito() as $id => $cantidad){
        $p = buscarProducto($productos, $id);
        if($p === null){
            continue;
        }
    $lineas[] = [
        'id' => $id,
        'producto' => $p['titulo'],
        'cantidad' => $cantidad,
        'unitario' => $p['precio'],
        'subtotal' => $p['precio'] * $cantidad
    ];
    }
    return $lineas;
}

function eliminarDelCarrito(int $id): void {
    unset($_SESSION['carrito'][$id]);
}

function vaciarCarrito(): void{
    $_SESSION['carrito'] = [];
}

function actualizarCantidad(array $producto, int $cantidad): int{

    $id = $producto['id'];
    $limite = min($producto['stock'], MAX_POR_PRODUCTO);
    $nueva = max(0, min($cantidad, $limite));

    if($nueva === 0){
        unset($_SESSION['carrito'][$id]);
        guardarMensaje("warning", "Se han eliminado todos los productos");
    } else {
        $_SESSION['carrito'][$id] = $nueva;
        guardarMensaje("success", "Cantidad total: $nueva del producto producto.(Si no se modifica el numero es porque no queda mas stock)");
    }
    return $nueva;
}

function totalesCarrito(array $lineas): array{
    $productos = round(array_sum(array_column($lineas, 'subtotal')), 2);

    if(empty($productos)){
        $envio = 0.0;
    } elseif($productos >= ENVIO_GRATIS_DESDE){
        $envio = 0.0;
    } else {
        $envio = COSTE_ENVIO;
    }

    $total = $productos + $envio;

    $base = $total / 1.21;

    $iva = $total - $base;

    if($envio !== 0.0){
        $faltaEnvioGratis = ENVIO_GRATIS_DESDE - $productos;
    } else {
        $faltaEnvioGratis = 0.0;
    }

    return [
        'productos' => $productos,
        'envio' => $envio,
        'total' => $total,
        'base' => $base,
        'iva' => $iva,
        'faltaEnvioGratis' => $faltaEnvioGratis
    ];
}

function unidadesEnCarrito(): int{
    if(empty($_SESSION['carrito'])){
        return 0;
    }
    return array_sum($_SESSION['carrito']) ?? 0;
}
?>