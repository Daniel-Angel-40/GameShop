<?php
if(session_status() === PHP_SESSION_NONE) {

  ini_set("session.use_strict_mode", "1");

  session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'httponly' => true,
    'samesite' => 'Lax',
    'secure' => isset($_SERVER['HTTPS']),
  ]);

  session_start();
}
// Nombre del sitio web y eslogan
const SITE_NAME = "GameShop";
const SITE_SLOGAN = "Los mejores videojuegos al mejor precio";
const SITE_VERSION = 1.0;

// Email de contacto
const SITE_EMAIL = "info@gameshop.es";

// Configuracion del carrito (UD3)
const IVA = 0.21;
const ENVIO_GRATIS_DESDE = 30;

// Para cuando nuestra web esta en subcarpeta
const BASE_URL = "http://localhost/gameshop";

const COSTE_ENVIO = 4.95; // € por pedido
const MAX_POR_PRODUCTO = 10; // unidades maximas de un mismo juego

const PAGINAS_VOLVER = ['catalogo.php', 'carrito.php', 'checkout.php'];

const DB_HOST = 'localhost';
const DB_NAME = 'gameshop';
const DB_USER = 'gameshop';
const DB_PASS = 'gameshop1234';
?>