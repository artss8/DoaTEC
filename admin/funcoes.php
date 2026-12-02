<?php
// Regras do admin, sem SQL: as funções de salvar devolvem 'ok' ou a frase de erro. Dono: Pedro Riva.

// campanha_atual() e pontos_da_campanha() são usadas pelo painel, pelo doador e pelo
// organizador: o nome e as chaves que elas devolvem não podem mudar.
function campanhas_abertas()
{
    return repo_campanhas_abertas();
}

// Com $id: essa campanha, se existir e não estiver encerrada (senão null).
// Sem $id: a padrão do painel, que é a primeira das abertas.
function campanha_atual($id = 0)
{
    if ($id > 0) {
        $campanha = repo_campanha_por_id($id);
        return $campanha && $campanha['status_campanha'] !== 'ENCERRADA' ? $campanha : null;
    }
    return campanhas_abertas()[0] ?? null;
}

function pontos_da_campanha($id_campanha)
{
    return repo_pontos_da_campanha($id_campanha);
}

// Lista branca: o ORDER BY não aceita ?; o is_string barra ?ordem[]=x na URL.
function listar_campanhas($ordem)
{
    $ordens = ['titulo' => 'titulo_campanha ASC', 'inicio' => 'dt_inicio DESC', 'status' => 'status_campanha ASC'];

    if (!is_string($ordem) || !isset($ordens[$ordem])) {
        $ordem = 'inicio';
    }
    return repo_campanhas_listar($ordens[$ordem]);
}

// Campanha que ainda pode ser mexida: existe e não foi encerrada. Devolve a frase de erro ou ''.
function admin_conferir_campanha($id)
{
    $campanha = repo_campanha_por_id($id);
    if (!$campanha) {
        return 'Campanha não encontrada.';
    }
    if ($campanha['status_campanha'] === 'ENCERRADA') {
        return 'Campanha encerrada não pode ser alterada.';
    }
    return '';
}

function listar_pontos()
{
    return repo_pontos_ativos();
}

// Data do <input type="date"> (AAAA-MM-DD) conferida sem DateTime. Devolve a data ou null.
// O ano precisa ter 4 dígitos: 12345-01-01 passa no checkdate, mas o banco grava 0000-00-00.
function admin_data($texto)
{
    $p = explode('-', trim($texto));

    if (count($p) !== 3 || strlen($p[0]) !== 4 || !ctype_digit($p[0]) || !ctype_digit($p[1]) || !ctype_digit($p[2])) {
        return null;
    }
    if (!checkdate((int) $p[1], (int) $p[2], (int) $p[0])) {
        return null;
    }
    return sprintf('%04d-%02d-%02d', $p[0], $p[1], $p[2]);
}

