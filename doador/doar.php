<?php
// Tela "Doar <item>" (no Figma é um modal). Chega pelo botão "Quero doar" do painel.
// Dono: Arthur. Envia para doador/processar_doador.php (acao=registrar).
require __DIR__ . '/../includes/iniciar.php';
exigir_perfil('DOADOR');

$id_campanha = (int) ($_GET['id_campanha'] ?? 0); // prevenção de ataque
$id_item     = (int) ($_GET['id_item'] ?? 0);

// sem id_campanha na URL vale a campanha padrão do painel
$campanha = campanha_atual($id_campanha);
$id_campanha = $campanha ? (int) $campanha['id_campanha'] : 0;

// pausada não recebe intenção
if (!$campanha || $campanha['status_campanha'] !== 'ATIVA') {
    doador_voltar_ao_painel('A arrecadação está pausada no momento.', $id_campanha);
}

$item = repo_doador_item_da_campanha($id_campanha, $id_item);
if ($item === null) {
    doador_voltar_ao_painel('Escolha um item para doar.', $id_campanha);
}

$pontos = pontos_da_campanha($id_campanha);
if (!$pontos) {
    doador_voltar_ao_painel('Esta campanha ainda não tem ponto de entrega.', $id_campanha);
}

$titulo_pagina = 'Doar ' . $item['nome_item'];
require __DIR__ . '/../includes/header.php';
?>

<div class="card cartao-doar">
    <a class="fechar" href="<?= e(BASE_URL) ?>/index.php?campanha=<?= $id_campanha ?>" aria-label="Voltar">&times;</a>

    <p class="rotulo"><?= e($campanha['titulo_campanha']) ?></p>
    <h1 class="titulo-secao">Doar <?= e(mb_strtolower($item['nome_item'])) ?></h1>
    <p class="texto-suave">Que bom contar com você! Diga quanto pretende levar para organizarmos o recebimento.</p>

    <form action="<?= e(BASE_URL) ?>/doador/processar_doador.php" method="post">
        <input type="hidden" name="acao" value="registrar">
        <input type="hidden" name="id_campanha" value="<?= $id_campanha ?>">
        <input type="hidden" name="id_item" value="<?= (int) $item['id_item'] ?>">

        <label class="form-label" for="quantidade">Quantidade que pretende levar</label>
        <div class="input-group mb-3">
            <input class="form-control" type="number" id="quantidade" name="quantidade" min="1" max="10000" step="1" value="1" required>
            <span class="input-group-text"><?= e($item['unidade_medida']) ?></span>
        </div>

        <?php if (count($pontos) == 1): ?>
            <?php // um ponto só: vai escondido e aparece como texto ?>
            <input type="hidden" name="id_ponto" value="<?= (int) $pontos[0]['id_ponto'] ?>">
            <p class="texto-suave small">
                Entregar em <strong><?= e($pontos[0]['nome_ponto']) ?></strong>, <?= e($pontos[0]['endereco_ponto']) ?>,
                <?= e($pontos[0]['horario_entrega']) ?>.
            </p>
        <?php else: ?>
            <label class="form-label" for="id_ponto">Onde vai entregar</label>
            <select class="form-select mb-3" id="id_ponto" name="id_ponto" required>
                <?php foreach ($pontos as $ponto): ?>
                    <option value="<?= (int) $ponto['id_ponto'] ?>">
                        <?= e($ponto['nome_ponto']) ?> (<?= e($ponto['endereco_ponto']) ?>) — <?= e($ponto['horario_entrega']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        <?php endif; ?>

        <button class="btn btn-primary w-100" type="submit">Registrar intenção ✓</button>
        <p class="texto-suave small text-center mt-3 mb-0">A intenção não altera o total arrecadado até a entrega.</p>
    </form>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
