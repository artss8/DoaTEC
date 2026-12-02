<?php
// SQL do admin (campanhas, pontos e itens); as regras ficam no admin/funcoes.php. Dono: Pedro Riva.

// Campanhas do seletor do painel: todas menos as encerradas, com as ATIVAS na frente.
function repo_campanhas_abertas()
{
    $sql = "SELECT * FROM tb_campanhas
            WHERE status_campanha <> 'ENCERRADA'
            ORDER BY status_campanha = 'ATIVA' DESC, dt_inicio DESC, id_campanha DESC";

    $stmt = mysqli_stmt_init(db());
    mysqli_stmt_prepare($stmt, $sql);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    return mysqli_fetch_all($res, MYSQLI_ASSOC);
}

function repo_campanha_por_id($id)
{
    $sql = "SELECT * FROM tb_campanhas WHERE id_campanha = ?";

    $stmt = mysqli_stmt_init(db());
    mysqli_stmt_prepare($stmt, $sql);
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    return mysqli_fetch_assoc($res);
}

// $order_by vem pronto da lista branca do listar_campanhas() (o ORDER BY não aceita "?").
function repo_campanhas_listar($order_by)
{
    $sql = "SELECT * FROM tb_campanhas ORDER BY $order_by";

    $stmt = mysqli_stmt_init(db());
    mysqli_stmt_prepare($stmt, $sql);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    return mysqli_fetch_all($res, MYSQLI_ASSOC);
}

// O status fica com o DEFAULT do banco (ATIVA). $dt_fim pode ser null.
function repo_campanha_inserir($titulo, $descricao, $dt_inicio, $dt_fim)
{
    $sql = "INSERT INTO tb_campanhas (titulo_campanha, descricao_campanha, dt_inicio, dt_fim)
            VALUES (?, ?, ?, ?)";

    $stmt = mysqli_stmt_init(db());
    mysqli_stmt_prepare($stmt, $sql);
    mysqli_stmt_bind_param($stmt, 'ssss', $titulo, $descricao, $dt_inicio, $dt_fim);
    mysqli_stmt_execute($stmt);
    return mysqli_insert_id(db());
}

function repo_campanha_atualizar($id, $titulo, $descricao, $dt_inicio, $dt_fim)
{
    $sql = "UPDATE tb_campanhas
            SET titulo_campanha = ?, descricao_campanha = ?, dt_inicio = ?, dt_fim = ?
            WHERE id_campanha = ?";

    $stmt = mysqli_stmt_init(db());
    mysqli_stmt_prepare($stmt, $sql);
    mysqli_stmt_bind_param($stmt, 'ssssi', $titulo, $descricao, $dt_inicio, $dt_fim, $id);
    mysqli_stmt_execute($stmt);
}

function repo_campanha_status($id, $status)
{
    $sql = "UPDATE tb_campanhas SET status_campanha = ? WHERE id_campanha = ?";

    $stmt = mysqli_stmt_init(db());
    mysqli_stmt_prepare($stmt, $sql);
    mysqli_stmt_bind_param($stmt, 'si', $status, $id);
    mysqli_stmt_execute($stmt);
}

// Os pontos de entrega são cadastrados direto no DoaTEC.sql.
function repo_pontos_ativos()
{
    $sql = "SELECT id_ponto, nome_ponto, endereco_ponto
            FROM tb_pontos_entrega WHERE ativo = 1 ORDER BY nome_ponto";

    $stmt = mysqli_stmt_init(db());
    mysqli_stmt_prepare($stmt, $sql);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    return mysqli_fetch_all($res, MYSQLI_ASSOC);
}

function repo_pontos_da_campanha($id_campanha)
{
    $sql = "SELECT p.id_ponto, p.nome_ponto, p.endereco_ponto, cp.horario_entrega, cp.instrucoes_entrega
            FROM tb_campanha_pontos cp
            JOIN tb_pontos_entrega p ON p.id_ponto = cp.id_ponto
            WHERE cp.id_campanha = ?
            ORDER BY p.nome_ponto";

    $stmt = mysqli_stmt_init(db());
    mysqli_stmt_prepare($stmt, $sql);
    mysqli_stmt_bind_param($stmt, 'i', $id_campanha);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    return mysqli_fetch_all($res, MYSQLI_ASSOC);
}