// Sem $id cria a campanha; com $id edita. $dados tem os campos do formulário de admin/campanha.php.
function salvar_campanha($dados, $id = null)
{
    if ($id !== null) {
        $erro = admin_conferir_campanha($id);
        if ($erro !== '') {
            return $erro;
        }
    }

    $titulo     = trim($dados['titulo']);
    $descricao  = trim($dados['descricao']);
    $horario    = trim($dados['horario_entrega']);
    $instrucoes = trim($dados['instrucoes_entrega']);

    if ($titulo === '' || mb_strlen($titulo) > 120) {
        return 'Informe o título (até 120 caracteres).';
    }
    if (mb_strlen($descricao) > 2000) {
        return 'A descrição pode ter até 2000 caracteres.';
    }

    $dt_inicio = admin_data($dados['dt_inicio']);
    if ($dt_inicio === null) {
        return 'Data de início inválida.';
    }

    // Fim em branco = campanha sem data de fim (NULL no banco).
    $dt_fim = null;
    if (trim($dados['dt_fim']) !== '') {
        $dt_fim = admin_data($dados['dt_fim']);
        if ($dt_fim === null) {
            return 'Data de fim inválida.';
        }
        // O banco tem CHECK (dt_fim >= dt_inicio). No formato AAAA-MM-DD dá para comparar como texto.
        if ($dt_fim < $dt_inicio) {
            return 'A data de fim não pode ser antes do início.';
        }
    }

    // Um ponto por campanha: na edição ele não muda, e o id_ponto do formulário é ignorado.
    $pontos_atuais = $id !== null ? pontos_da_campanha($id) : [];
    if ($pontos_atuais) {
        $id_ponto = $pontos_atuais[0]['id_ponto'];
    } else {
        $id_ponto = (int) $dados['id_ponto'];
        if (!in_array($id_ponto, array_column(listar_pontos(), 'id_ponto'), true)) {
            return 'Selecione um ponto de entrega válido.';
        }
    }

    if ($horario === '' || mb_strlen($horario) > 150) {
        return 'Informe o horário de entrega.';
    }
    if (mb_strlen($instrucoes) > 2000) {
        return 'As instruções podem ter até 2000 caracteres.';
    }

    if ($id === null) {
        $id = repo_campanha_inserir($titulo, $descricao, $dt_inicio, $dt_fim);
    } else {
        repo_campanha_atualizar($id, $titulo, $descricao, $dt_inicio, $dt_fim);
    }
    repo_campanha_ponto_salvar($id, $id_ponto, $horario, $instrucoes);
    return 'ok';
}

// Pausar, reabrir ou encerrar. Encerrar é definitivo: a campanha sai do painel e não volta.
function mudar_status_campanha($id, $status)
{
    if (!in_array($status, ['ATIVA', 'PAUSADA', 'ENCERRADA'], true)) {
        return 'Status inválido.';
    }

    $erro = admin_conferir_campanha($id);
    if ($erro !== '') {
        return $erro;
    }

    repo_campanha_status($id, $status);
    return 'ok';
}

// Põe o item na campanha com a meta. Se o item já está na campanha, só troca a meta.
// Lista fixa de unidades: evita o mesmo item aparecer como "un", "unid." e "Unidade".
function unidades_medida()
{
    return ['unidades', 'pares', 'quilos', 'litros', 'metros', 'reais', 'pacotes', 'caixas'];
}

function salvar_item_campanha($id_campanha, $nome, $unidade, $meta)
{
    $nome    = trim($nome);
    $unidade = trim($unidade);
    $meta    = inteiro_entre($meta, 1, 100000);

    $erro = admin_conferir_campanha($id_campanha);
    if ($erro !== '') {
        return $erro;
    }
    if ($nome === '' || mb_strlen($nome) > 80) {
        return 'Informe o nome do item (até 80 caracteres).';
    }
    if (!in_array($unidade, unidades_medida(), true)) {
        return 'Escolha uma unidade de medida da lista.';
    }
    if ($meta === false) {
        return 'Informe uma meta inteira entre 1 e 100.000.';
    }

    // O catálogo não repete nome + unidade (UNIQUE): se o item já existe, reaproveita.
    $item = repo_item_por_nome($nome, $unidade);
    $id_item = $item ? $item['id_item'] : repo_item_inserir($nome, $unidade);

    repo_campanha_item_salvar($id_campanha, $id_item, $meta);
    return 'ok';
}

// O item só sai da campanha; no catálogo ele continua.
function remover_item_campanha($id_campanha, $id_item)
{
    $erro = admin_conferir_campanha($id_campanha);
    if ($erro !== '') {
        return $erro;
    }
    // As doações apontam para o item da campanha (FK): o banco recusaria o DELETE.
    if (repo_campanha_item_tem_doacoes($id_campanha, $id_item)) {
        return 'Este item já tem doações e não pode ser removido.';
    }
    if (!repo_campanha_item_remover($id_campanha, $id_item)) {
        return 'Item não encontrado nesta campanha.';
    }
    return 'ok';
}
