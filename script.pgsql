USE sistema_empresa;
-- Entre no banco (no PostgreSQL use: \c sistema_empresa)

-- 1. Cria a tabela de técnicos
CREATE TABLE tecnicos (
    id SERIAL PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    especialidade VARCHAR(100) NOT NULL,
    ativo BOOLEAN NOT NULL DEFAULT TRUE
);

-- 2. Cria (ou altera) a tabela de chamados com a chave estrangeira
CREATE TABLE chamados (
    id SERIAL PRIMARY KEY,
    titulo VARCHAR(150) NOT NULL,
    descricao TEXT,
    status VARCHAR(30) NOT NULL DEFAULT 'Aberto',
    tecnico_id INT NULL REFERENCES tecnicos(id) ON DELETE SET NULL
);

-- 3. Insere dados para podermos testar os filtros e o JOIN
INSERT INTO tecnicos (nome, especialidade, ativo) VALUES
('Carlos Silva', 'Redes', TRUE),
('Mariana Costa', 'Sistemas', TRUE),
('Rafael Oliveira', 'Suporte N1', FALSE);

INSERT INTO chamados (titulo, descricao, status, tecnico_id) VALUES
('Sem internet', 'Cabo desconectado no RH', 'Aberto', 1),
('Sistema lento', 'Lentidão ao emitir nota', 'Em Andamento', 2),
('Mouse quebrado', 'Botão esquerdo falhando', 'Concluido', NULL);

ALTER TABLE chamados 
ADD COLUMN prioridade VARCHAR(20) NOT NULL DEFAULT 'Media';
