<?php

$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));

// Se o arquivo existir fisicamente na pasta public/, entrega ele normalmente
if ($uri !== '/' && file_exists(__DIR__ . $uri)) {
    return false;
}

// Caso contrário, repassa a rota para o Front Controller
require_once __DIR__ . '/index.php';