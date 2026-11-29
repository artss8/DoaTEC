<?php
/*
 * DoaTEC — doador/doar.php
 * Dono: Arthur · FRONT PRONTO · Acesso: DOADOR
 *
 * Tela "Doar <item>" do Figma. No protótipo ela é um modal; aqui é uma
 * página com um formulário comum (como nos exemplos de aula), desenhada para
 * ficar igual ao modal. Chega aqui pelo botão "Quero doar" do painel:
 *     doador/doar.php?id_item=1
 *
 * O formulário envia para doador/processar_doador.php (acao=registrar).
 *
 * #ToDo (back)
 *    [ ] trocar o bloco TEMPORÁRIO por campanha_atual(), total_por_item()
 *        e pontos_da_campanha()
 *    [ ] processar_doador.php (acao=registrar) gravar a intenção
 */
require __DIR__ . '/../includes/iniciar.php';
exigir_perfil('DOADOR');

$id_item = (int) ($_GET['id_item'] ?? 0); // (int) como visto em aula: evita texto na URL

if (function_exists('total_por_item') && function_exists('campanha_atual') && function_exists('pontos_da_campanha')) {
    $campanha = campanha_atual();
    $itens    = $campanha ? total_por_item($campanha['id_campanha'], 'nome') : [];
    $pontos   = $campanha ? pontos_da_campanha($campanha['id_campanha']) : [];
} else {
    // TEMPORÁRIO (front): mesmos dados do painel
    $campanha = ['id_campanha' => 1, 'status_campanha' => 'ATIVA'];
    $itens = [
        ['id_item' => 1, 'nome_item' => 'Leite integral',    'unidade_medida' => 'litros'],
        ['id_item' => 2, 'nome_item' => 'Leite sem lactose', 'unidade_medida' => 'litros'],
        ['id_item' => 3, 'nome_item' => 'Leite em pó',       'unidade_medida' => 'latas'],
    ];
    $pontos = [
        ['id_ponto' => 1, 'nome_ponto' => 'Recepção da Fatec Araraquara', 'horario_entrega' => 'das 9h às 17h'],
    ];
}

// Campanha pausada ou encerrada não recebe novas intenções
if (!$campanha || $campanha['status_campanha'] !== 'ATIVA') {
    mensagem('A arrecadação está pausada no momento.', 'warning');
    ir_para('index.php');
}

// Procura o item escolhido na lista
$item = null;
foreach ($itens as $i) {
    if ((int) $i['id_item'] === $id_item) {
        $item = $i;
    }
}
if ($item === null) {
    mensagem('Escolha um item para doar.', 'warning');
    ir_para('index.php');
}

$titulo_pagina = 'Doar ' . $item['nome_item'];
require __DIR__ . '/../includes/header.php';
?>

<div class="card cartao-doar">
    <a class="fechar" href="<?= e(BASE_URL) ?>/index.php" aria-label="Voltar">&times;</a>

    <p class="rotulo">DoaTEC</p>
    <h1 class="titulo-secao">Doar <?= e(mb_strtolower($item['nome_item'])) ?></h1>
    <p class="texto-suave">Que bom contar com você! Diga quanto pretende levar para organizarmos o recebimento.</p>

    <form action="<?= e(BASE_URL) ?>/doador/processar_doador.php" method="post">
        <input type="hidden" name="acao" value="registrar">
        <input type="hidden" name="id_item" value="<?= (int) $item['id_item'] ?>">

        <label class="form-label" for="quantidade">Quantidade que pretende levar</label>
        <div class="input-group mb-3">
            <input class="form-control" type="number" id="quantidade" name="quantidade" min="1" step="1" value="1" required>
            <span class="input-group-text"><?= e($item['unidade_medida']) ?></span>
        </div>

        <?php if (count($pontos) == 1): ?>
            <!-- Só um ponto de entrega: vai escondido e aparece como texto -->
            <input type="hidden" name="id_ponto" value="<?= (int) $pontos[0]['id_ponto'] ?>">
            <p class="texto-suave small">
                Entregar em <strong><?= e($pontos[0]['nome_ponto']) ?></strong>, <?= e($pontos[0]['horario_entrega']) ?>.
            </p>
        <?php else: ?>
            <label class="form-label" for="id_ponto">Onde vai entregar</label>
            <select class="form-select mb-3" id="id_ponto" name="id_ponto" required>
                <?php foreach ($pontos as $ponto): ?>
                    <option value="<?= (int) $ponto['id_ponto'] ?>">
                        <?= e($ponto['nome_ponto']) ?> — <?= e($ponto['horario_entrega']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        <?php endif; ?>

        <button class="btn btn-primary w-100" type="submit">Registrar intenção ✓</button>
        <p class="texto-suave small text-center mt-3 mb-0">A intenção não altera o total arrecadado até a entrega.</p>
    </form>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
