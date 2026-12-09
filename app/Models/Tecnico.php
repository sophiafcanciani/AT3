<?php

declare(strict_types=1);

namespace App\Models;

use InvalidArgumentException;
use PDO;

class Tecnico extends BaseModel
{
    protected string $tabela = 'tecnicos';

    // Retorna apenas os técnicos que estão trabalhando (ativo = true)
    public function listarAtivos(): array
    {
        $sql = "SELECT id, nome, especialidade 
                FROM {$this->tabela} 
                WHERE ativo = TRUE 
                ORDER BY nome ASC";

        return $this->pdo->query($sql)->fetchAll();
    }

    // Valida os dados (regra de domínio) e insere com Prepared Statement
    public function criar(string $nome, string $especialidade): bool
    {
        if (trim($nome) === '' || trim($especialidade) === '') {
            throw new InvalidArgumentException("Nome e especialidade são obrigatórios.");
        }

        $sql = "INSERT INTO {$this->tabela} (nome, especialidade, ativo) 
                VALUES (:nome, :especialidade, TRUE)";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':nome', trim($nome), PDO::PARAM_STR);
        $stmt->bindValue(':especialidade', trim($especialidade), PDO::PARAM_STR);

        return $stmt->execute();
    }
}