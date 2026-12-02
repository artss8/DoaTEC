<?php
// Regras do organizador: totais, confirmação de entrega e imagem da campanha. Dono: Rhyan.
// Só a quantidade RECEBIDA (confirmada aqui) conta nos totais.

function organizador_apagar_arquivo_imagem($nome)
{
    // basename impede apagar fora de uploads/ (ex.: "../config.php")
    $caminho = UPLOAD_DIR . basename((string) $nome);
    if ($nome && is_file($caminho)) {
        unlink($caminho);
    }
}

function total_por_item($id_campanha, $ordem = 'nome')
{
    $order_by = $ordem === 'falta' ? 'qtd_faltante DESC, nome_item ASC' : 'nome_item ASC';
    return repo_total_por_item((int) $id_campanha, $order_by);
}

function pendentes($id_campanha)
{
    return repo_pendentes((int) $id_campanha);
}

function confirmar_recebimento($id_doacao, $qtd, $id_recebedor)
{
    $qtd = inteiro_entre($qtd, 1, 10000);
    if ($qtd === false) {
        return 'Informe uma quantidade inteira entre 1 e 10.000.';
    }
    if (!repo_confirmar_doacao((int) $id_doacao, $qtd, (int) $id_recebedor)) {
        return 'Esta doação já foi processada ou a campanha foi encerrada.';
    }
    return 'ok';
}

function salvar_imagem($id_campanha, $arquivo)
{
    $campanha = repo_campanha_por_id((int) $id_campanha);
    if (!$campanha) {
        return 'Campanha não encontrada.';
    }
    if ($campanha['status_campanha'] === 'ENCERRADA') {
        return 'Campanha encerrada não pode ser alterada.';
    }

    $erro = $arquivo['error'] ?? UPLOAD_ERR_NO_FILE;
    if ($erro === UPLOAD_ERR_NO_FILE) {
        return 'Selecione uma imagem para enviar.';
    }
    if ($erro === UPLOAD_ERR_INI_SIZE || $erro === UPLOAD_ERR_FORM_SIZE || ($arquivo['size'] ?? 0) > 2 * 1024 * 1024) {
        return 'A imagem deve ter no máximo 2 MB.';
    }
    if ($erro !== UPLOAD_ERR_OK) {
        return 'Erro ao enviar a imagem. Tente novamente.';
    }
    if ($arquivo['size'] == 0) {
        return 'O arquivo enviado está vazio.';
    }

    // Tipo pelo conteúdo, não pela extensão: o getimagesize só lê imagem de verdade, então um
    // .php renomeado para .jpg não passa. O @ esconde o aviso do PHP quando não é imagem.
    $tipos = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    $info = @getimagesize($arquivo['tmp_name']);
    if ($info === false || !isset($tipos[$info['mime']])) {
        return 'Formato inválido. Envie apenas imagens JPG, PNG ou WEBP.';
    }

    $novo_nome = bin2hex(random_bytes(16)) . '.' . $tipos[$info['mime']];
    if (!move_uploaded_file($arquivo['tmp_name'], UPLOAD_DIR . $novo_nome)) {
        return 'Não foi possível salvar a imagem enviada.';
    }

    repo_campanha_imagem($campanha['id_campanha'], $novo_nome);
    organizador_apagar_arquivo_imagem($campanha['img_campanha']);
    return 'ok';
}

function remover_imagem($id_campanha)
{
    $campanha = repo_campanha_por_id((int) $id_campanha);
    if (!$campanha) {
        return 'Campanha não encontrada.';
    }
    if ($campanha['status_campanha'] === 'ENCERRADA') {
        return 'Campanha encerrada não pode ser alterada.';
    }
    if (empty($campanha['img_campanha'])) {
        return 'A campanha não possui imagem para remover.';
    }

    repo_campanha_imagem($campanha['id_campanha'], null);
    organizador_apagar_arquivo_imagem($campanha['img_campanha']);
    return 'ok';
}
