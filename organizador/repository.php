<?php
/*
 * DoaTEC — organizador/repository.php
 * Dono: Rhyan (Pessoa 4) · Tipo: consultas SQL (somente SQL, sem regras de negócio)
 *
 * Consultas em mysqli procedural com prepared statements sobre:
 *   vw_arrecadacao_item(id_campanha, id_item, nome_item, unidade_medida,
 *     meta_item, qtd_arrecadada, qtd_a_caminho, qtd_faltante)
 *   tb_doacoes(id_doacao, id_usuario, id_campanha, id_item, id_ponto,
 *     qtd_prometida, qtd_recebida, status_doacao, dt_intencao,
 *     dt_recebimento, id_recebedor, dt_cancelamento)
 *   tb_campanhas(id_campanha, titulo_campanha, ..., img_campanha, ...)
 *
 * #ToDo
 *    [ ] testar consultas com o banco populado (database/DoaTEC.sql)
 */

// Única consulta de totais do sistema: painel principal, painel do doador,
// painel do organizador e relatório usam esta função (via total_por_item).
// $order_by deve chegar previamente validado por lista branca em funcoes.php.
function repo_total_por_item($id_campanha, $order_by = 'nome_item ASC')
{
    $sql = "SELECT id_campanha, id_item, nome_item, unidade_medida, meta_item,
                   qtd_arrecadada, qtd_a_caminho, qtd_faltante
            FROM vw_arrecadacao_item
            WHERE id_campanha = ?
            ORDER BY {$order_by}";

    $stmt = mysqli_stmt_init(db());      // mesmo padrão da aula (a12t04.php)
    mysqli_stmt_prepare($stmt, $sql);
    mysqli_stmt_bind_param($stmt, 'i', $id_campanha);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $linhas = $res ? mysqli_fetch_all($res, MYSQLI_ASSOC) : [];

    if ($res) {
        mysqli_free_result($res);
    }
    mysqli_stmt_close($stmt);

    return $linhas;
}

// Lista as doações PENDENTE da campanha, das mais antigas para as mais recentes,
// trazendo o nome do doador e os dados básicos do item.
function repo_pendentes($id_campanha)
{
    $sql = "SELECT d.id_doacao, d.id_usuario, d.id_campanha, d.id_item, d.id_ponto,
                   d.qtd_prometida, d.dt_intencao,
                   u.nome_usuario, i.nome_item, i.unidade_medida
            FROM tb_doacoes d
            INNER JOIN tb_usuarios u ON u.id_usuario = d.id_usuario
            INNER JOIN tb_itens i ON i.id_item = d.id_item
            WHERE d.id_campanha = ?
              AND d.status_doacao = 'PENDENTE'
            ORDER BY d.dt_intencao ASC, d.id_doacao ASC";

    $stmt = mysqli_stmt_init(db());      // mesmo padrão da aula (a12t04.php)
    mysqli_stmt_prepare($stmt, $sql);
    mysqli_stmt_bind_param($stmt, 'i', $id_campanha);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $linhas = $res ? mysqli_fetch_all($res, MYSQLI_ASSOC) : [];

    if ($res) {
        mysqli_free_result($res);
    }
    mysqli_stmt_close($stmt);

    return $linhas;
}

// Marca a doação como RECEBIDA apenas se ela ainda estiver PENDENTE,
// garantindo que um segundo clique em confirmar não altere os totais.
function repo_confirmar_doacao($id_doacao, $qtd, $id_recebedor)
{
    $sql = "UPDATE tb_doacoes
            SET status_doacao = 'RECEBIDA',
                qtd_recebida = ?,
                dt_recebimento = NOW(),
                id_recebedor = ?
            WHERE id_doacao = ?
              AND status_doacao = 'PENDENTE'";

    $stmt = mysqli_stmt_init(db());      // mesmo padrão da aula (a12t04.php)
    mysqli_stmt_prepare($stmt, $sql);
    mysqli_stmt_bind_param($stmt, 'iii', $qtd, $id_recebedor, $id_doacao);
    mysqli_stmt_execute($stmt);
    $afetadas = mysqli_stmt_affected_rows($stmt);
    mysqli_stmt_close($stmt);

    return $afetadas === 1;
}

// Atualiza o nome do arquivo de imagem da campanha (ou grava NULL ao remover).
function repo_campanha_imagem($id_campanha, $nome_ou_null)
{
    $sql = "UPDATE tb_campanhas
            SET img_campanha = ?
            WHERE id_campanha = ?";

    $stmt = mysqli_stmt_init(db());      // mesmo padrão da aula (a12t04.php)
    mysqli_stmt_prepare($stmt, $sql);
    mysqli_stmt_bind_param($stmt, 'si', $nome_ou_null, $id_campanha);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    return (bool) $ok;
}

// Busca apenas id e imagem atual da campanha (apoio interno caso
// repo_campanha_por_id da pasta admin ainda não esteja disponível).
function repo_organizador_imagem_atual($id_campanha)
{
    $sql = "SELECT id_campanha, img_campanha
            FROM tb_campanhas
            WHERE id_campanha = ?
            LIMIT 1";

    $stmt = mysqli_stmt_init(db());      // mesmo padrão da aula (a12t04.php)
    mysqli_stmt_prepare($stmt, $sql);
    mysqli_stmt_bind_param($stmt, 'i', $id_campanha);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $linha = $res ? mysqli_fetch_assoc($res) : null;

    if ($res) {
        mysqli_free_result($res);
    }
    mysqli_stmt_close($stmt);

    if (!$linha) {
        return null;
    }
    return $linha;
}
