<?php
/*
 * DoaTEC — doador/processar_doador.php
 * Dono: Arthur · Tipo: recebe os formulários da pasta doador · Acesso: DOADOR
 *
 * Pronto: registrar e cancelar. Não tem SQL aqui: só recebe o formulário,
 * verifica a permissão, chama doador/funcoes.php e redireciona.
 *
 * O id do doador vem SEMPRE da sessão (usuario_id()), nunca do formulário.
 * Assim ninguém doa ou cancela em nome de outra pessoa trocando o id.
 */
require __DIR__ . '/../includes/iniciar.php';
exigir_perfil('DOADOR');

$acao = post_texto('acao');

switch ($acao) {
    case 'registrar':
        $id_item  = (int) post_texto('id_item');   // (int) como visto em aula
        $id_ponto = (int) post_texto('id_ponto');
        $resultado = registrar_doacao(usuario_id(), $id_item, $id_ponto, post_texto('quantidade'));

        if ($resultado === 'ok') {
            mensagem('Doação registrada! Leve até o ponto de entrega.');
            ir_para('index.php');
        }
        mensagem($resultado, 'danger');
        ir_para('doador/doar.php?id_item=' . $id_item);
        break;

    case 'cancelar':
        $resultado = cancelar_doacao((int) post_texto('id_doacao'), usuario_id());

        if ($resultado === 'ok') {
            mensagem('Intenção de doação cancelada.', 'info');
        } else {
            mensagem($resultado, 'danger');
        }
        ir_para('index.php');
        break;

    default:
        ir_para('index.php');
}
