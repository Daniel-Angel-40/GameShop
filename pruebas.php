<?php
require_once('includes/inicio.php');
assert(db() instanceof PDO);
assert(db() === db()); // la MISMA conexión: static funciona
assert(db()->query('SELECT COUNT(*) FROM productos')->fetchColumn() == 8);
$productos = obtenerProductos();
assert(count($productos) === 8);
assert($productos[0]['destacado'] === true); // los destacados, primero
assert(is_float($productos[0]['precio']));
assert(is_int($productos[0]['stock']));
assert(buscarProducto(5)['nombre'] === "Baldur's Gate 3");
assert(buscarProducto(5)['precio'] === 49.99);
assert(buscarProducto(999) === null);

?>