<?php
// Tabela de campanhas do admin, incluída pelo includes/painel.php. Dono: Pedro Riva.
if (!defined('BASE_URL')) {
    exit; // não deixa abrir este arquivo direto pela URL
}

// Aqui não dá para usar $campanha, $itens nem $pontos: o painel e a seção do organizador usam esses nomes.
$ordem = $_GET['ordem'] ?? 'inicio';
$lista = listar_campanhas($ordem);
?>

<section class="secao">
    <p class="rotulo">Administração</p>
    <h2 class="titulo-secao">Campanhas</h2>
    <p class="texto-suave">Gerencie as campanhas, suas metas e o estado da arrecadação.</p>

    <?php if (!$lista): ?>
        <?= aviso_vazio('Nenhuma campanha cadastrada.') ?>
    <?php else: ?>
        <div class="card">
            <div class="table-responsive">
                <table class="table tabela-doatec">
                    <thead>
                        <tr>
                            <th><?= link_ordenar('Título', 'titulo', $ordem) ?></th>
                            <th><?= link_ordenar('Período', 'inicio', $ordem) ?></th>
                            <th><?= link_ordenar('Situação', 'status', $ordem) ?></th>
                            <th class="text-end">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($lista as $linha): ?>
                            <tr>
                                <td>
                                    <?php if ($linha['status_campanha'] === 'ENCERRADA'): ?>
                                        <strong><?= e($linha['titulo_campanha']) ?></strong>
                                    <?php else: // aberta: o título leva para ela no painel ?>
                                        <a href="<?= e(BASE_URL) ?>/index.php?campanha=<?= (int) $linha['id_campanha'] ?>"><?= e($linha['titulo_campanha']) ?></a>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?= date('d/m/Y', strtotime($linha['dt_inicio'])) ?>
                                    <span class="texto-suave">até</span>
                                    <?= $linha['dt_fim'] ? date('d/m/Y', strtotime($linha['dt_fim'])) : 'sem data de fim' ?>
                                </td>
                                <td><?= badge_status($linha['status_campanha']) ?></td>
                                <td class="text-end">
                                    <?php if ($linha['status_campanha'] === 'ENCERRADA'): ?>
                                        <span class="texto-suave">—</span>
                                    <?php else: ?>
                                        <?php $pausada = $linha['status_campanha'] === 'PAUSADA'; ?>
                                        <div class="acoes justify-content-end">
                                            <?= botao_link('Editar', 'admin/campanha.php?id=' . $linha['id_campanha'], 'outline-primary btn-sm') ?>
                                            <?= botao_link('Itens e metas', 'admin/itens.php?id_campanha=' . $linha['id_campanha'], 'outline-primary btn-sm') ?>
                                            <?= botao_acao($pausada ? 'Reabrir' : 'Pausar', 'admin/processar_admin.php',
                                                ['acao' => 'status', 'id_campanha' => $linha['id_campanha'], 'status' => $pausada ? 'ATIVA' : 'PAUSADA'],
                                                'outline-primary') ?>
                                            <?= botao_acao('Encerrar', 'admin/processar_admin.php',
                                                ['acao' => 'status', 'id_campanha' => $linha['id_campanha'], 'status' => 'ENCERRADA'],
                                                'outline-danger', 'Encerrar esta campanha? Ela sai do painel e as entregas pendentes não poderão mais ser confirmadas.') ?>
                                        </div>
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
