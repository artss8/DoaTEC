<?php
/*
 * DoaTEC — usuarios/cadastro.php
 * Tipo: página · Acesso: visitante
 *
 * Mesmo layout do login. Não tem campo de perfil: toda conta nova é de
 * doador, e quem promove a organizador ou admin é o administrador (senão
 * qualquer pessoa poderia se cadastrar como admin). Envia para
 * usuarios/processar_usuario.php (acao=cadastro).
 *
 * #ToDo
 *    [ ] print para o manual
 */
require __DIR__ . '/../includes/iniciar.php';

if (usuario_logado()) {
    ir_para('index.php');
}

// Se o cadastro deu erro, nome e e-mail voltam preenchidos
$nome  = $_SESSION['form_nome'] ?? '';
$email = $_SESSION['form_email'] ?? '';
unset($_SESSION['form_nome'], $_SESSION['form_email']);

$titulo_pagina = 'Cadastrar';
require __DIR__ . '/../includes/header.php';
?>

<div class="tela-dividida row g-0">
    <div class="col-lg-6 tela-dividida-lado painel-verde d-none d-lg-flex">
        <p class="rotulo">Faça parte</p>
        <h1 class="titulo-grande display-4">Crie sua conta e veja <span class="text-destaque">o que falta doar.</span></h1>
        <p class="mt-3">Com a conta você registra o que pretende levar e acompanha suas doações até a entrega.</p>
        <p class="mt-auto mb-0"><strong>Uma pequena atitude.</strong><br>Um impacto que chega longe.</p>
    </div>

    <div class="col-lg-6 tela-dividida-lado">
        <div class="tela-dividida-form">
            <p class="rotulo">Cadastro</p>
            <h2 class="titulo-grande">Crie sua conta</h2>
            <p class="texto-suave mb-4">Toda conta nova é de doador.</p>

            <form action="<?= e(BASE_URL) ?>/usuarios/processar_usuario.php" method="post">
                <input type="hidden" name="acao" value="cadastro">

                <label class="form-label" for="nome">Nome</label>
                <input class="form-control mb-3" type="text" id="nome" name="nome" maxlength="100"
                       placeholder="Seu nome" value="<?= e($nome) ?>" required>

                <label class="form-label" for="email">E-mail</label>
                <input class="form-control mb-3" type="email" id="email" name="email" maxlength="150"
                       placeholder="seuemail@exemplo.com" value="<?= e($email) ?>" required>

                <label class="form-label" for="senha">Senha</label>
                <div class="input-group campo-senha mb-3">
                    <input class="form-control" type="password" id="senha" name="senha" minlength="6"
                           placeholder="Pelo menos 6 caracteres" required>
                    <button class="btn" type="button" data-mostrar-senha="senha" aria-label="Mostrar senha">👁</button>
                </div>

                <label class="form-label" for="confirmacao">Confirme a senha</label>
                <div class="input-group campo-senha mb-4">
                    <input class="form-control" type="password" id="confirmacao" name="confirmacao" minlength="6"
                           placeholder="Digite a senha de novo" required>
                    <button class="btn" type="button" data-mostrar-senha="confirmacao" aria-label="Mostrar senha">👁</button>
                </div>

                <button class="btn btn-primary w-100" type="submit">Criar conta →</button>
            </form>

            <p class="texto-suave text-center mt-4 mb-0">
                Já tem conta? <a href="<?= e(BASE_URL) ?>/usuarios/login.php">Entrar</a>
            </p>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
