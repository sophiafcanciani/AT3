<?php
/** @var array $chamados */
/** @var ?string $sucesso */
/** @var ?string $erro */
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>LogiTech - Chamados</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; }
        .alert-ok { background: #d4edda; color: #155724; padding: 10px; margin-bottom: 15px; border-radius: 4px; }
        .alert-err { background: #f8d7da; color: #721c24; padding: 10px; margin-bottom: 15px; border-radius: 4px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background: #f4f4f4; }
        form.inline { display: inline; }
    </style>
</head>
<body>
    <h2>Controle de Chamados - LogiTech</h2>

    <?php if (!empty($sucesso)): ?>
        <div class="alert-ok"><?= htmlspecialchars($sucesso) ?></div>
    <?php endif; ?>

    <?php if (!empty($erro)): ?>
        <div class="alert-err"><?= htmlspecialchars($erro) ?></div>
    <?php endif; ?>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Título</th>
                <th>Prioridade</th>
                <th>Status</th>
                <th>Técnico</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($chamados as $c): ?>
                <tr>
                    <td><?= (int) $c['id'] ?></td>
                    <td><?= htmlspecialchars($c['titulo']) ?></td>
                    <td><?= htmlspecialchars($c['prioridade']) ?></td>
                    <td><strong><?= htmlspecialchars($c['status']) ?></strong></td>
                    <td><?= htmlspecialchars($c['tecnico_responsavel']) ?></td>
                    <td>
                        <a href="/chamado/editar/<?= (int) $c['id'] ?>">Editar</a> |
                        <form class="inline" action="/chamado/excluir" method="POST" onsubmit="return confirm('Deseja excluir este chamado?');">
                            <input type="hidden" name="id" value="<?= (int) $c['id'] ?>">
                            <button type="submit">Excluir</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>