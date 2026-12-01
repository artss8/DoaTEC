<?php
/*
 * DoaTEC — usuarios/processar_usuario.php
 * Tipo: recebe os formulários da pasta usuarios
 *
 * Pronto: login, cadastro e sair. Não tem SQL aqui: só recebe o formulário,
 * chama usuarios/funcoes.php e redireciona.
 *
 * #ToDo (quando fizerem as telas de senha e perfis)
 *    [ ] 'senha': exigir_perfil('DOADOR', 'ORGANIZADOR', 'ADMIN') e
 *        trocar_senha(usuario_id(), ...). O id vem sempre da sessão.
 *    [ ] 'perfil': exigir_perfil('ADMIN') e mudar_perfil(...)
 */
require __DIR__ . '/../includes/iniciar.php';

$acao = $_POST['acao'] ?? $_GET['acao'] ?? '';

switch ($acao) {
    case 'login':
        $email = post_texto('email');
        if (fazer_login($email, post_texto('senha'))) {
            mensagem('Olá, ' . usuario_logado()['nome_usuario'] . '!');
            ir_para('index.php');
        }
        $_SESSION['form_email'] = $email;   // volta preenchido na tela
        mensagem('E-mail ou senha inválidos.', 'danger');
        ir_para('usuarios/login.php');
        break;

    case 'cadastro':
        // Nenhum campo "perfil" é lido: todo cadastro cria DOADOR.
        $nome        = post_texto('nome');
        $email       = post_texto('email');
        $senha       = post_texto('senha');
        $confirmacao = post_texto('confirmacao');
        $resultado = cadastrar_usuario($nome, $email, $senha, $confirmacao);

        if ($resultado === 'ok') {
            fazer_login($email, $senha);   // já entra na conta nova
            mensagem('Conta criada! Agora é só escolher o que doar.');
            ir_para('index.php');
        }
        $_SESSION['form_nome']  = $nome;
        $_SESSION['form_email'] = $email;
        mensagem($resultado, 'danger');
        ir_para('usuarios/cadastro.php');
        break;

    case 'sair':
        sair();
        // sair() apaga a sessão e o cookie. Abre uma sessão nova (com id novo,
        // senão o navegador apaga o cookie) só para mostrar a mensagem.
        session_start();
        session_regenerate_id(true);
        mensagem('Você saiu da sua conta.', 'info');
        ir_para('index.php');
        break;

    default:
        ir_para('index.php');
}
