<?php

declare(strict_types=1);

namespace App\Controllers;

use RuntimeException;

abstract class BaseController
{
    protected function render(string $view, array $dados = []): void
    {
        $caminhoView = __DIR__ . '/../Views/' . $view . '.php';

        if (!file_exists($caminhoView)) {
            throw new RuntimeException("View '{$view}' não encontrada.");
        }

        // Transforma as chaves do array em variáveis locais para a View
        extract($dados);

        require $caminhoView;
    }

    protected function redirect(string $url, int $statusCode = 302): void
    {
        header("Location: {$url}", true, $statusCode);
        exit;
    }

    protected function jsonResponse(array $dados, int $statusCode = 200): void
    {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($dados, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        exit;
    }

    protected function setFlash(string $chave, mixed $valor): void
    {
        $_SESSION[$chave] = $valor;
    }

    protected function getFlash(string $chave, mixed $padrao = null): mixed
    {
        if (!isset($_SESSION[$chave])) {
            return $padrao;
        }

        $valor = $_SESSION[$chave];
        unset($_SESSION[$chave]);
        return $valor;
    }
}