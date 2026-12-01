<?php
/*
 * DoaTEC — usuarios/login.php
 * Tipo: página · Acesso: visitante
 *
 * Tela "Entre na sua conta" do Figma, em duas colunas: painel verde à
 * esquerda (some no celular) e formulário à direita. O formulário envia para
 * usuarios/processar_usuario.php (acao=login).
 *
 * #ToDo
 *    [ ] print para o manual
 */
require __DIR__ . '/../includes/iniciar.php';

if (usuario_logado()) {
    ir_para('index.php');
}

// Se o login falhou, o e-mail volta preenchido
$email = $_SESSION['form_email'] ?? '';
unset($_SESSION['form_email']);

$titulo_pagina = 'Entrar';
require __DIR__ . '/../includes/header.php';
?>

<div class="tela-dividida row g-0">
    <div class="col-lg-6 tela-dividida-lado painel-verde d-none d-lg-flex">
        <p class="rotulo">Bem-vindo ao DoaTEC</p>
        <h1 class="titulo-grande display-4">Doar fica mais simples quando sabemos <span class="text-destaque">onde ajudar.</span></h1>
        <p class="mt-3">O DoaTEC aproxima quem quer doar de quem organiza. Acompanhe necessidades reais e faça parte dessa corrente.</p>
        <p class="mt-auto mb-0"><strong>Uma pequena atitude.</strong><br>Um impacto que chega longe.</p>
    </div>

    <div class="col-lg-6 tela-dividida-lado">
        <div class="tela-dividida-form">
            <p class="rotulo">Bem-vindo ao DoaTEC</p>
            <h2 class="titulo-grande">Entre na sua conta</h2>
            <p class="texto-suave mb-4">Acesse para acompanhar a arrecadação.</p>

            <form action="<?= e(BASE_URL) ?>/usuarios/processar_usuario.php" method="post">
                <input type="hidden" name="acao" value="login">

                <label class="form-label" for="email">E-mail</label>
                <input class="form-control mb-3" type="email" id="email" name="email" maxlength="150"
                       placeholder="seuemail@exemplo.com" value="<?= e($email) ?>" required>

                <label class="form-label" for="senha">Senha</label>
                <div class="input-group campo-senha mb-4">
                    <input class="form-control" type="password" id="senha" name="senha"
                           placeholder="Digite sua senha" required>
                    <button class="btn" type="button" data-mostrar-senha="senha" aria-label="Mostrar senha">👁</button>
                </div>

                <button class="btn btn-primary w-100" type="submit">Entrar →</button>
            </form>

            <p class="texto-suave text-center mt-4 mb-0">
                Ainda não tem conta? <a href="<?= e(BASE_URL) ?>/usuarios/cadastro.php">Cadastre-se</a>
            </p>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
