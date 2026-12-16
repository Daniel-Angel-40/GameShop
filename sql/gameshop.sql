DROP DATABASE IF EXISTS gameshop;
CREATE DATABASE gameshop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE gameshop;

CREATE TABLE productos (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 nombre VARCHAR(100) NOT NULL,
 plataforma VARCHAR(20) NOT NULL,
 genero VARCHAR(30) NOT NULL,
 precio DECIMAL(6,2) NOT NULL, 
 descuento TINYINT UNSIGNED NOT NULL DEFAULT 0, 
 valoracion TINYINT UNSIGNED NOT NULL DEFAULT 0,
 emoji VARCHAR(10) NOT NULL DEFAULT '🎮',
 stock INT UNSIGNED NOT NULL DEFAULT 0,
 lanzamiento DATE NULL,
 destacado BOOLEAN NOT NULL DEFAULT FALSE,
 descripcion VARCHAR(300),
 CHECK (descuento <= 100)
) ENGINE=InnoDB;

CREATE TABLE usuarios (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    rol ENUM('cliente', 'admin') DEFAULT 'cliente',
    creado DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE pedidos (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT UNSIGNED NOT NULL,
    total DECIMAL(8,2) NOT NULL,
    gastos_envio DECIMAL(5,2) DEFAULT 0,
    nombre VARCHAR(50) NOT NULL,
    direccion VARCHAR(150) NOT NULL,
    ciudad VARCHAR(60) NOT NULL,
    cp CHAR(5) NOT NULL,
    estado ENUM('pendiente', 'enviado', 'entregado', 'cancelado') DEFAULT 'pendiente',
    creado DATETIME DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_pedido_usuario FOREIGN KEY(usuario_id) REFERENCES usuarios(id)
) ENGINE=InnoDB;

CREATE TABLE pedido_detalle (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    pedido_id INT UNSIGNED NOT NULL,
    producto_id INT UNSIGNED NOT NULL,
    cantidad TINYINT UNSIGNED NOT NULL,
    precio_unitario DECIMAL(6,2) NOT NULL,
    CONSTRAINT fk_pedido_detalle_pedidos FOREIGN KEY(pedido_id) REFERENCES pedidos(id) ON DELETE CASCADE,
    CONSTRAINT fk_pedido_detalle_productos FOREIGN KEY(producto_id) REFERENCES productos(id) ON DELETE RESTRICT
) ENGINE=InnoDB;




INSERT INTO productos (id, nombre, plataforma, genero, precio, descuento,
valoracion, emoji, stock, lanzamiento, destacado) VALUES
(1, 'Zelda: Tears of the Kingdom', 'Switch', 'Aventura', 59.99, 20, 5, '🧝', 4,
'2023-05-12', TRUE),
(2, 'Elden Ring', 'PS5', 'RPG', 49.99, 0, 5, '⚔️', 12, '2022-02-25', TRUE),
(3, 'Hades II', 'PC', 'Roguelike', 29.99, 0, 5, '🧙', 2, '2025-09-25', FALSE),
(4, 'Mario Kart World', 'Switch', 'Carreras', 79.99, 10, 5, '🍄', 0, '2025-06-05', TRUE),
(5, 'Baldur''s Gate 3', 'PC', 'RPG', 49.99, 25, 5, '🎲', 7, '2023-08-03', FALSE),
(6, 'Forza Horizon 5', 'Xbox', 'Carreras', 39.99, 0, 5, '⚔️', 0, '2021-11-09',
FALSE),
(7, 'EA Sports FC 26', 'PS5', 'Deportes', 79.99, 0, 3, '⚽', 20, '2025-09-26',
TRUE),
(8, 'Hollow Knight: Silksong', 'PC', 'Aventura', 19.99, 0, 4, '🎯', 15, '2025-09-04', FALSE);


-- Administrador para el E5 (panel de control). Contraseña: Admin1234
INSERT INTO usuarios (nombre, email, password, rol) VALUES
('Administrador', 'admin@gameshop.es',
'$2y$10$D.6b9aM7f9GY/Ye479ka7uRixBwYhtw6mLqQ6z.Xx8IpvtsCjiniu', 'admin');

-- Usuario exclusivo de gameshop
CREATE USER 'gameshop'@'localhost' IDENTIFIED BY 'gameshop1234';
GRANT SELECT, INSERT, UPDATE, DELETE ON gameshop.* TO 'gameshop'@'localhost';