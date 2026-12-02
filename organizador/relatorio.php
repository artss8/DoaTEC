<?php
// Relatório de arrecadação por item, ordenável por nome ou pelo que mais falta. Dono: Rhyan.
// Os números vêm só de total_por_item(), os mesmos do painel.

require __DIR__ . '/../includes/iniciar.php';
exigir_perfil('ORGANIZADOR', 'ADMIN');

// por id aceita também campanha encerrada (relatório histórico); sem id, a padrão do painel
$id_campanha = (int) ($_GET['id_campanha'] ?? 0);
$campanha = $id_campanha > 0 ? repo_campanha_por_id($id_campanha) : campanha_atual();
$abertas = campanhas_abertas();
$ordem = ($_GET['ordem'] ?? '') === 'falta' ? 'falta' : 'nome';
$itens = $campanha ? total_por_item($campanha['id_campanha'], $ordem) : [];

$titulo_pagina = $campanha
    ? 'Relatório de arrecadação — ' . $campanha['titulo_campanha']
    : 'Relatório de arrecadação';

// o painel não mostra campanha encerrada, então o Voltar dela vai para o painel padrão
$voltar = $campanha && $campanha['status_campanha'] !== 'ENCERRADA'
    ? 'index.php?campanha=' . (int) $campanha['id_campanha']
    : 'index.php';

require __DIR__ . '/../includes/header.php';
?>

<div class="pagina-cabecalho">
    <p class="rotulo">Relatório</p>
    <h1><?= e($titulo_pagina) ?></h1>
    <p class="texto-suave">Somente doações confirmadas entram em recebido; itens a caminho ainda aguardam entrega.</p>
    <div class="acoes mt-3 d-print-none">
        <button type="button" class="btn btn-primary" onclick="window.print()">Imprimir</button>
        <?= botao_link('Voltar', $voltar, 'outline-primary') ?>
    </div>
</div>

<?php if (count($abertas) > 1): ?>
    <nav class="acoes mb-4 d-print-none" aria-label="Campanhas abertas">
        <span class="texto-suave small">Campanhas abertas:</span>
        <?php foreach ($abertas as $aberta): ?>
            <?php $escolhida = $campanha && $aberta['id_campanha'] == $campanha['id_campanha']; ?>
            <a class="btn btn-sm <?= $escolhida ? 'btn-primary' : 'btn-outline-primary' ?>"
               href="?id_campanha=<?= (int) $aberta['id_campanha'] ?>&amp;ordem=<?= $ordem ?>"<?= $escolhida ? ' aria-current="page"' : '' ?>>
                <?= e($aberta['titulo_campanha']) ?>
                <?php if ($aberta['status_campanha'] === 'PAUSADA'): ?><small>(pausada)</small><?php endif; ?>
            </a>
        <?php endforeach; ?>
    </nav>
<?php endif; ?>

<?php if (!$campanha): ?>
    <?= aviso_vazio('Nenhuma campanha encontrada no momento.') ?>
<?php else: ?>
    <div class="card">
        <div class="card-body">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <h2 class="card-titulo mb-0">Situação por item</h2>
                <div class="acoes d-print-none">
                    <span class="texto-suave small">Ordenar:</span>
                    <?= link_ordenar('Por nome', 'nome', $ordem) ?>
                    <span class="texto-suave">|</span>
                    <?= link_ordenar('O que mais falta', 'falta', $ordem) ?>
                </div>
            </div>

            <?php if (!$itens): ?>
                <?= aviso_vazio('Nenhum item cadastrado nesta campanha.') ?>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table tabela-doatec">
                        <thead>
                            <tr>
                                <th>Item</th>
                                <th>Meta</th>
                                <th>Recebido</th>
                                <th>A caminho</th>
                                <th>Falta</th>
                                <th class="w-25">Progresso</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($itens as $item): ?>
                                <tr>
                                    <td><?= e($item['nome_item']) ?></td>
                                    <td><?= numero($item['meta_item']) ?></td>
                                    <td><?= numero($item['qtd_arrecadada']) ?></td>
                                    <td><?= numero($item['qtd_a_caminho']) ?></td>
                                    <td><?= numero($item['qtd_faltante']) ?></td>
                                    <td><?= barra_progresso($item['qtd_arrecadada'], $item['meta_item']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
<?php endif; ?>

<?php require __DIR__ . '/../includes/footer.php'; ?>
