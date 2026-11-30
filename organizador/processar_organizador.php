<?php
/*
 * DoaTEC — organizador/processar_organizador.php
 * Dono: Rhyan (Pessoa 4) · Tipo: controlador de formulários da pasta organizador
 * Acesso: ORGANIZADOR, ADMIN
 *
 * Recebe os formulários POST do organizador, verifica o perfil permitido,
 * chama as funções de regra de negócio em organizador/funcoes.php e
 * redireciona de volta para o painel com feedback ao usuário.
 *
 * #ToDo
 *    [ ] testar acesso 403 para usuário DOADOR (GET e POST)
 *    [ ] executar teste dos cobertores (12 -> 14, segundo clique continua 14)
 */

require __DIR__ . '/../includes/iniciar.php';
exigir_perfil('ORGANIZADOR', 'ADMIN');

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    ir_para('index.php');
}

switch ($_POST['acao'] ?? '') {
    case 'confirmar':
        $resultado = confirmar_recebimento(
            (int) ($_POST['id_doacao'] ?? 0),
            (int) ($_POST['qtd_recebida'] ?? 0),
            usuario_id()
        );
        if ($resultado === 'ok') {
            mensagem('Recebimento confirmado.', 'success');
        } else {
            mensagem($resultado, 'danger');
        }
        break;

    case 'enviar_imagem':
        $resultado = salvar_imagem(
            (int) ($_POST['id_campanha'] ?? 0),
            $_FILES['imagem'] ?? []
        );
        if ($resultado === 'ok') {
            mensagem('Imagem da campanha salva com sucesso.', 'success');
        } else {
            mensagem($resultado, 'danger');
        }
        break;

    case 'remover_imagem':
        $resultado = remover_imagem((int) ($_POST['id_campanha'] ?? 0));
        if ($resultado === 'ok') {
            mensagem('Imagem da campanha removida.', 'success');
        } else {
            mensagem($resultado, 'danger');
        }
        break;

    default:
        // Quando o upload ultrapassa post_max_size no PHP, $_POST chega vazio
        // mesmo com Content-Length preenchido na requisição.
        if (empty($_POST) && !empty($_SERVER['CONTENT_LENGTH'])) {
            mensagem('O arquivo enviado excede o tamanho máximo permitido.', 'danger');
        } else {
            mensagem('Ação inválida.', 'danger');
        }
        break;
}

ir_para('index.php');
