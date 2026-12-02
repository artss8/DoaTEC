<?php
// Regras de usuários (Arthur): login, cadastro, troca de senha e perfis.
// Senha em SHA-256 com o e-mail como salt (senha_hash, em includes/seguranca.php).

// E-mail sempre do mesmo jeito: sem espaços e em minúsculas.
function limpar_email($email)
{
    return strtolower(trim($email));
}

// Devolve true se entrou. Não diz se errou o e-mail ou a senha (de propósito).
function fazer_login($email, $senha)
{
    $email = limpar_email($email);
    $usuario = repo_usuario_por_email($email);

    // o SHA-256 não tem volta: gera o hash de novo e compara (hash_equals leva sempre o mesmo tempo)
    if ($usuario === null || !hash_equals($usuario['senha_hash'], senha_hash($email, $senha))) {
        return false;
    }
    entrar($usuario);
    return true;
}

// Devolve 'ok' ou a mensagem de erro para mostrar na tela.
function cadastrar_usuario($nome, $email, $senha, $confirmacao)
{
    $nome  = trim($nome);
    $email = limpar_email($email);

    if ($nome === '' || mb_strlen($nome) > 100) {
        return 'Informe seu nome (até 100 caracteres).';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150) {
        return 'Informe um e-mail válido.';
    }
    if (strlen($senha) < 6) {
        return 'A senha precisa ter pelo menos 6 caracteres.';
    }
    if ($senha !== $confirmacao) {
        return 'As senhas não são iguais.';
    }
    // confere antes porque o UNIQUE do e-mail daria erro fatal
    if (repo_usuario_por_email($email) !== null) {
        return 'Este e-mail já está cadastrado.';
    }

    repo_usuario_inserir($nome, $email, senha_hash($email, $senha));
    return 'ok';
}

// O usuário confirma a senha atual antes de trocar. O id vem da sessão.
// Primeiro os erros de digitação da senha nova, depois a conferência no banco.
function trocar_senha($id_usuario, $atual, $nova, $confirmacao)
{
    if (strlen($nova) < 6) {
        return 'A nova senha precisa ter pelo menos 6 caracteres.';
    }
    if ($nova !== $confirmacao) {
        return 'A confirmação não é igual à nova senha.';
    }

    $usuario = repo_usuario_por_id($id_usuario);
    if ($usuario === null || !hash_equals($usuario['senha_hash'], senha_hash($usuario['email_usuario'], $atual))) {
        return 'A senha atual está errada.';
    }
    if ($nova === $atual) {
        return 'A nova senha precisa ser diferente da atual.';
    }

    repo_usuario_trocar_senha($id_usuario, senha_hash($usuario['email_usuario'], $nova));
    return 'ok';
}

// Lista branca: o ORDER BY não aceita ? no prepared statement.
function listar_usuarios($ordem)
{
    $ordens = [
        'nome'     => 'nome_usuario ASC',
        'email'    => 'email_usuario ASC',
        'perfil'   => 'perfil_usuario ASC, nome_usuario ASC',
        'cadastro' => 'dt_cadastro DESC',
    ];
    if (!is_string($ordem) || !isset($ordens[$ordem])) {
        $ordem = 'nome';
    }
    return repo_usuarios_listar($ordens[$ordem]);
}

// Só o admin chama (processar_usuario confere). Ele não muda o próprio perfil,
// senão poderia ficar sem nenhum admin no sistema.
function mudar_perfil($id_usuario, $perfil, $id_admin)
{
    if (!in_array($perfil, ['DOADOR', 'ORGANIZADOR', 'ADMIN'], true)) {
        return 'Perfil inválido.';
    }
    if ($id_usuario === $id_admin) {
        return 'Você não pode mudar o seu próprio perfil.';
    }
    if (repo_usuario_por_id($id_usuario) === null) {
        return 'Usuário não encontrado.';
    }

    repo_usuario_trocar_perfil($id_usuario, $perfil);
    return 'ok';
}
