<?php
/*
 * DoaTEC — usuarios/repository.php
 * Tipo: consultas SQL (só SQL, sem regra) · tabela tb_usuarios
 *
 * Pronto: repo_usuario_por_email e repo_usuario_inserir (usadas pelo login
 * e pelo cadastro). Mesmo padrão de prepared statement das aulas:
 * mysqli_stmt_init + mysqli_stmt_prepare + bind_param + execute.
 *
 * #ToDo (quando fizerem as telas de senha e perfis)
 *    [ ] repo_usuario_trocar_senha($id, $hash)
 *    [ ] repo_usuarios_listar($order_by)   ($order_by validado no funcoes.php)
 *    [ ] repo_usuario_trocar_perfil($id, $perfil)
 */

// Busca um usuário pelo e-mail. Devolve o array da linha ou null.
function repo_usuario_por_email($email)
{
    $sql = "SELECT id_usuario, nome_usuario, email_usuario, senha_hash, perfil_usuario
            FROM tb_usuarios
            WHERE email_usuario = ?";

    $stmt = mysqli_stmt_init(db());
    mysqli_stmt_prepare($stmt, $sql);
    mysqli_stmt_bind_param($stmt, 's', $email);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);
    $linha = mysqli_fetch_assoc($resultado);
    mysqli_stmt_close($stmt);

    if (!$linha) {
        return null;
    }
    return $linha;
}

// Cria um usuário novo. O perfil é sempre DOADOR (quem promove é o admin).
function repo_usuario_inserir($nome, $email, $hash)
{
    $sql = "INSERT INTO tb_usuarios (nome_usuario, email_usuario, senha_hash, perfil_usuario)
            VALUES (?, ?, ?, 'DOADOR')";

    $stmt = mysqli_stmt_init(db());
    mysqli_stmt_prepare($stmt, $sql);
    mysqli_stmt_bind_param($stmt, 'sss', $nome, $email, $hash);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}
