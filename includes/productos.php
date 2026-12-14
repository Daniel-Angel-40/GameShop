<?php
declare(strict_types=1);

const COLUMNAS_PRODUCTO = 'id, nombre, plataforma, genero, precio, descuento,
valoracion, emoji, stock, lanzamiento, destacado, descripcion';

function obtenerProductos(): array {
    
    $filas = db()->query(
        'SELECT ' . COLUMNAS_PRODUCTO . ' FROM productos ORDER BY destacado DESC, nombre'
    )->fetchAll();

    return array_map('filaAProducto', $filas);
}

function filaAProducto(array $fila): array {

    return [
        'id'        => (int) $fila['id'],
        'nombre'    => $fila['nombre'],
        'plataforma' => $fila['plataforma'],
        'genero'    => $fila['genero'],
        'precio'    => (float) $fila['precio'],
        'descuento' => (int) $fila['descuento'],
        'valoracion' => (int) $fila['valoracion'],
        'emoji'     => $fila['emoji'],
        'stock'     => (int) $fila['stock'],
        'lanzamiento' => $fila['lanzamiento'],
        'destacado' => (bool) $fila['destacado'],
        'descripcion' => (string) $fila['descripcion']
    ];
}

function buscarProducto(int $id): ?array {

    $stmt = db()->prepare('SELECT ' . COLUMNAS_PRODUCTO . ' FROM productos WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $fila = $stmt->fetch();

    return $fila === false ? null : filaAProducto($fila);
}
?>