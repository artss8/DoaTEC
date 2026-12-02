<?php
// Recebe os formulários do doador (Arthur): registrar e cancelar.
// O id do doador vem sempre da sessão, nunca do formulário, então ninguém doa em nome de outro.
require __DIR__ . '/../includes/iniciar.php';
exigir_perfil('DOADOR');

switch (post_texto('acao')) {
    case 'registrar':
        $id_campanha = (int) post_texto('id_campanha'); // prevenção de ataque
        $id_item     = (int) post_texto('id_item');
        $id_ponto    = (int) post_texto('id_ponto');
        $resultado = registrar_doacao(usuario_id(), $id_campanha, $id_item, $id_ponto, post_texto('quantidade'));

        if ($resultado === 'ok') {
            mensagem('Doação registrada! Leve até o ponto de entrega.');
            ir_para($id_campanha > 0 ? 'index.php?campanha=' . $id_campanha : 'index.php');
        }
        mensagem($resultado, 'danger');
        ir_para('doador/doar.php?id_campanha=' . $id_campanha . '&id_item=' . $id_item);
        break;

    case 'cancelar':
        $resultado = cancelar_doacao((int) post_texto('id_doacao'), usuario_id());

        if ($resultado === 'ok') {
            mensagem('Intenção de doação cancelada.', 'info');
        } else {
            mensagem($resultado, 'danger');
        }
        // volta para a campanha que o doador estava olhando no painel
        $id_campanha = (int) post_texto('id_campanha');
        ir_para($id_campanha > 0 ? 'index.php?campanha=' . $id_campanha : 'index.php');
        break;

    default:
        ir_para('index.php');
}
