<?php
// SQL da tabela tb_usuarios (Arthur): login, cadastro, troca de senha e perfis.

// Usuário pelo e-mail, ou null.
function repo_usuario_por_email($email)
{
    $sql = "SELECT id_usuario, nome_usuario, email_usuario, senha_hash, perfil_usuario
            FROM tb_usuarios
            WHERE email_usuario = ?";
    $stmt = mysqli_stmt_init(db());
    mysqli_stmt_prepare($stmt, $sql);
    mysqli_stmt_bind_param($stmt, 's', $email);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    return mysqli_fetch_assoc($res);
}

// Perfil fixo DOADOR: quem promove é o admin.
function repo_usuario_inserir($nome, $email, $hash)
{
    $sql = "INSERT INTO tb_usuarios (nome_usuario, email_usuario, senha_hash, perfil_usuario)
            VALUES (?, ?, ?, 'DOADOR')";
    $stmt = mysqli_stmt_init(db());
    mysqli_stmt_prepare($stmt, $sql);
    mysqli_stmt_bind_param($stmt, 'sss', $nome, $email, $hash);
    mysqli_stmt_execute($stmt);
}

// Usuário pelo id (a troca de senha precisa do e-mail, que é o salt), ou null.
function repo_usuario_por_id($id)
{
    $sql = "SELECT id_usuario, nome_usuario, email_usuario, senha_hash, perfil_usuario
            FROM tb_usuarios
            WHERE id_usuario = ?";
    $stmt = mysqli_stmt_init(db());
    mysqli_stmt_prepare($stmt, $sql);
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    return mysqli_fetch_assoc($res);
}

function repo_usuario_trocar_senha($id, $hash)
{
    $sql = "UPDATE tb_usuarios SET senha_hash = ? WHERE id_usuario = ?";
    $stmt = mysqli_stmt_init(db());
    mysqli_stmt_prepare($stmt, $sql);
    mysqli_stmt_bind_param($stmt, 'si', $hash, $id);
    mysqli_stmt_execute($stmt);
}

// $order_by já vem da lista branca do funcoes.php.
function repo_usuarios_listar($order_by)
{
    $sql = "SELECT id_usuario, nome_usuario, email_usuario, perfil_usuario, dt_cadastro
            FROM tb_usuarios
            ORDER BY $order_by";
    $stmt = mysqli_stmt_init(db());
    mysqli_stmt_prepare($stmt, $sql);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    return mysqli_fetch_all($res, MYSQLI_ASSOC);
}

function repo_usuario_trocar_perfil($id, $perfil)
{
    $sql = "UPDATE tb_usuarios SET perfil_usuario = ? WHERE id_usuario = ?";
    $stmt = mysqli_stmt_init(db());
    mysqli_stmt_prepare($stmt, $sql);
    mysqli_stmt_bind_param($stmt, 'si', $perfil, $id);
    mysqli_stmt_execute($stmt);
}
