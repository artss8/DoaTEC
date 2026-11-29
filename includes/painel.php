<?php
/*
 * DoaTEC — includes/painel.php
 * Dono: Arthur (visual) · FRONT PRONTO · incluído só pelo index.php
 *
 * PAINEL ÚNICO (igual ao Figma). A mesma tela para todo mundo; o que muda
 * é o perfil:
 *
 *   1. Hero da campanha: status, título, descrição, ponto de entrega e
 *      horário à esquerda; imagem da campanha à direita.
 *   2. "O que falta doar?": um card por item (meta, recebido, falta, barra).
 *      - Doador: botão "Quero doar" (vai para doador/doar.php)
 *      - Visitante: botão "Entrar para doar"
 *   3. Seção do perfil (cada arquivo é de uma pessoa):
 *      DOADOR      -> doador/secao_painel.php       (Arthur)
 *      ORGANIZADOR -> organizador/secao_painel.php  (Rhyan)
 *      ADMIN       -> admin/secao_painel.php        (Riva)
 *                     + organizador/secao_painel.php
 *
 * #ToDo (back)
 *    [ ] quando campanha_atual(), pontos_da_campanha() e total_por_item()
 *        existirem, apagar os blocos TEMPORÁRIOS abaixo
 */

$perfil = usuario_logado()['perfil_usuario'] ?? null;

// ---------------------------------------------------------------------------
// DADOS DA CAMPANHA
// Se a função do back já existe, usa ela. Senão, usa os dados TEMPORÁRIOS
// do protótipo do Figma (só para montar o front).
// Regra: se a campanha é temporária, pontos e itens também são temporários
// (assim nunca aparece título de mentira com itens do banco).
// ---------------------------------------------------------------------------
$temporario = !function_exists('campanha_atual');

if (!$temporario) {
    $campanha = campanha_atual();
} else {
    // TEMPORÁRIO (front)
    $campanha = [
        'id_campanha'        => 1,
        'titulo_campanha'    => 'Arrecadação de Leite',
        'descricao_campanha' => 'Doe leite e ajude a fortalecer a alimentação de famílias atendidas por instituições de Araraquara.',
        'img_campanha'       => null,
        'status_campanha'    => 'ATIVA',
    ];
}

$pontos = [];
$itens  = [];
if ($campanha) {
    if (!$temporario && function_exists('pontos_da_campanha')) {
        $pontos = pontos_da_campanha($campanha['id_campanha']);
    } elseif ($temporario) {
        // TEMPORÁRIO (front)
        $pontos = [
            ['nome_ponto' => 'Recepção da Fatec Araraquara', 'horario_entrega' => 'das 9h às 17h'],
        ];
    }

    if (!$temporario && function_exists('total_por_item')) {
        $itens = total_por_item($campanha['id_campanha'], 'nome');
    } elseif ($temporario) {
        // TEMPORÁRIO (front)
        $itens = [
            ['id_item' => 1, 'nome_item' => 'Leite integral',    'unidade_medida' => 'litros', 'meta_item' => 150, 'qtd_arrecadada' => 84, 'qtd_faltante' => 66],
            ['id_item' => 2, 'nome_item' => 'Leite sem lactose', 'unidade_medida' => 'litros', 'meta_item' => 60,  'qtd_arrecadada' => 26, 'qtd_faltante' => 34],
            ['id_item' => 3, 'nome_item' => 'Leite em pó',       'unidade_medida' => 'latas',  'meta_item' => 40,  'qtd_arrecadada' => 18, 'qtd_faltante' => 22],
        ];
    }
}

// Textos do status da campanha (o badge do Figma é "Campanha ativa")
$status_texto = ['ATIVA' => 'Campanha ativa', 'PAUSADA' => 'Campanha pausada', 'ENCERRADA' => 'Campanha encerrada'];
?>

<?php if (!$campanha): ?>
    <?= aviso_vazio('Nenhuma campanha no momento.') ?>
<?php else: ?>

    <!-- 1. HERO DA CAMPANHA -->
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
            <?php endforeach; ?>

            <?php if ($perfil === 'ORGANIZADOR' || $perfil === 'ADMIN'): ?>
                <div class="acoes mt-4">
                    <?= botao_link('Relatório de arrecadação', 'organizador/relatorio.php', 'outline-primary') ?>
                    <?php if ($perfil === 'ADMIN'): ?>
                        <?= botao_link('Nova campanha', 'admin/campanha.php') ?>
                        <?= botao_link('Usuários e perfis', 'usuarios/perfis.php', 'outline-primary') ?>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="col-lg-6">
            <?= imagem_campanha($campanha['img_campanha']) ?>
        </div>
    </section>

    <!-- 2. O QUE FALTA DOAR -->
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
                                <?php if ($i % 2 == 0): ?>
                                    <span class="icone-item icone-laranja"><img src="<?= e(BASE_URL) ?>/assets/img/icone-item.svg" alt=""></span>
                                <?php else: ?>
                                    <span class="icone-item icone-verde"><img src="<?= e(BASE_URL) ?>/assets/img/icone-item-verde.svg" alt=""></span>
                                <?php endif; ?>
                            </div>

                            <div class="card-item-numeros">
                                <p>
                                    <span class="numero-grande"><?= numero($item['qtd_arrecadada']) ?></span>
                                    <small class="texto-suave">de <?= numero($item['meta_item']) ?> recebidos</small>
                                </p>
                                <span class="texto-faltam"><?= numero($item['qtd_faltante']) ?> faltam</span>
                            </div>

                            <?= barra_progresso($item['qtd_arrecadada'], $item['meta_item'], true) ?>

                            <?php if ($perfil === 'DOADOR' && $campanha['status_campanha'] === 'ATIVA'): ?>
                                <?= botao_link('Quero doar →', 'doador/doar.php?id_item=' . (int) $item['id_item'], 'outline-primary w-100') ?>
                            <?php elseif ($perfil === null): ?>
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
// 3. Seção específica do perfil (cada arquivo é de uma pessoa).
if ($perfil === 'DOADOR') {
    require __DIR__ . '/../doador/secao_painel.php';
} elseif ($perfil === 'ORGANIZADOR') {
    require __DIR__ . '/../organizador/secao_painel.php';
} elseif ($perfil === 'ADMIN') {
    require __DIR__ . '/../admin/secao_painel.php';
    require __DIR__ . '/../organizador/secao_painel.php';
}
