<?php
// Regras do doador (Arthur). Registrar uma doação não muda o total da campanha:
// só conta o que o organizador confirmar como recebido.

// Devolve 'ok' ou a mensagem de erro. Confere tudo antes do INSERT por causa das FKs e do CHECK.
function registrar_doacao($id_usuario, $id_campanha, $id_item, $id_ponto, $qtd)
{
    $qtd = inteiro_entre($qtd, 1, 10000);
    if ($qtd === false) {
        return 'Informe uma quantidade inteira entre 1 e 10.000.';
    }

    // pausada ou encerrada bloqueia aqui também, então um POST feito pelo DevTools é recusado
    $campanha = campanha_atual($id_campanha);
    if (!$campanha || $campanha['status_campanha'] !== 'ATIVA') {
        return 'A arrecadação está pausada no momento.';
    }
    $id_campanha = (int) $campanha['id_campanha'];

    if (repo_doador_item_da_campanha($id_campanha, $id_item) === null) {
        return 'Este item não faz parte da campanha.';
    }
    if (!repo_doador_ponto_da_campanha($id_campanha, $id_ponto)) {
        return 'Escolha um ponto de entrega da campanha.';
    }

    repo_doacao_inserir($id_usuario, $id_campanha, $id_item, $id_ponto, $qtd);
    return 'ok';
}

function cancelar_doacao($id_doacao, $id_usuario)
{
    return repo_doacao_cancelar($id_doacao, $id_usuario) ? 'ok' : 'Só é possível cancelar suas doações ainda pendentes.';
}

// Usada pelo doar.php. Não repete o aviso se já veio um do processar_doador.php.
// Volta para a mesma campanha que o doador estava olhando.
function doador_voltar_ao_painel($texto, $id_campanha = 0)
{
    if (empty($_SESSION['mensagens'])) {
        mensagem($texto, 'warning');
    }
    ir_para($id_campanha > 0 ? 'index.php?campanha=' . (int) $id_campanha : 'index.php');
}

// Lista branca: o ORDER BY não aceita ?; o is_string barra ?ordem[]=x na URL.
function minhas_doacoes($id_usuario, $ordem = 'data')
{
    $ordens = [
        'data'     => 'd.dt_intencao DESC, d.id_doacao DESC',
        'campanha' => 'c.titulo_campanha ASC, d.dt_intencao DESC',
        'item'     => 'i.nome_item ASC, d.dt_intencao DESC',
        'status'   => 'd.status_doacao ASC, d.dt_intencao DESC',
    ];
    if (!is_string($ordem) || !isset($ordens[$ordem])) {
        $ordem = 'data';
    }
    return repo_doacoes_do_usuario($id_usuario, $ordens[$ordem]);
}
