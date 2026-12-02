<?php
// Recebe os formulários de usuarios/ (Arthur): login, cadastro, sair, senha e perfil.
// O id de quem está logado vem sempre da sessão, nunca do formulário.
require __DIR__ . '/../includes/iniciar.php';

$acao = post_texto('acao');
if (($_GET['acao'] ?? '') === 'sair') { // o Sair vem pelo link do menu, por GET
    $acao = 'sair';
}

switch ($acao) {
    case 'login':
        $email = post_texto('email');
        if (fazer_login($email, post_texto('senha'))) {
            mensagem('Olá, ' . usuario_logado()['nome_usuario'] . '!');
            ir_para('index.php');
        }
        $_SESSION['form_email'] = $email; // volta preenchido na tela
        mensagem('E-mail ou senha inválidos.', 'danger');
        ir_para('usuarios/login.php');
        break;

    case 'cadastro':
        // nenhum campo "perfil" é lido: todo cadastro cria DOADOR
        $nome  = post_texto('nome');
        $email = post_texto('email');
        $senha = post_texto('senha');
        $resultado = cadastrar_usuario($nome, $email, $senha, post_texto('confirmacao'));

        if ($resultado === 'ok') {
            fazer_login($email, $senha); // já entra na conta nova
            mensagem('Conta criada! Agora é só escolher o que doar.');
            ir_para('index.php');
        }
        $_SESSION['form_nome']  = $nome;
        $_SESSION['form_email'] = $email;
        mensagem($resultado, 'danger');
        ir_para('usuarios/cadastro.php');
        break;

    case 'senha':
        exigir_perfil('DOADOR', 'ORGANIZADOR', 'ADMIN');
        $resultado = trocar_senha(usuario_id(), post_texto('senha_atual'), post_texto('nova_senha'), post_texto('confirmacao'));

        if ($resultado === 'ok') {
            mensagem('Senha alterada!');
            ir_para('index.php');
        }
        mensagem($resultado, 'danger');
        ir_para('usuarios/senha.php');
        break;

    case 'perfil':
        exigir_perfil('ADMIN');
        $resultado = mudar_perfil((int) post_texto('id_usuario'), post_texto('perfil'), usuario_id());

        if ($resultado === 'ok') {
            mensagem('Perfil atualizado.');
        } else {
            mensagem($resultado, 'danger');
        }
        ir_para('usuarios/perfis.php');
        break;

    case 'sair':
        sair();
        mensagem('Você saiu da sua conta.', 'info');
        ir_para('index.php');
        break;

    default:
        ir_para('index.php');
}
