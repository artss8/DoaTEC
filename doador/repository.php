<?php
// SQL do doador (Arthur), tabela tb_doacoes. As FKs exigem que o item e o ponto
// estejam ligados à mesma campanha (tb_campanha_itens e tb_campanha_pontos).

// Item que faz parte da campanha, ou null.
function repo_doador_item_da_campanha($id_campanha, $id_item)
{
    $sql = "SELECT i.id_item, i.nome_item, i.unidade_medida
            FROM tb_campanha_itens ci
            JOIN tb_itens i ON i.id_item = ci.id_item
            WHERE ci.id_campanha = ? AND ci.id_item = ?";
    $stmt = mysqli_stmt_init(db());
    mysqli_stmt_prepare($stmt, $sql);
    mysqli_stmt_bind_param($stmt, 'ii', $id_campanha, $id_item);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    return mysqli_fetch_assoc($res);
}

// true se o ponto de entrega está ligado à campanha.
function repo_doador_ponto_da_campanha($id_campanha, $id_ponto)
{
    $sql = "SELECT id_ponto FROM tb_campanha_pontos WHERE id_campanha = ? AND id_ponto = ?";
    $stmt = mysqli_stmt_init(db());
    mysqli_stmt_prepare($stmt, $sql);
    mysqli_stmt_bind_param($stmt, 'ii', $id_campanha, $id_ponto);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    return mysqli_stmt_num_rows($stmt) == 1;
}

// Status (PENDENTE) e data ficam com o DEFAULT do banco.
function repo_doacao_inserir($id_usuario, $id_campanha, $id_item, $id_ponto, $qtd)
{
    $sql = "INSERT INTO tb_doacoes (id_usuario, id_campanha, id_item, id_ponto, qtd_prometida)
            VALUES (?, ?, ?, ?, ?)";
    $stmt = mysqli_stmt_init(db());
    mysqli_stmt_prepare($stmt, $sql);
    mysqli_stmt_bind_param($stmt, 'iiiii', $id_usuario, $id_campanha, $id_item, $id_ponto, $qtd);
    mysqli_stmt_execute($stmt);
}

// O WHERE garante que só o dono cancela e só se estiver PENDENTE.
// NOW() do banco por causa do CHECK dt_cancelamento >= dt_intencao.
function repo_doacao_cancelar($id_doacao, $id_usuario)
{
    $sql = "UPDATE tb_doacoes
            SET status_doacao = 'CANCELADA', dt_cancelamento = NOW()
            WHERE id_doacao = ? AND id_usuario = ? AND status_doacao = 'PENDENTE'";
    $stmt = mysqli_stmt_init(db());
    mysqli_stmt_prepare($stmt, $sql);
    mysqli_stmt_bind_param($stmt, 'ii', $id_doacao, $id_usuario);
    mysqli_stmt_execute($stmt);
    return mysqli_stmt_affected_rows($stmt) == 1;
}

// $order_by já vem da lista branca do funcoes.php.
function repo_doacoes_do_usuario($id_usuario, $order_by)
{
    $sql = "SELECT d.id_doacao, c.titulo_campanha, i.nome_item, i.unidade_medida, d.qtd_prometida,
                   d.status_doacao, d.dt_intencao
            FROM tb_doacoes d
            JOIN tb_campanhas c ON c.id_campanha = d.id_campanha
            JOIN tb_itens i ON i.id_item = d.id_item
            WHERE d.id_usuario = ?
            ORDER BY $order_by";
    $stmt = mysqli_stmt_init(db());
    mysqli_stmt_prepare($stmt, $sql);
    mysqli_stmt_bind_param($stmt, 'i', $id_usuario);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    return mysqli_fetch_all($res, MYSQLI_ASSOC);
}
