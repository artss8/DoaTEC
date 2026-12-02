<?php
// Seção do organizador no painel: confirmar entregas e cuidar da imagem da campanha. Dono: Rhyan.
// Incluída por includes/painel.php para ORGANIZADOR e ADMIN.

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
    <p class="texto-suave">
        Doações da campanha <strong><?= e($campanha['titulo_campanha']) ?></strong>.
        Confira a quantidade que chegou ao ponto de coleta. Só o que for confirmado entra no total.
    </p>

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
                                <tr>
                                    <td><?= e($entrega['nome_usuario']) ?></td>
                                    <td><?= e($entrega['nome_item']) ?></td>
                                    <td><?= numero($entrega['qtd_prometida']) ?> <?= e($entrega['unidade_medida']) ?></td>
                                    <td><?= date('d/m/Y H:i', strtotime($entrega['dt_intencao'])) ?></td>
                                    <td>
                                        <form method="post" action="<?= e(BASE_URL) ?>/organizador/processar_organizador.php" class="acoes">
                                            <input type="hidden" name="acao" value="confirmar">
                                            <input type="hidden" name="id_doacao" value="<?= (int) $entrega['id_doacao'] ?>">
                                            <input type="hidden" name="id_campanha" value="<?= $id_campanha_painel ?>">
                                            <input type="number" name="qtd_recebida" class="form-control form-control-sm w-auto"
                                                   min="1" max="10000" step="1" value="<?= (int) $entrega['qtd_prometida'] ?>"
                                                   aria-label="Quantidade recebida" required>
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
    <p class="texto-suave">
        A imagem de <strong><?= e($campanha['titulo_campanha']) ?></strong> aparece no topo do painel.
        Formatos aceitos: JPG, PNG ou WEBP (máximo de 2 MB).
    </p>

    <div class="card">
        <div class="card-body">
            <form method="post" action="<?= e(BASE_URL) ?>/organizador/processar_organizador.php" enctype="multipart/form-data" class="row g-3 align-items-end">
                <input type="hidden" name="acao" value="enviar_imagem">
                <input type="hidden" name="id_campanha" value="<?= $id_campanha_painel ?>">
                <div class="col-md-8">
                    <label for="imagem-campanha" class="form-label">Arquivo de imagem</label>
                    <input type="file" id="imagem-campanha" name="imagem" class="form-control" accept=".jpg,.jpeg,.png,.webp" required>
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
