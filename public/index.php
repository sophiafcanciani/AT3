<?php

declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 1. Autoloader PSR-4 para App\ e Config\
spl_autoload_register(function (string $classe) {
    $mapa = [
        'App\\'    => __DIR__ . '/../app/',
        'Config\\' => __DIR__ . '/../config/',
    ];

    foreach ($mapa as $prefixo => $diretorio) {
        $tamanho = strlen($prefixo);
        if (strncmp($prefixo, $classe, $tamanho) === 0) {
            $relativa = substr($classe, $tamanho);
            $arquivo = $diretorio . str_replace('\\', '/', $relativa) . '.php';

            if (file_exists($arquivo)) {
                require_once $arquivo;
            }
        }
    }
});

// 2. Leitura da URL limpa (ou fallback para ?url=)
if (isset($_GET['url'])) {
    $url = $_GET['url'];
} else {
    $caminhoUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $url = trim($caminhoUri, '/');
}

$url = !empty($url) ? $url : 'chamado/index';
$partes = explode('/', filter_var($url, FILTER_SANITIZE_URL));

// 3. Chama o Controller, o Método e passa o Parâmetro
$controllerNome = ucfirst(strtolower($partes[0])) . 'Controller';
$metodo         = $partes[1] ?? 'index';
$parametro      = $partes[2] ?? null;

$classeCompleta = "App\\Controllers\\" . $controllerNome;

if (class_exists($classeCompleta)) {
    $controller = new $classeCompleta();

    if (method_exists($controller, $metodo)) {
        if ($parametro !== null) {
            $controller->$metodo($parametro);
        } else {
            $controller->$metodo();
        }
    } else {
        http_response_code(404);
        echo "Erro 404: Método '{$metodo}' não encontrado.";
    }
} else {
    http_response_code(404);
    echo "Erro 404: Controller '{$classeCompleta}' não encontrado.";
}