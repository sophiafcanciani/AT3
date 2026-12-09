<?php
/** @var array $chamado */
/** @var array $old */
/** @var ?string $erro */
// Se houve erro na tentativa anterior, usa os dados digitados ($old); senão, usa os do banco ($chamado)
$tituloVal     = $old['titulo']     ?? $chamado['titulo'];
$descricaoVal  = $old['descricao']  ?? $chamado['descricao'];
$prioridadeVal = $old['prioridade'] ?? $chamado['prioridade'];
$statusVal     = $old['status']     ?? $chamado['status'];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Editar Chamado #<?= (int) $chamado['id'] ?></title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; max-width: 500px; }
        .alert-err { background: #f8d7da; color: #721c24; padding: 10px; margin-bottom: 15px; border-radius: 4px; }
        label { display: block; margin-top: 12px; font-weight: bold; }
        input, textarea, select { width: 100%; padding: 8px; margin-top: 4px; box-sizing: border-box; }
        button { margin-top: 16px; padding: 10px 16px; cursor: pointer; }
    </style>
</head>
<body>
    <h2>Editar Chamado #<?= (int) $chamado['id'] ?></h2>

    <?php if (!empty($erro)): ?>
        <div class="alert-err"><?= htmlspecialchars($erro) ?></div>
    <?php endif; ?>

    <form action="/chamado/atualizar" method="POST">
        <input type="hidden" name="id" value="<?= (int) $chamado['id'] ?>">

        <label>Título:</label>
        <input type="text" name="titulo" value="<?= htmlspecialchars($tituloVal) ?>">

        <label>Descrição:</label>
        <textarea name="descricao" rows="4"><?= htmlspecialchars($descricaoVal) ?></textarea>

        <label>Prioridade: <?= $chamado['status'] === 'Concluido' ? '(Bloqueada para chamados concluídos)' : '' ?></label>
        <select name="prioridade">
            <?php foreach (['Baixa', 'Media', 'Alta'] as $p): ?>
                <option value="<?= $p ?>" <?= $prioridadeVal === $p ? 'selected' : '' ?>><?= $p ?></option>
            <?php endforeach; ?>
        </select>

        <label>Status:</label>
        <select name="status">
            <?php foreach (['Aberto', 'Em Andamento', 'Concluido'] as $s): ?>
                <option value="<?= $s ?>" <?= $statusVal === $s ? 'selected' : '' ?>><?= $s ?></option>
            <?php endforeach; ?>
        </select>

        <button type="submit">Salvar Alterações</button>
        <a href="/chamado/index" style="margin-left: 10px;">Cancelar</a>
    </form>
</body>
</html>