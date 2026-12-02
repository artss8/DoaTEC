<?php
// Formulário de campanha nova ou de edição (?id=), só para ADMIN. Dono: Pedro Riva.
require __DIR__ . '/../includes/iniciar.php';
exigir_perfil('ADMIN');

// Se o salvar deu erro, o processar_admin guardou o que foi digitado para não perder.
$form = $_SESSION['form_campanha'] ?? [];
unset($_SESSION['form_campanha']);

$id = (int) ($_GET['id'] ?? 0); // prevenção de ataque
$campanha = null;
$ponto_atual = null;

if ($id > 0) {
    $campanha = repo_campanha_por_id($id);
    if (!$campanha || $campanha['status_campanha'] === 'ENCERRADA') {
        mensagem('Esta campanha não existe ou já foi encerrada.', 'danger');
        ir_para('index.php');
    }
    $ponto_atual = pontos_da_campanha($id)[0] ?? null;
}

$pontos = listar_pontos();
$sem_pontos = !$ponto_atual && !$pontos;
$titulo_pagina = $campanha ? 'Editar campanha' : 'Nova campanha';
require __DIR__ . '/../includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="pagina-cabecalho">
            <p class="rotulo">Administração</p>
            <h1><?= e($titulo_pagina) ?></h1>
            <p class="texto-suave"><?= $campanha ? 'Atualize as informações da campanha.' : 'Preencha os dados para criar uma nova campanha.' ?></p>
        </div>

        <div class="card">
            <div class="card-body">
                <form action="<?= e(BASE_URL) ?>/admin/processar_admin.php" method="post">
                    <input type="hidden" name="acao" value="salvar_campanha">
                    <input type="hidden" name="id_campanha" value="<?= $id ?>">

                    <div class="mb-3">
                        <label class="form-label" for="titulo">Título da campanha</label>
                        <input class="form-control" type="text" id="titulo" name="titulo" maxlength="120" required placeholder="Ex.: Campanha do agasalho"
                               value="<?= e($form['titulo'] ?? $campanha['titulo_campanha'] ?? '') ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="descricao">Descrição</label>
                        <textarea class="form-control" id="descricao" name="descricao" rows="4" maxlength="2000" placeholder="Descreva o objetivo da campanha..."><?= e($form['descricao'] ?? $campanha['descricao_campanha'] ?? '') ?></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="dt_inicio">Data de início</label>
                            <input class="form-control" type="date" id="dt_inicio" name="dt_inicio" required value="<?= e($form['dt_inicio'] ?? $campanha['dt_inicio'] ?? '') ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="dt_fim">Data de encerramento</label>
                            <input class="form-control" type="date" id="dt_fim" name="dt_fim" value="<?= e($form['dt_fim'] ?? $campanha['dt_fim'] ?? '') ?>">
                            <div class="form-text">Campo opcional.</div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="id_ponto">Ponto de entrega</label>
                        <?php if ($ponto_atual): // na edição o ponto não muda (um ponto por campanha) ?>
                            <p class="form-control-plaintext"><?= e($ponto_atual['nome_ponto']) ?></p>
                            <input type="hidden" name="id_ponto" value="<?= (int) $ponto_atual['id_ponto'] ?>">
                        <?php elseif ($pontos): ?>
                            <select class="form-select" id="id_ponto" name="id_ponto" required>
                                <option value="">Selecione um ponto de entrega</option>
                                <?php foreach ($pontos as $ponto): ?>
                                    <option value="<?= (int) $ponto['id_ponto'] ?>" <?= (int) ($form['id_ponto'] ?? 0) === (int) $ponto['id_ponto'] ? 'selected' : '' ?>>
                                        <?= e($ponto['nome_ponto']) ?> — <?= e($ponto['endereco_ponto']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        <?php else: ?>
                            <?= aviso_vazio('Cadastre um ponto de entrega no DoaTEC.sql.') ?>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="horario_entrega">Horário de entrega</label>
                        <input class="form-control" type="text" id="horario_entrega" name="horario_entrega" maxlength="150" required placeholder="Ex.: Seg a sex, das 9h às 17h"
                               value="<?= e($form['horario_entrega'] ?? $ponto_atual['horario_entrega'] ?? '') ?>">
                    </div>

                    <div class="mb-4">
                        <label class="form-label" for="instrucoes_entrega">Instruções de entrega</label>
                        <textarea class="form-control" id="instrucoes_entrega" name="instrucoes_entrega" rows="3" maxlength="2000" placeholder="Informações adicionais para os doadores..."><?= e($form['instrucoes_entrega'] ?? $ponto_atual['instrucoes_entrega'] ?? '') ?></textarea>
                        <div class="form-text">Campo opcional.</div>
                    </div>

                    <div class="acoes">
                        <button class="btn btn-primary" type="submit" <?= $sem_pontos ? 'disabled' : '' ?>>Salvar campanha</button>
                        <?= botao_link('Cancelar', $campanha ? 'index.php?campanha=' . $id : 'index.php', 'outline-primary') ?>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
