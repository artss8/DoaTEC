<?php
// Alterar a própria senha (Arthur). Envia para usuarios/processar_usuario.php (acao=senha).
require __DIR__ . '/../includes/iniciar.php';
exigir_perfil('DOADOR', 'ORGANIZADOR', 'ADMIN');

$titulo_pagina = 'Alterar senha';
require __DIR__ . '/../includes/header.php';
?>

<div class="pagina-cabecalho">
    <p class="rotulo">Sua conta</p>
    <h1>Alterar senha</h1>
    <p class="texto-suave">Para trocar, confirme primeiro a senha que você usa hoje.</p>
</div>

<div class="row">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-body">
                <form action="<?= e(BASE_URL) ?>/usuarios/processar_usuario.php" method="post">
                    <input type="hidden" name="acao" value="senha">

                    <label class="form-label" for="senha_atual">Senha atual</label>
                    <div class="input-group campo-senha mb-3">
                        <input class="form-control" type="password" id="senha_atual" name="senha_atual" autocomplete="current-password" required>
                        <button class="btn" type="button" data-mostrar-senha="senha_atual" aria-label="Mostrar senha">👁</button>
                    </div>

                    <label class="form-label" for="nova_senha">Nova senha</label>
                    <div class="input-group campo-senha mb-3">
                        <input class="form-control" type="password" id="nova_senha" name="nova_senha" minlength="6" autocomplete="new-password"
                               data-diferente-de="senha_atual"
                               placeholder="Mínimo de 6 caracteres" required>
                        <button class="btn" type="button" data-mostrar-senha="nova_senha" aria-label="Mostrar senha">👁</button>
                    </div>

                    <label class="form-label" for="confirmacao">Confirme a nova senha</label>
                    <div class="input-group campo-senha mb-4">
                        <input class="form-control" type="password" id="confirmacao" name="confirmacao" minlength="6" autocomplete="new-password"
                               data-igual-a="nova_senha" required>
                        <button class="btn" type="button" data-mostrar-senha="confirmacao" aria-label="Mostrar senha">👁</button>
                    </div>

                    <div class="acoes">
                        <button class="btn btn-primary" type="submit">Salvar nova senha</button>
                        <?= botao_link('Cancelar', 'index.php', 'outline-primary') ?>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
