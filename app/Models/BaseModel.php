<?php

declare(strict_types=1);

namespace App\Models;

use Config\Database;
use PDO;

abstract class BaseModel
{
    protected PDO $pdo;
    protected string $tabela;

    // Toda classe filha que for instanciada já ganha a conexão automaticamente
    public function __construct()
    {
        $this->pdo = Database::getConexao();
    }

    // Busca qualquer registro pelo ID usando o nome da tabela da classe filha
    public function buscarPorId(int $id): ?array
    {
        $sql = "SELECT * FROM {$this->tabela} WHERE id = :id LIMIT 1";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        $dados = $stmt->fetch();
        return $dados !== false ? $dados : null;
    }

    // Exclui qualquer registro pelo ID
    public function excluir(int $id): bool
    {
        $sql = "DELETE FROM {$this->tabela} WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);

        return $stmt->execute() && $stmt->rowCount() > 0;
    }
}