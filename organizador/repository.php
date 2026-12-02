<?php
// Consultas do organizador. Dono: Rhyan.

// Única consulta de totais: o painel e o relatório usam esta, então os números são sempre os mesmos.
function repo_total_por_item($id_campanha, $order_by)
{
    // $order_by já vem da lista branca de total_por_item()
    $sql = "SELECT id_campanha, id_item, nome_item, unidade_medida, meta_item,
                   qtd_arrecadada, qtd_a_caminho, qtd_faltante
            FROM vw_arrecadacao_item
            WHERE id_campanha = ?
            ORDER BY $order_by";
    $stmt = mysqli_stmt_init(db());
    mysqli_stmt_prepare($stmt, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id_campanha);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    return mysqli_fetch_all($res, MYSQLI_ASSOC);
}

function repo_pendentes($id_campanha)
{
    $sql = "SELECT d.id_doacao, d.qtd_prometida, d.dt_intencao,
                   u.nome_usuario, i.nome_item, i.unidade_medida
            FROM tb_doacoes d
            INNER JOIN tb_usuarios u ON u.id_usuario = d.id_usuario
            INNER JOIN tb_itens i ON i.id_item = d.id_item
            WHERE d.id_campanha = ? AND d.status_doacao = 'PENDENTE'
            ORDER BY d.dt_intencao, d.id_doacao";
    $stmt = mysqli_stmt_init(db());
    mysqli_stmt_prepare($stmt, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id_campanha);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    return mysqli_fetch_all($res, MYSQLI_ASSOC);
}

// Só muda se ainda estiver PENDENTE (o segundo clique não soma de novo) e se a campanha
// não foi encerrada.
function repo_confirmar_doacao($id_doacao, $qtd, $id_recebedor)
{
    $sql = "UPDATE tb_doacoes
            SET status_doacao = 'RECEBIDA', qtd_recebida = ?, dt_recebimento = NOW(), id_recebedor = ?
            WHERE id_doacao = ? AND status_doacao = 'PENDENTE'
              AND id_campanha IN (SELECT id_campanha FROM tb_campanhas WHERE status_campanha <> 'ENCERRADA')";
    $stmt = mysqli_stmt_init(db());
    mysqli_stmt_prepare($stmt, $sql);
    mysqli_stmt_bind_param($stmt, "iii", $qtd, $id_recebedor, $id_doacao);
    mysqli_stmt_execute($stmt);
    return mysqli_stmt_affected_rows($stmt) == 1;
}

// $nome null tira a imagem da campanha.
function repo_campanha_imagem($id_campanha, $nome)
{
    $sql = "UPDATE tb_campanhas SET img_campanha = ? WHERE id_campanha = ?";
    $stmt = mysqli_stmt_init(db());
    mysqli_stmt_prepare($stmt, $sql);
    mysqli_stmt_bind_param($stmt, "si", $nome, $id_campanha);
    mysqli_stmt_execute($stmt);
}
