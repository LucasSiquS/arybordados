<?php
/**
 * Ponto de entrada principal da aplicação
 * Utiliza o Router para interpretar URIs e servir as páginas apropriadas
 */

if (session_status() !== PHP_SESSION_ACTIVE) {
    @session_start();
}

// Carregar configurações de segurança
require_once __DIR__ . '/config/config_security.php';

// Carregar configurações
$_SESSION['config'] = require __DIR__ . '/config/app_config.php';
$_SESSION['route'] = require __DIR__ . '/config/routes.php';

// Carregar e usar o Router
require_once __DIR__ . '/app/core/Router.php';

$uri = $_GET['uri'] ?? '/';
(new app\core\Router())->get($uri);

