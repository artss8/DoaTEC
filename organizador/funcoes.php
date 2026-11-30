<?php
/*
 * DoaTEC — organizador/funcoes.php
 * Dono: Rhyan (Pessoa 4) · Tipo: regras de negócio (sem SQL)
 *
 * Regras do organizador em PHP procedural:
 *   - total_por_item($id_campanha, $ordem = 'nome')
 *   - pendentes($id_campanha)
 *   - confirmar_recebimento($id_doacao, $qtd, $id_recebedor)
 *   - salvar_imagem($id_campanha, $arquivo)
 *   - remover_imagem($id_campanha)
 *
 * Regra central: somente a quantidade efetivamente RECEBIDA conta nos totais.
 *
 * #ToDo
 *    [ ] testar upload de .php renomeado para .jpg no navegador/XAMPP
 *    [ ] validar integração final quando admin/ e doador/ estiverem prontos
 */

// Busca os dados básicos da campanha priorizando repo_campanha_por_id (pasta admin)
// e usando repo_organizador_imagem_atual como apoio enquanto admin não estiver pronto.
function organizador_buscar_campanha($id_campanha)
{
    if (function_exists('repo_campanha_por_id')) {
        return repo_campanha_por_id($id_campanha);
    }

    return repo_organizador_imagem_atual($id_campanha);
}

// Apaga do disco uma imagem de campanha usando apenas basename() para evitar traversal.
function organizador_apagar_arquivo_imagem($nome_arquivo)
{
    if (empty($nome_arquivo) || !defined('UPLOAD_DIR')) {
        return;
    }

    $caminho = rtrim(UPLOAD_DIR, '/\\') . '/' . basename((string) $nome_arquivo);
    if (is_file($caminho)) {
        unlink($caminho);
    }
}

// Única função do sistema que retorna os totais arrecadados por item da campanha.
// Aceita apenas ordenação por 'nome' (padrão) ou 'falta'.
function total_por_item($id_campanha, $ordem = 'nome')
{
    $id_campanha = (int) $id_campanha;
    if ($id_campanha <= 0) {
        return [];
    }

    $ordens = [
        'nome'  => 'nome_item ASC',
        'falta' => 'qtd_faltante DESC, nome_item ASC',
    ];

    $chave = (is_string($ordem) && isset($ordens[$ordem])) ? $ordem : 'nome';

    return repo_total_por_item($id_campanha, $ordens[$chave]);
}

// Lista as entregas pendentes de confirmação da campanha informada.
function pendentes($id_campanha)
{
    $id_campanha = (int) $id_campanha;
    if ($id_campanha <= 0) {
        return [];
    }

    return repo_pendentes($id_campanha);
}

// Confirma o recebimento de uma doação pendente com quantidade inteira >= 1.
// Retorna 'ok' ou mensagem de erro amigável.
function confirmar_recebimento($id_doacao, $qtd, $id_recebedor)
{
    $id_doacao = (int) $id_doacao;
    $id_recebedor = (int) $id_recebedor;
    $qtd_validada = filter_var($qtd, FILTER_VALIDATE_INT);

    if ($id_doacao <= 0 || $id_recebedor <= 0) {
        return 'Dados inválidos para confirmar o recebimento.';
    }

    if ($qtd_validada === false || $qtd_validada < 1) {
        return 'A quantidade recebida deve ser um número inteiro maior ou igual a 1.';
    }

    if (!repo_confirmar_doacao($id_doacao, $qtd_validada, $id_recebedor)) {
        return 'Esta doação já tinha sido processada.';
    }

    return 'ok';
}

