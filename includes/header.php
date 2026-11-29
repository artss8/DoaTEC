<?php
/*
 * DoaTEC — includes/header.php
 * Dono: Pessoa 1 · PRONTO
 * Topo idêntico em todas as páginas (exigência do enunciado), no visual do
 * Figma: logo à esquerda; à direita, avatar com a inicial, nome, perfil e
 * botão Sair (ou Entrar / Cadastrar para visitante).
 * Antes de incluir, a página pode definir $titulo_pagina = '...';
 */
$usuario_topo = usuario_logado();

// Inicial do nome para o avatar (ex.: "Marina Costa" -> "M")
$inicial_topo = '';
if ($usuario_topo) {
    $inicial_topo = mb_strtoupper(mb_substr($usuario_topo['nome_usuario'], 0, 1));
}

// Perfil escrito do jeito que aparece no Figma
$perfis_topo = ['DOADOR' => 'Doador', 'ORGANIZADOR' => 'Organizador', 'ADMIN' => 'Administrador'];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= isset($titulo_pagina) ? e($titulo_pagina) . ' — DoaTEC' : 'DoaTEC' ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <!-- Fontes do Figma: Manrope nos títulos e DM Sans no texto -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= e(BASE_URL) ?>/assets/css/style.css">
</head>
<body class="d-flex flex-column min-vh-100">

<header class="topo-doatec">
    <div class="container topo-conteudo">
        <a class="logo-doatec" href="<?= e(BASE_URL) ?>/index.php">
            <img src="<?= e(BASE_URL) ?>/assets/img/logo.svg" alt="" width="40" height="40">
            <span>Doa<span class="tec">TEC</span></span>
        </a>

        <div class="topo-usuario">
            <?php if ($usuario_topo): ?>
                <span class="avatar"><?= e($inicial_topo) ?></span>
                <span class="topo-nome">
                    <strong><?= e($usuario_topo['nome_usuario']) ?></strong>
                    <small><?= e($perfis_topo[$usuario_topo['perfil_usuario']] ?? '') ?></small>
                </span>
                <a class="link-senha" href="<?= e(BASE_URL) ?>/usuarios/senha.php">Alterar senha</a>
                <a class="btn btn-outline-primary btn-sm" href="<?= e(BASE_URL) ?>/usuarios/processar_usuario.php?acao=sair">Sair</a>
            <?php else: ?>
                <a class="btn btn-outline-primary btn-sm" href="<?= e(BASE_URL) ?>/usuarios/login.php">Entrar</a>
                <a class="btn btn-primary btn-sm" href="<?= e(BASE_URL) ?>/usuarios/cadastro.php">Cadastrar</a>
            <?php endif; ?>
        </div>
    </div>
</header>

<main class="container my-4 flex-grow-1">
    <?php mostrar_mensagens(); ?>
