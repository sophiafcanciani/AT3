<?php

declare(strict_types=1);

namespace App\Models;

use InvalidArgumentException;
use PDO;

class Chamado extends BaseModel
{
    protected string $tabela = 'chamados';

    public const STATUS_PERMITIDOS = ['Aberto', 'Em Andamento', 'Concluido'];
    public const PRIORIDADES_PERMITIDAS = ['Baixa', 'Media', 'Alta'];

    public function listarTodos(): array
    {
        $sql = "SELECT 
                    c.id,
                    c.titulo,
                    c.descricao,
                    c.prioridade,
                    c.status,
                    COALESCE(t.nome, 'Sem técnico atribuído') AS tecnico_responsavel
                FROM {$this->tabela} c
                LEFT JOIN tecnicos t ON c.tecnico_id = t.id
                ORDER BY c.id DESC";

        return $this->pdo->query($sql)->fetchAll();
    }

    public function atualizar(
        int $id,
        string $titulo,
        string $descricao,
        string $prioridade,
        string $status
    ): bool {
        if (!in_array($status, self::STATUS_PERMITIDOS, true)) {
            throw new InvalidArgumentException("Status inválido.");
        }

        if (!in_array($prioridade, self::PRIORIDADES_PERMITIDAS, true)) {
            throw new InvalidArgumentException("Prioridade inválida.");
        }

        $sql = "UPDATE {$this->tabela} 
                SET titulo = :titulo,
                    descricao = :descricao,
                    prioridade = :prioridade,
                    status = :status
                WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':titulo', $titulo, PDO::PARAM_STR);
        $stmt->bindValue(':descricao', $descricao, PDO::PARAM_STR);
        $stmt->bindValue(':prioridade', $prioridade, PDO::PARAM_STR);
        $stmt->bindValue(':status', $status, PDO::PARAM_STR);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);

        return $stmt->execute();
    }
}