// Valida e salva uma nova imagem para a campanha, trocando a antiga apenas após gravar no banco.
// Retorna 'ok' ou mensagem de erro.
function salvar_imagem($id_campanha, $arquivo)
{
    $id_campanha = (int) $id_campanha;
    if ($id_campanha <= 0) {
        return 'Campanha inválida.';
    }

    $campanha = organizador_buscar_campanha($id_campanha);
    if (!$campanha) {
        return 'Campanha não encontrada.';
    }

    if (!is_array($arquivo) || !isset($arquivo['error'])) {
        return 'Nenhum arquivo de imagem enviado.';
    }

    $erro = (int) $arquivo['error'];
    if ($erro === UPLOAD_ERR_NO_FILE) {
        return 'Selecione uma imagem para enviar.';
    }
    if ($erro === UPLOAD_ERR_INI_SIZE || $erro === UPLOAD_ERR_FORM_SIZE) {
        return 'A imagem excede o tamanho máximo permitido de 2 MB.';
    }
    if ($erro !== UPLOAD_ERR_OK) {
        return 'Erro ao enviar a imagem. Tente novamente.';
    }

    if (empty($arquivo['tmp_name']) || !is_uploaded_file($arquivo['tmp_name'])) {
        return 'Arquivo de envio inválido.';
    }

    $tamanho = filesize($arquivo['tmp_name']);
    if ($tamanho === false || $tamanho <= 0) {
        return 'O arquivo enviado está vazio.';
    }
    if ($tamanho > 2 * 1024 * 1024) {
        return 'A imagem deve ter no máximo 2 MB.';
    }

    // Valida o tipo MIME real pelo conteúdo do arquivo, nunca pela extensão enviada.
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    if ($finfo === false) {
        return 'Não foi possível validar o tipo da imagem.';
    }
    $mime = finfo_file($finfo, $arquivo['tmp_name']);
    finfo_close($finfo); // no PHP 8 o finfo não é mais "resource"; fecha direto

    $extensoes = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];
    if (!is_string($mime) || !isset($extensoes[$mime])) {
        return 'Formato inválido. Envie apenas imagens JPG, PNG ou WEBP.';
    }

    // Confirma que o conteúdo é decodificável como imagem real.
    if (getimagesize($arquivo['tmp_name']) === false) {
        return 'O arquivo enviado não é uma imagem válida.';
    }

    if (!defined('UPLOAD_DIR')) {
        return 'Pasta de destino das imagens não configurada.';
    }

    $dir_upload = rtrim(UPLOAD_DIR, '/\\') . '/';
    if (!is_dir($dir_upload) || !is_writable($dir_upload)) {
        return 'Pasta de destino das imagens não está disponível para gravação.';
    }

    $novo_nome = bin2hex(random_bytes(16)) . '.' . $extensoes[$mime];
    $destino = $dir_upload . $novo_nome;

    if (!move_uploaded_file($arquivo['tmp_name'], $destino)) {
        return 'Não foi possível salvar a imagem enviada.';
    }

    if (!repo_campanha_imagem($id_campanha, $novo_nome)) {
        if (is_file($destino)) {
            unlink($destino);
        }
        return 'Não foi possível registrar a imagem da campanha no banco.';
    }

    // Só apaga a imagem antiga depois de confirmar a atualização no banco.
    if (!empty($campanha['img_campanha']) && $campanha['img_campanha'] !== $novo_nome) {
        organizador_apagar_arquivo_imagem($campanha['img_campanha']);
    }

    return 'ok';
}

// Remove a referência da imagem no banco e apaga o arquivo antigo da pasta uploads/.
function remover_imagem($id_campanha)
{
    $id_campanha = (int) $id_campanha;
    if ($id_campanha <= 0) {
        return 'Campanha inválida.';
    }

    $campanha = organizador_buscar_campanha($id_campanha);
    if (!$campanha) {
        return 'Campanha não encontrada.';
    }

    if (empty($campanha['img_campanha'])) {
        return 'A campanha não possui imagem para remover.';
    }

    $imagem_antiga = $campanha['img_campanha'];
    if (!repo_campanha_imagem($id_campanha, null)) {
        return 'Não foi possível remover a imagem da campanha.';
    }

    organizador_apagar_arquivo_imagem($imagem_antiga);

    return 'ok';
}
