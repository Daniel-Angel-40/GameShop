<?php
declare(strict_types=1);


function crearPedido(int $usuarioId, array $lineas, array $totales, array $envio): int {
    
    $pdo = db();
    $pdo->beginTransaction();

    try {
        
        $stmt = db()->prepare(
            'INSERT INTO pedidos (usuario_id, total, gastos_envio, nombre, direccion, cp, ciudad) 
            VALUES (:usuario_id, :total, :gastos_envio, :nombre, :direccion, :cp, :ciudad)'
        );

        $stmt->execute([
            ':usuario_id' => $usuarioId,
            ':total' => $totales['total'],
            ':gastos_envio' => $totales['envio'],
            ':nombre' => $envio['nombre'],
            ':direccion' => $envio['direccion'],
            ':cp' => $envio['cp'],
            'ciudad' => $envio['ciudad']
        ]);

        $pedidoId = (int) $pdo->lastInsertId();

        $restarStock = $pdo->prepare(
            'UPDATE productos SET stock = stock - ? WHERE id = ? AND stock >= ?'
        );
        $insertarLinea = $pdo->prepare(
            'INSERT INTO pedido_detalle (pedido_id, producto_id, cantidad, precio_unitario)
            VALUES (?, ?, ?, ?)'
        );

        foreach($lineas as $l) {

            $restarStock->execute([$l['cantidad'], $l['id'], $l['cantidad']]);

            if ($restarStock->rowCount() === 0){
                throw new RuntimeException("No queda stock suficiente de " . $l['producto']);
            }

            $insertarLinea->execute([$pedidoId, $l['id'], $l['cantidad'], $l['unitario']]);
        }

        $pdo->commit();
        return $pedidoId;


    } catch (\Throwable $e) {
        $pdo->rollBack();

        throw $e;
    }
}

function obtenerPedido(int $id, int $usuarioId): ?array {

    $stmt = db()->prepare(
        'SELECT id, total, gastos_envio, nombre, direccion, cp, ciudad, estado, creado
        FROM pedidos WHERE id = :id AND usuario_id = :usuario_id'
    );

    $stmt->execute([':id' => $id, ':usuario_id' => $usuarioId]);
    $pedido = $stmt->fetch();

    if($pedido === false){
        return null;
    }

    $stmt = db()->prepare(
        'SELECT d.cantidad, d.precio_unitario, p.nombre, p.plataforma 
        FROM pedido_detalle d JOIN productos p ON p.id = d.producto_id
        WHERE d.pedido_id = :id'
    );

    $stmt->execute([':id' => $id]);

    $pedido['lineas'] = [];

    foreach($stmt->fetchAll() as $f) {
        $cantidad = (int) $f['cantidad'];
        $unitario = (float) $f['precio_unitario'];

        $pedido['lineas'][] = [
            'nombre' => $f['nombre'],
            'plataforma' => $f['plataforma'],
            'cantidad' => $cantidad,
            'unitario' => $unitario,
            'subtotal' => $cantidad * $unitario
        ];
    }

    $pedido['total'] = (float) $pedido['total'];
    $pedido['gastos_envio'] = (float) $pedido['gastos_envio'];

    return $pedido;
}
?>