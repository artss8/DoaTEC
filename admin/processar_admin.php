<?php
// Recebe os formulários do admin, chama o admin/funcoes.php e redireciona. Dono: Pedro Riva.
require __DIR__ . '/../includes/iniciar.php';
exigir_perfil('ADMIN');

$acao = post_texto('acao');
$id_campanha = (int) post_texto('id_campanha'); // prevenção de ataque

switch ($acao) {
    case 'salvar_campanha':
        $dados = [
            'titulo'             => post_texto('titulo'),
            'descricao'          => post_texto('descricao'),
            'dt_inicio'          => post_texto('dt_inicio'),
            'dt_fim'             => post_texto('dt_fim'),
            'id_ponto'           => post_texto('id_ponto'),
            'horario_entrega'    => post_texto('horario_entrega'),
            'instrucoes_entrega' => post_texto('instrucoes_entrega'),
        ];
        $resultado = salvar_campanha($dados, $id_campanha > 0 ? $id_campanha : null);

        if ($resultado === 'ok') {
            mensagem('Campanha salva!');
            // na edição volta para a mesma campanha no painel; a nova cai na padrão
            ir_para($id_campanha > 0 ? 'index.php?campanha=' . $id_campanha : 'index.php');
        }
        $_SESSION['form_campanha'] = $dados; // volta preenchido na tela
        mensagem($resultado, 'danger');
        ir_para('admin/campanha.php' . ($id_campanha > 0 ? '?id=' . $id_campanha : ''));
        break;

    case 'status':
        $status = post_texto('status');
        $resultado = mudar_status_campanha($id_campanha, $status);

        if ($resultado === 'ok') {
            $textos = ['PAUSADA' => 'Arrecadação pausada.', 'ATIVA' => 'Arrecadação reaberta.', 'ENCERRADA' => 'Campanha encerrada.'];
            mensagem($textos[$status]);
        } else {
            mensagem($resultado, 'danger');
        }
        // encerrada sai do painel, então só volta para ela se continuar aberta
        ir_para($id_campanha > 0 && $status !== 'ENCERRADA' ? 'index.php?campanha=' . $id_campanha : 'index.php');
        break;

    case 'salvar_item':
        $resultado = salvar_item_campanha($id_campanha, post_texto('nome_item'), post_texto('unidade_medida'), post_texto('meta_item'));

        if ($resultado === 'ok') {
            mensagem('Item salvo!');
        } else {
            mensagem($resultado, 'danger');
        }
        ir_para('admin/itens.php?id_campanha=' . $id_campanha);
        break;

    case 'remover_item':
        $resultado = remover_item_campanha($id_campanha, (int) post_texto('id_item'));

        if ($resultado === 'ok') {
            mensagem('Item removido!');
        } else {
            mensagem($resultado, 'danger');
        }
        ir_para('admin/itens.php?id_campanha=' . $id_campanha);
        break;

    default:
        ir_para('index.php');
}
