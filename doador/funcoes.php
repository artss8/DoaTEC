<?php
/*
 * DoaTEC — doador/funcoes.php
 * Dono: Arthur · Tipo: regras de negócio (sem SQL)
 *
 * Pronto. Usa as funções repo_ de doador/repository.php e campanha_atual()
 * da pasta admin. Cada função de ação devolve 'ok' ou uma mensagem de erro.
 *
 *    registrar_doacao($id_usuario, $id_item, $id_ponto, $qtd)
 *    cancelar_doacao($id_doacao, $id_usuario)
 *    minhas_doacoes($id_usuario, $ordem)   ordem: 'data', 'item' ou 'status'
 *    doador_voltar_ao_painel($texto)       usada pelo doar.php
 *
 * Registrar uma doação NÃO muda o total: só conta o que o organizador
 * confirmar. Campanha pausada bloqueia aqui, então mesmo um POST enviado
 * pelo DevTools é recusado.
 *
 * #ToDo
 *    [ ] testar com a campanha pausada (quando a pasta admin estiver pronta)
 */

// Registra a intenção de doação na campanha atual.
// Confere tudo ANTES do INSERT: se o banco recusar (FK ou CHECK), a página
// quebra com erro fatal.
function registrar_doacao($id_usuario, $id_item, $id_ponto, $qtd)
{
    // Quantidade inteira de 1 a 10.000 (texto, 2.5 ou -3 são recusados).
    // O teto evita um número gigante que a coluna DECIMAL não comporta.
    // ltrim tira zeros à esquerda: o filter_var recusaria "05".
    $qtd = ltrim(trim($qtd), '0');
    $qtd = filter_var($qtd, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 10000]]);
    if ($qtd === false) {
        return 'Informe uma quantidade inteira entre 1 e 10.000.';
    }

    // campanha_atual() é da pasta admin; enquanto não existir, não há campanha
    $campanha = function_exists('campanha_atual') ? campanha_atual() : null;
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

// Cancela uma doação do próprio usuário que ainda esteja pendente.
function cancelar_doacao($id_doacao, $id_usuario)
{
    if (!repo_doacao_cancelar($id_doacao, $id_usuario)) {
        return 'Só é possível cancelar suas doações ainda pendentes.';
    }
    return 'ok';
}

// Usada pelo doar.php quando não dá para mostrar o formulário. Se já veio um
// aviso do processar_doador.php, não repete outro parecido.
function doador_voltar_ao_painel($texto)
{
    if (empty($_SESSION['mensagens'])) {
        mensagem($texto, 'warning');
    }
    ir_para('index.php');
}

// Lista as doações do usuário. A ordem só aceita valores da lista branca,
// porque o ORDER BY não pode ir como "?" no prepared statement.
function minhas_doacoes($id_usuario, $ordem = 'data')
{
    $ordens = [
        'data'   => 'd.dt_intencao DESC, d.id_doacao DESC',
        'item'   => 'i.nome_item ASC, d.dt_intencao DESC',
        'status' => 'd.status_doacao ASC, d.dt_intencao DESC',
    ];

    if (!isset($ordens[$ordem])) {
        $ordem = 'data';
    }
    return repo_doacoes_do_usuario($id_usuario, $ordens[$ordem]);
}
