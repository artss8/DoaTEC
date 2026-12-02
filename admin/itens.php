<?php
// Itens e metas de uma campanha (?id_campanha=), só para ADMIN. Dono: Pedro Riva.
require __DIR__ . '/../includes/iniciar.php';
exigir_perfil('ADMIN');

$id_campanha = (int) ($_GET['id_campanha'] ?? 0); // prevenção de ataque
$campanha = repo_campanha_por_id($id_campanha);
if (!$campanha || $campanha['status_campanha'] === 'ENCERRADA') {
    mensagem('Esta campanha não existe ou já foi encerrada.', 'danger');
    ir_para('index.php');
}
$itens = repo_itens_da_campanha($id_campanha);

$titulo_pagina = 'Itens e metas';
require __DIR__ . '/../includes/header.php';
?>

<div class="pagina-cabecalho">
    <p class="rotulo">Administração</p>
    <h1>Itens e metas</h1>
    <p class="texto-suave">Campanha: <strong><?= e($campanha['titulo_campanha']) ?></strong></p>
</div>

<section class="secao">
    <h2 class="card-titulo">Itens cadastrados</h2>
    <?php if (!$itens): ?>
        <?= aviso_vazio('Nenhum item nesta campanha.') ?>
    <?php else: ?>
        <div class="card">
            <div class="table-responsive">
                <table class="table tabela-doatec">
                    <thead>
                        <tr>
                            <th>Item</th>
                            <th>Unidade</th>
                            <th>Meta</th>
                            <th class="text-end">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($itens as $linha): ?>
                            <tr>
                                <td><strong><?= e($linha['nome_item']) ?></strong></td>
                                <td><?= e($linha['unidade_medida']) ?></td>
                                <td><?= numero($linha['meta_item']) ?></td>
                                <td class="text-end">
                                    <?= botao_acao('Remover', 'admin/processar_admin.php',
                                        ['acao' => 'remover_item', 'id_campanha' => $id_campanha, 'id_item' => $linha['id_item']],
                                        'outline-danger', 'Remover este item da campanha?') ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>
</section>

<div class="card">
    <div class="card-body">
        <h2 class="card-titulo">Adicionar item à campanha</h2>
        <form action="<?= e(BASE_URL) ?>/admin/processar_admin.php" method="post">
            <input type="hidden" name="acao" value="salvar_item">
            <input type="hidden" name="id_campanha" value="<?= $id_campanha ?>">

            <div class="row">
                <div class="col-md-5 mb-3">
                    <label class="form-label" for="nome_item">Nome do item</label>
                    <input class="form-control" type="text" id="nome_item" name="nome_item" maxlength="80" required placeholder="Ex.: Cobertor">
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label" for="unidade_medida">Unidade de medida</label>
                    <select class="form-select" id="unidade_medida" name="unidade_medida" required>
                        <?php foreach (unidades_medida() as $unidade): ?>
                            <option value="<?= e($unidade) ?>"><?= e(ucfirst($unidade)) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label" for="meta_item">Meta de arrecadação</label>
                    <input class="form-control" type="number" id="meta_item" name="meta_item" min="1" max="100000" step="1" required placeholder="Ex.: 50">
                    <div class="form-text">Número inteiro de 1 a 100.000.</div>
                </div>
            </div>

            <div class="acoes">
                <button class="btn btn-primary" type="submit">Salvar item</button>
                <?= botao_link('Voltar ao painel', 'index.php', 'outline-primary') ?>
            </div>
        </form>
        <p class="texto-suave small mt-3 mb-0">Para mudar a meta, salve o mesmo item com a meta nova.</p>
    </div>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
