<?php
/*
 * DoaTEC — usuarios/funcoes.php
 * Tipo: regras de negócio (sem SQL)
 *
 * Pronto: fazer_login e cadastrar_usuario. O SQL fica em
 * usuarios/repository.php e o hash em senha_hash() (includes/seguranca.php):
 * SHA-256 com o e-mail como salt, regra do professor.
 *
 * Como o login confere a senha: o SHA-256 não tem volta, então o sistema
 * gera o hash de novo com o e-mail e a senha digitados e compara com o hash
 * guardado no banco. Se forem iguais, a senha está certa.
 *
 * #ToDo (quando fizerem as telas de senha e perfis)
 *    [ ] trocar_senha($id, $atual, $nova, $confirmacao)
 *    [ ] listar_usuarios($ordem) com lista branca
 *    [ ] mudar_perfil($id_alvo, $perfil) sem o admin mudar o próprio perfil
 */

// E-mail sempre do mesmo jeito: sem espaços e em minúsculas.
function limpar_email($email)
{
    return strtolower(trim($email));
}

// Devolve true se entrou. Não diz se errou o e-mail ou a senha (de propósito).
function fazer_login($email, $senha)
{
    $email = limpar_email($email);

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $senha === '') {
        return false;
    }

    $usuario = repo_usuario_por_email($email);
    if ($usuario === null) {
        return false;
    }

    // hash_equals compara os dois hashes sempre no mesmo tempo (mais seguro que ==)
    if (!hash_equals($usuario['senha_hash'], senha_hash($email, $senha))) {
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
    // Confere antes de gravar: o banco não aceita e-mail repetido (UNIQUE)
    if (repo_usuario_por_email($email) !== null) {
        return 'Este e-mail já está cadastrado.';
    }

    repo_usuario_inserir($nome, $email, senha_hash($email, $senha));
    return 'ok';
}
