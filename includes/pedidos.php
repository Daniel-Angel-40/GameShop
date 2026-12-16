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
            $p = $l['producto'];

            $restarStock->execute([$l['cantidad'], $p['id'], $l['cantidad']]);

            if ($restarStock->rowCount() === 0){
                throw new RuntimeException("No queda stock suficiente de " . $p['nombre']);
            }

            $insertarLinea->execute([$pedidoId, $p['id'], $l['cantidad'], $l['unitario']]);
        }

        $pdo->commit();
        return $pedidoId;


    } catch (\Throwable $e) {
        $pdo->rollBack();

        throw $e;
    }
}
?>