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
assert(buscarUsuarioPorEmail('ADMIN@gameshop.es')['rol'] === 'admin');
assert(buscarUsuarioPorEmail('nadie@test.es') === null);
assert(password_verify('Admin1234',
buscarUsuarioPorEmail('admin@gameshop.es')['password']));
assert(isset(validarRegistro('Otro', 'admin@gameshop.es', 'secreto123',
'secreto123')['email']));
$antes = buscarProducto(8)['stock'];
$linea = ['producto' => buscarProducto(8), 'cantidad' => 2, 'unitario' => 19.99,
'subtotal' => 39.98];
$id = crearPedido(1, [$linea], ['total' => 44.93, 'envio' => 4.95],
 ['nombre' => 'Test', 'direccion' => 'Calle Test 1', 'cp' =>
'03001', 'ciudad' => 'Alicante']);
assert($id > 0);
assert(buscarProducto(8)['stock'] === $antes - 2);
try {
    $linea['cantidad'] = 999;
    crearPedido(1, [$linea], ['total' => 1, 'envio' => 0],
    ['nombre' => 'Test', 'direccion' => 'Calle Test 1', 'cp' =>
   '03001', 'ciudad' => 'Alicante']);
    assert(false, 'Debería haber lanzado una excepción');
   } catch (RuntimeException $e) {
    assert(buscarProducto(8)['stock'] === $antes - 2);
   }
?>