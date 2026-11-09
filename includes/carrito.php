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
        'producto' => $p['titulo'],
        'cantidad' => $cantidad,
        'unitario' => $p['precio'],
        'subtotal' => $p['precio'] * $cantidad
    ];
    }
    return $lineas;
}
?>