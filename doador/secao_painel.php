<?php
/*
 * DoaTEC — doador/secao_painel.php
 * Dono: Arthur · PRONTO · incluído por includes/painel.php
 * Aparece para: DOADOR
 *
 * Faixa "Seu histórico / Minhas doações" do Figma: tabela com as doações do
 * usuário logado e o link "Cancelar intenção" nas que ainda estão pendentes
 * (envia acao=cancelar para doador/processar_doador.php).
 */

if (!defined('BASE_URL')) {
    exit; // não deixa abrir este arquivo direto pela URL
}

// Mais recentes primeiro
$doacoes = minhas_doacoes(usuario_id(), 'data');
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
                    <tr>
                        <th>Item</th>
                        <th>Quantidade prometida</th>
                        <th>Situação</th>
                        <th>Ações</th>
                    </tr>
                    <?php foreach ($doacoes as $doacao): ?>
                        <tr>
                            <td>
                                <span class="item-tabela">
                                    <span class="icone-item icone-laranja icone-pequeno"><img src="<?= e(BASE_URL) ?>/assets/img/icone-item.svg" alt=""></span>
                                    <strong><?= e($doacao['nome_item']) ?></strong>
                                </span>
                            </td>
                            <td><?= numero($doacao['qtd_prometida']) ?> <?= e($doacao['unidade_medida']) ?></td>
                            <td><?= badge_status($doacao['status_doacao']) ?></td>
                            <td>
                                <?php if ($doacao['status_doacao'] === 'PENDENTE'): ?>
                                    <?= botao_acao('Cancelar intenção', 'doador/processar_doador.php',
                                        ['acao' => 'cancelar', 'id_doacao' => $doacao['id_doacao']],
                                        'link link-cancelar', 'Cancelar esta intenção de doação?') ?>
                                <?php else: ?>
                                    <span class="texto-suave">—</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            </div>
        </div>
    <?php endif; ?>
</section>
