<?php
/*
 * DoaTEC — organizador/secao_painel.php
 * Dono: Rhyan (Pessoa 4) · Tipo: seção do painel (incluída por includes/painel.php)
 * Aparece para: ORGANIZADOR e ADMIN
 *
 * Exibe:
 *   1. Card "Entregas aguardando confirmação" com formulário para confirmar a quantidade recebida
 *   2. Card "Imagem da campanha" para enviar, substituir ou remover a imagem
 *
 * #ToDo
 *    [ ] tirar o print desta seção para o manual após integrar com admin/ e doador/
 */

if (!defined('BASE_URL')) {
    exit; // não deixa abrir este arquivo direto pela URL
}

if (empty($campanha)) {
    return;
}

$id_campanha_painel = (int) $campanha['id_campanha'];
$entregas_pendentes = pendentes($id_campanha_painel);
$tem_imagem = !empty($campanha['img_campanha']);
?>

<section class="secao">
<p class="rotulo">Recebimentos</p>
<h2 class="titulo-secao">Entregas aguardando confirmação</h2>
<p class="texto-suave">Confira a quantidade que chegou ao ponto de coleta. Só o que for confirmado entra no total.</p>

<div class="card">
    <div class="card-body">
        <?php if (!$entregas_pendentes): ?>
            <?= aviso_vazio('Nenhuma entrega aguardando confirmação no momento.') ?>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table tabela-doatec">
                    <thead>
                        <tr>
                            <th>Doador</th>
                            <th>Item</th>
                            <th>Prometido</th>
                            <th>Data</th>
                            <th>Confirmar recebimento</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($entregas_pendentes as $entrega): ?>
                            <?php
                            $timestamp_intencao = !empty($entrega['dt_intencao']) ? strtotime((string) $entrega['dt_intencao']) : false;
                            $data_intencao = $timestamp_intencao !== false ? date('d/m/Y H:i', $timestamp_intencao) : '—';
                            ?>
                            <tr>
                                <td><?= e($entrega['nome_usuario']) ?></td>
                                <td><?= e($entrega['nome_item']) ?></td>
                                <td><?= numero($entrega['qtd_prometida']) ?> <?= e($entrega['unidade_medida']) ?></td>
                                <td><?= e($data_intencao) ?></td>
                                <td>
                                    <form method="post" action="<?= e(BASE_URL) ?>/organizador/processar_organizador.php" class="acoes">
                                        <input type="hidden" name="acao" value="confirmar">
                                        <input type="hidden" name="id_doacao" value="<?= (int) $entrega['id_doacao'] ?>">
                                        <input type="number"
                                               name="qtd_recebida"
                                               class="form-control form-control-sm w-auto"
                                               min="1"
                                               step="1"
                                               value="<?= (int) $entrega['qtd_prometida'] ?>"
                                               aria-label="Quantidade recebida"
                                               required>
                                        <button type="submit" class="btn btn-sm btn-primary">Confirmar recebimento</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
</section>

<section class="secao">
<p class="rotulo">Campanha</p>
<h2 class="titulo-secao">Imagem da campanha</h2>
<p class="texto-suave">Formatos aceitos: JPG, PNG ou WEBP (máximo de 2 MB). A imagem aparece no topo do painel.</p>

<div class="card">
    <div class="card-body">
        <form method="post" action="<?= e(BASE_URL) ?>/organizador/processar_organizador.php" enctype="multipart/form-data" class="row g-3 align-items-end">
            <input type="hidden" name="acao" value="enviar_imagem">
            <input type="hidden" name="id_campanha" value="<?= $id_campanha_painel ?>">
            <div class="col-md-8">
                <label for="imagem-campanha" class="form-label">Arquivo de imagem</label>
                <input type="file" id="imagem-campanha" name="imagem" class="form-control" accept="image/*" required>
            </div>
            <div class="col-md-4 d-flex flex-wrap gap-2">
                <button type="submit" class="btn btn-primary"><?= $tem_imagem ? 'Substituir' : 'Enviar' ?></button>
            </div>
        </form>
        <?php if ($tem_imagem): ?>
            <div class="mt-3">
                <?= botao_acao(
                    'Remover imagem',
                    'organizador/processar_organizador.php',
                    ['acao' => 'remover_imagem', 'id_campanha' => $id_campanha_painel],
                    'danger',
                    'Remover a imagem?'
                ) ?>
            </div>
        <?php endif; ?>
    </div>
</div>
</section>
