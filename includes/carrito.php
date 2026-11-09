<?php
require_once("juegos.php");
require_once("includes/config.php");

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
?>