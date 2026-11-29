<?php
/*
 * DoaTEC — organizador/relatorio.php
 * Dono: Rhyan (Pessoa 4) · Tipo: página de relatório ordenável
 * Acesso: ORGANIZADOR, ADMIN
 *
 * Exibe a arrecadação por item usando exclusivamente total_por_item(),
 * garantindo números idênticos aos do painel principal.
 *
 * #ToDo
 *    [ ] conferir que o relatório bate com o painel do doador no teste dos cobertores
 *    [ ] tirar o print desta tela para o manual
 */

require __DIR__ . '/../includes/iniciar.php';
exigir_perfil('ORGANIZADOR', 'ADMIN');

$id_campanha = (int) ($_GET['id_campanha'] ?? 0);
if ($id_campanha > 0 && function_exists('repo_campanha_por_id')) {
    $campanha = repo_campanha_por_id($id_campanha);
} else {
    $campanha = function_exists('campanha_atual') ? campanha_atual() : null;
}

$ordem = $_GET['ordem'] ?? 'nome';
if (!is_string($ordem) || !in_array($ordem, ['nome', 'falta'], true)) {
    $ordem = 'nome';
}

$itens = $campanha ? total_por_item($campanha['id_campanha'], $ordem) : [];

$titulo_pagina = $campanha
    ? 'Relatório de arrecadação — ' . $campanha['titulo_campanha']
    : 'Relatório de arrecadação';

require __DIR__ . '/../includes/header.php';
?>

<div class="pagina-cabecalho">
    <p class="rotulo">Relatório</p>
    <h1><?= e($titulo_pagina) ?></h1>
    <p class="texto-suave">Somente doações confirmadas entram em recebido; itens a caminho ainda aguardam entrega.</p>
    <div class="acoes mt-3 d-print-none">
        <button type="button" class="btn btn-primary" onclick="window.print()">Imprimir</button>
        <?= botao_link('Voltar', 'index.php', 'outline-primary') ?>
    </div>
</div>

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
