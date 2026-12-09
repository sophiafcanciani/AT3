<?php

declare(strict_types=1);

namespace Config;

use PDO;
use PDOException;
use RuntimeException;

class Database
{
    private static ?PDO $instancia = null;

    // Construtor privado impede que façam "new Database()" fora desta classe
    private function __construct() {}

    public static function getConexao(): PDO
    {
        if (self::$instancia === null) {
            // Ajuste para 'mysql' se estiver usando MySQL/XAMPP
            $dsn  = "pgsql:host=192.168.10.43;port=5432;dbname=sistema_empresa";
            $user = "postgres";
            $pass = "devtec2026";

            try {
                self::$instancia = new PDO($dsn, $user, $pass, [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Lança erros claros
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Retorna arrays associativos
                    PDO::ATTR_EMULATE_PREPARES   => false,                  // Segurança real contra SQL Injection
                ]);
            } catch (PDOException $e) {
                throw new RuntimeException("Erro real do PDO: " . $e->getMessage());
            }
        }

        return self::$instancia;
    }
}
