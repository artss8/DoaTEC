<?php
// "Minhas doações" do painel (Arthur), incluída por includes/painel.php para o DOADOR.
// Ordenável pelos títulos; o cancelamento vai por POST para doador/processar_doador.php.
if (!defined('BASE_URL')) {
    exit; // não deixa abrir este arquivo direto pela URL
}

$ordem = $_GET['ordem'] ?? 'data';
$doacoes = minhas_doacoes(usuario_id(), $ordem);
?>

<section class="faixa-historico">
    <p class="rotulo">Seu histórico</p>
    <h2 class="titulo-secao">Minhas doações</h2>
    <p class="texto-suave">Acompanhe suas intenções e entregas.</p>

    <?php if (!$doacoes): ?>
        <?= aviso_vazio('Você ainda não registrou doações.') ?>
    <?php else: ?>
        <div class="card">
            <div class="table-responsive">
                <table class="table tabela-doatec">
                    <thead>
                        <tr>
                            <th><?= link_ordenar('Campanha', 'campanha', $ordem) ?></th>
                            <th><?= link_ordenar('Item', 'item', $ordem) ?></th>
                            <th>Quantidade prometida</th>
                            <th><?= link_ordenar('Data', 'data', $ordem) ?></th>
                            <th><?= link_ordenar('Situação', 'status', $ordem) ?></th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($doacoes as $doacao): ?>
                            <tr>
                                <td><?= e($doacao['titulo_campanha']) ?></td>
                                <td>
                                    <span class="item-tabela">
                                        <span class="icone-item icone-laranja icone-pequeno"><img src="<?= e(BASE_URL) ?>/assets/img/icone-item.svg" alt=""></span>
                                        <strong><?= e($doacao['nome_item']) ?></strong>
                                    </span>
                                </td>
                                <td><?= numero($doacao['qtd_prometida']) ?> <?= e($doacao['unidade_medida']) ?></td>
                                <td><?= date('d/m/Y', strtotime($doacao['dt_intencao'])) ?></td>
                                <td><?= badge_status($doacao['status_doacao']) ?></td>
                                <td>
                                    <?php if ($doacao['status_doacao'] === 'PENDENTE'): ?>
                                        <?= botao_acao('Cancelar intenção', 'doador/processar_doador.php',
                                            ['acao' => 'cancelar', 'id_doacao' => $doacao['id_doacao'], 'id_campanha' => (int) ($campanha['id_campanha'] ?? 0)],
                                            'link link-cancelar', 'Cancelar esta intenção de doação?') ?>
                                    <?php else: ?>
                                        <span class="texto-suave">—</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>
</section>
