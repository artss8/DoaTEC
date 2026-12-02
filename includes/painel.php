<?php
// Painel único, incluído pelo index.php (Arthur). A campanha escolhida no seletor (?campanha=) e os
// itens dela aparecem para todos; os botões e a seção de baixo mudam conforme o perfil logado.
if (!defined('BASE_URL')) { exit; }

$perfil = usuario_logado()['perfil_usuario'] ?? null;

$abertas = campanhas_abertas();
$campanha = campanha_atual((int) ($_GET['campanha'] ?? 0)); // prevenção de ataque
if (!$campanha) {
    $campanha = $abertas[0] ?? null; // id inválido ou de campanha encerrada: mostra a padrão
}
$pontos = $campanha ? pontos_da_campanha($campanha['id_campanha']) : [];
$itens = $campanha ? total_por_item($campanha['id_campanha'], 'nome') : [];

$status_texto = ['ATIVA' => 'Campanha ativa', 'PAUSADA' => 'Campanha pausada', 'ENCERRADA' => 'Campanha encerrada'];
?>

<?php if (!$campanha): ?>
    <?= aviso_vazio('Nenhuma campanha no momento.') ?>
    <?php if ($perfil === 'ADMIN'): ?>
        <?php // sem estes botões o admin nunca conseguiria criar a primeira campanha ?>
        <div class="acoes mt-3">
            <?= botao_link('Nova campanha', 'admin/campanha.php') ?>
            <?= botao_link('Usuários e perfis', 'usuarios/perfis.php', 'outline-primary') ?>
        </div>
    <?php endif; ?>
<?php else: ?>

    <?php if (count($abertas) > 1): ?>
        <nav class="mb-4" aria-label="Campanhas abertas">
            <p class="rotulo">Campanhas abertas</p>
            <div class="acoes">
                <?php foreach ($abertas as $aberta): ?>
                    <?php $escolhida = $aberta['id_campanha'] == $campanha['id_campanha']; ?>
                    <a class="btn btn-sm <?= $escolhida ? 'btn-primary' : 'btn-outline-primary' ?>"
                       href="<?= e(BASE_URL) ?>/index.php?campanha=<?= (int) $aberta['id_campanha'] ?>"
                       <?= $escolhida ? 'aria-current="page"' : '' ?>>
                        <?= e($aberta['titulo_campanha']) ?>
                        <?php if ($aberta['status_campanha'] === 'PAUSADA'): ?>
                            <small class="fw-normal opacity-75">pausada</small>
                        <?php endif; ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </nav>
    <?php endif; ?>

    <section class="hero-campanha row g-4 align-items-center">
        <div class="col-lg-6">
            <p class="hero-status">
                <span class="badge-campanha status-<?= e(strtolower($campanha['status_campanha'])) ?>">
                    <?= e($status_texto[$campanha['status_campanha']] ?? $campanha['status_campanha']) ?>
                </span>
                <span class="texto-suave">Fatec Araraquara</span>
            </p>

            <h1 class="titulo-hero"><?= e($campanha['titulo_campanha']) ?></h1>
            <p class="texto-suave hero-descricao"><?= e($campanha['descricao_campanha']) ?></p>

            <?php foreach ($pontos as $ponto): ?>
                <div class="info-entrega">
                    <div class="info-item">
                        <img src="<?= e(BASE_URL) ?>/assets/img/icone-local.svg" alt="">
                        <div>
                            <small>Ponto de entrega</small>
                            <strong><?= e($ponto['nome_ponto']) ?></strong>
                            <span class="texto-suave"><?= e($ponto['endereco_ponto']) ?></span>
                        </div>
                    </div>
                    <div class="info-item">
                        <img src="<?= e(BASE_URL) ?>/assets/img/icone-horario.svg" alt="">
                        <div>
                            <small>Horário</small>
                            <strong><?= e($ponto['horario_entrega']) ?></strong>
                        </div>
                    </div>
                </div>
                <?php if (!empty($ponto['instrucoes_entrega'])): ?>
                    <p class="texto-suave small mt-2 mb-0"><?= e($ponto['instrucoes_entrega']) ?></p>
                <?php endif; ?>
            <?php endforeach; ?>

            <?php if ($perfil === 'ORGANIZADOR' || $perfil === 'ADMIN'): ?>
                <div class="acoes mt-4">
                    <?= botao_link('Relatório de arrecadação', 'organizador/relatorio.php?id_campanha=' . (int) $campanha['id_campanha'], 'outline-primary') ?>
                    <?php if ($perfil === 'ADMIN'): ?>
                        <?= botao_link('Editar campanha', 'admin/campanha.php?id=' . (int) $campanha['id_campanha']) ?>
                        <?= botao_link('Nova campanha', 'admin/campanha.php', 'outline-primary') ?>
                        <?= botao_link('Usuários e perfis', 'usuarios/perfis.php', 'outline-primary') ?>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="col-lg-6">
            <?= imagem_campanha($campanha['img_campanha']) ?>
        </div>
    </section>

    <section class="secao">
        <p class="rotulo">Necessidades da campanha</p>
        <h2 class="titulo-secao">O que falta doar?</h2>
        <p class="texto-suave">Cada contribuição nos aproxima da meta. Escolha um item para ajudar.</p>

        <?php if (!$itens): ?>
            <?= aviso_vazio('Nenhum item cadastrado ainda.') ?>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($itens as $i => $item): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="card card-item">
                            <div class="card-item-topo">
                                <div>
                                    <h3><?= e($item['nome_item']) ?></h3>
                                    <small class="texto-suave"><?= e($item['unidade_medida']) ?></small>
                                </div>
                                <span class="icone-item <?= $i % 2 == 0 ? 'icone-laranja' : 'icone-verde' ?>">
                                    <img src="<?= e(BASE_URL) ?>/assets/img/<?= $i % 2 == 0 ? 'icone-item.svg' : 'icone-item-verde.svg' ?>" alt="">
                                </span>
                            </div>

                            <div class="card-item-numeros">
                                <p>
                                    <span class="numero-grande"><?= numero($item['qtd_arrecadada']) ?></span>
                                    <small class="texto-suave">de <?= numero($item['meta_item']) ?> recebidos</small>
                                </p>
                                <span class="texto-faltam"><?= numero($item['qtd_faltante']) ?> faltam</span>
                            </div>

                            <?= barra_progresso($item['qtd_arrecadada'], $item['meta_item'], true) ?>

                            <?php if ($campanha['status_campanha'] === 'ATIVA' && $perfil === 'DOADOR'): ?>
                                <?= botao_link('Quero doar →', 'doador/doar.php?id_campanha=' . (int) $campanha['id_campanha'] . '&id_item=' . (int) $item['id_item'], 'outline-primary w-100') ?>
                            <?php elseif ($campanha['status_campanha'] === 'ATIVA' && $perfil === null): ?>
                                <?= botao_link('Entrar para doar →', 'usuarios/login.php', 'outline-primary w-100') ?>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

<?php endif; ?>

<?php
// Seção de cada perfil. O admin também vê a do organizador (confirmar entregas e imagem).
if ($perfil === 'DOADOR') {
    require __DIR__ . '/../doador/secao_painel.php';
} elseif ($perfil === 'ORGANIZADOR') {
    require __DIR__ . '/../organizador/secao_painel.php';
} elseif ($perfil === 'ADMIN') {
    require __DIR__ . '/../admin/secao_painel.php';
    require __DIR__ . '/../organizador/secao_painel.php';
}
