<?php
// Recebe os formulários do organizador (confirmar entrega e imagem da campanha). Dono: Rhyan.
require __DIR__ . '/../includes/iniciar.php';
exigir_perfil('ORGANIZADOR', 'ADMIN');

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    ir_para('index.php');
}

// (int) é prevenção de ataque; no "confirmar" o id da campanha só serve para voltar a ela no painel
$id_campanha = (int) post_texto('id_campanha');

switch (post_texto('acao')) {
    case 'confirmar':
        // quantidade vai como texto: quem valida é confirmar_recebimento() (sem (int), "2.5" não vira 2)
        $resultado = confirmar_recebimento((int) post_texto('id_doacao'), post_texto('qtd_recebida'), usuario_id());
        if ($resultado === 'ok') {
            mensagem('Recebimento confirmado.');
        } else {
            mensagem($resultado, 'danger');
        }
        break;

    case 'enviar_imagem':
        $resultado = salvar_imagem($id_campanha, $_FILES['imagem'] ?? []);
        if ($resultado === 'ok') {
            mensagem('Imagem da campanha salva com sucesso.');
        } else {
            mensagem($resultado, 'danger');
        }
        break;

    case 'remover_imagem':
        $resultado = remover_imagem($id_campanha);
        if ($resultado === 'ok') {
            mensagem('Imagem da campanha removida.');
        } else {
            mensagem($resultado, 'danger');
        }
        break;

    default:
        // arquivo maior que o post_max_size do php.ini: o $_POST chega vazio
        if (empty($_POST) && !empty($_SERVER['CONTENT_LENGTH'])) {
            mensagem('O arquivo enviado excede o tamanho máximo permitido.', 'danger');
        } else {
            mensagem('Ação inválida.', 'danger');
        }
}

ir_para($id_campanha > 0 ? 'index.php?campanha=' . $id_campanha : 'index.php');