// Se a campanha já tem esse ponto, só atualiza o horário e as instruções.
function repo_campanha_ponto_salvar($id_campanha, $id_ponto, $horario, $instrucoes)
{
    $sql = "INSERT INTO tb_campanha_pontos (id_campanha, id_ponto, horario_entrega, instrucoes_entrega)
            VALUES (?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE horario_entrega = VALUES(horario_entrega),
                                    instrucoes_entrega = VALUES(instrucoes_entrega)";

    $stmt = mysqli_stmt_init(db());
    mysqli_stmt_prepare($stmt, $sql);
    mysqli_stmt_bind_param($stmt, 'iiss', $id_campanha, $id_ponto, $horario, $instrucoes);
    mysqli_stmt_execute($stmt);
}

function repo_itens_da_campanha($id_campanha)
{
    $sql = "SELECT i.id_item, i.nome_item, i.unidade_medida, ci.meta_item
            FROM tb_campanha_itens ci
            JOIN tb_itens i ON i.id_item = ci.id_item
            WHERE ci.id_campanha = ?
            ORDER BY i.nome_item";

    $stmt = mysqli_stmt_init(db());
    mysqli_stmt_prepare($stmt, $sql);
    mysqli_stmt_bind_param($stmt, 'i', $id_campanha);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    return mysqli_fetch_all($res, MYSQLI_ASSOC);
}

function repo_item_por_nome($nome, $unidade)
{
    $sql = "SELECT * FROM tb_itens WHERE nome_item = ? AND unidade_medida = ?";

    $stmt = mysqli_stmt_init(db());
    mysqli_stmt_prepare($stmt, $sql);
    mysqli_stmt_bind_param($stmt, 'ss', $nome, $unidade);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    return mysqli_fetch_assoc($res);
}

function repo_item_inserir($nome, $unidade)
{
    $sql = "INSERT INTO tb_itens (nome_item, unidade_medida) VALUES (?, ?)";

    $stmt = mysqli_stmt_init(db());
    mysqli_stmt_prepare($stmt, $sql);
    mysqli_stmt_bind_param($stmt, 'ss', $nome, $unidade);
    mysqli_stmt_execute($stmt);
    return mysqli_insert_id(db());
}

// Salvar de novo o mesmo item na campanha só troca a meta.
function repo_campanha_item_salvar($id_campanha, $id_item, $meta)
{
    $sql = "INSERT INTO tb_campanha_itens (id_campanha, id_item, meta_item)
            VALUES (?, ?, ?)
            ON DUPLICATE KEY UPDATE meta_item = VALUES(meta_item)";

    $stmt = mysqli_stmt_init(db());
    mysqli_stmt_prepare($stmt, $sql);
    mysqli_stmt_bind_param($stmt, 'iii', $id_campanha, $id_item, $meta);
    mysqli_stmt_execute($stmt);
}

// true se já existe alguma doação desse item nessa campanha.
function repo_campanha_item_tem_doacoes($id_campanha, $id_item)
{
    $sql = "SELECT id_doacao FROM tb_doacoes WHERE id_campanha = ? AND id_item = ? LIMIT 1";

    $stmt = mysqli_stmt_init(db());
    mysqli_stmt_prepare($stmt, $sql);
    mysqli_stmt_bind_param($stmt, 'ii', $id_campanha, $id_item);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    return mysqli_fetch_assoc($res) !== null;
}

// Tira o item da campanha (ele continua no catálogo). true se apagou a linha.
function repo_campanha_item_remover($id_campanha, $id_item)
{
    $sql = "DELETE FROM tb_campanha_itens WHERE id_campanha = ? AND id_item = ?";

    $stmt = mysqli_stmt_init(db());
    mysqli_stmt_prepare($stmt, $sql);
    mysqli_stmt_bind_param($stmt, 'ii', $id_campanha, $id_item);
    mysqli_stmt_execute($stmt);
    return mysqli_stmt_affected_rows($stmt) == 1;
}
