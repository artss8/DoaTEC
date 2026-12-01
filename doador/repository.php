<?php
/*
 * DoaTEC — doador/repository.php
 * Dono: Arthur · Tipo: consultas SQL (só SQL, sem regra)
 *
 * Pronto. Mesmo padrão de prepared statement das aulas:
 * mysqli_stmt_init + mysqli_stmt_prepare + bind_param + execute.
 *
 *    repo_doador_item_da_campanha($id_campanha, $id_item)   item ou null
 *    repo_doador_ponto_da_campanha($id_campanha, $id_ponto) true/false
 *    repo_doacao_inserir($id_usuario, $id_campanha, $id_item, $id_ponto, $qtd)
 *    repo_doacao_cancelar($id_doacao, $id_usuario)          true se cancelou
 *    repo_doacoes_do_usuario($id_usuario, $order_by)        lista
 *
 * Tabela principal: tb_doacoes. As FKs dela exigem que o item esteja em
 * tb_campanha_itens e o ponto em tb_campanha_pontos (da mesma campanha).
 */

// Busca um item que faz parte da campanha. Devolve o array ou null.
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
    $resultado = mysqli_stmt_get_result($stmt);
    $linha = mysqli_fetch_assoc($resultado);
    mysqli_stmt_close($stmt);

    if (!$linha) {
        return null;
    }
    return $linha;
}

// Confere se o ponto de entrega está ligado à campanha.
function repo_doador_ponto_da_campanha($id_campanha, $id_ponto)
{
    $sql = "SELECT id_ponto
            FROM tb_campanha_pontos
            WHERE id_campanha = ? AND id_ponto = ?";

    $stmt = mysqli_stmt_init(db());
    mysqli_stmt_prepare($stmt, $sql);
    mysqli_stmt_bind_param($stmt, 'ii', $id_campanha, $id_ponto);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);
    $linha = mysqli_fetch_assoc($resultado);
    mysqli_stmt_close($stmt);

    return $linha ? true : false;
}

// Grava a intenção de doação. Status (PENDENTE) e data ficam com o DEFAULT
// do banco.
function repo_doacao_inserir($id_usuario, $id_campanha, $id_item, $id_ponto, $qtd)
{
    $sql = "INSERT INTO tb_doacoes (id_usuario, id_campanha, id_item, id_ponto, qtd_prometida)
            VALUES (?, ?, ?, ?, ?)";

    $stmt = mysqli_stmt_init(db());
    mysqli_stmt_prepare($stmt, $sql);
    mysqli_stmt_bind_param($stmt, 'iiiii', $id_usuario, $id_campanha, $id_item, $id_ponto, $qtd);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}

// Cancela a doação. O WHERE garante no próprio banco que só o dono cancela
// e só enquanto está PENDENTE. NOW() do banco respeita o CHECK
// (dt_cancelamento >= dt_intencao). Devolve true se cancelou.
function repo_doacao_cancelar($id_doacao, $id_usuario)
{
    $sql = "UPDATE tb_doacoes
            SET status_doacao = 'CANCELADA', dt_cancelamento = NOW()
            WHERE id_doacao = ? AND id_usuario = ? AND status_doacao = 'PENDENTE'";

    $stmt = mysqli_stmt_init(db());
    mysqli_stmt_prepare($stmt, $sql);
    mysqli_stmt_bind_param($stmt, 'ii', $id_doacao, $id_usuario);
    mysqli_stmt_execute($stmt);
    $mudou = mysqli_stmt_affected_rows($stmt);
    mysqli_stmt_close($stmt);

    return $mudou === 1;
}

// Doações de um usuário, com o nome do item.
// $order_by chega já validado por lista branca em funcoes.php.
function repo_doacoes_do_usuario($id_usuario, $order_by)
{
    $sql = "SELECT d.id_doacao, i.nome_item, i.unidade_medida, d.qtd_prometida,
                   d.status_doacao, d.dt_intencao
            FROM tb_doacoes d
            JOIN tb_itens i ON i.id_item = d.id_item
            WHERE d.id_usuario = ?
            ORDER BY {$order_by}";

    $stmt = mysqli_stmt_init(db());
    mysqli_stmt_prepare($stmt, $sql);
    mysqli_stmt_bind_param($stmt, 'i', $id_usuario);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);
    $linhas = mysqli_fetch_all($resultado, MYSQLI_ASSOC);
    mysqli_stmt_close($stmt);

    return $linhas;
}
