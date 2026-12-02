<?php
/*
 * DoaTEC — admin/processar_admin.php
 * Dono: Pessoa 2 (Riva) · Tipo: recebe os formulários da pasta admin · Acesso: ADMIN
 *
 * 1) PROMPT PARA IA
 *    VISUAL (paleta do Figma, igual para todo o grupo): cores e fonte vêm
 *    SÓ de assets/css/style.css. Nunca escreva cor nas páginas (nada de
 *    hex, rgb ou style="color:..."). Use: btn-primary (verde #1B4A40),
 *    btn-outline-primary, bg-primary, text-primary, .rotulo (laranja forte
 *    #D9772B, caixa alta), .text-destaque (laranja #F2A469), .painel-verde,
 *    .titulo-grande, .card (branco) e as funções de includes/componentes.php.
 *    Fundo creme #F5F3EE, texto #1F2B28, texto suave text-secondary
 *    (#5E6B66), fonte DM Sans. Se faltar alguma classe, peça à Pessoa 3.
 *    Regras do DoaTEC: PHP procedural; sem SQL neste arquivo; ele só
 *    recebe o formulário, verifica a permissão, chama admin/funcoes.php e
 *    redireciona. Modelo pronto: usuarios/processar_usuario.php.
 *
 *    Escreva admin/processar_admin.php:
 *    require __DIR__ . '/../includes/iniciar.php'; exigir_perfil('ADMIN');
 *    switch ($_POST['acao'] ?? ''):
 *    - 'salvar_campanha': salvar_campanha([titulo, descricao, dt_inicio,
 *      dt_fim, id_ponto, horario_entrega, instrucoes_entrega], id_campanha
 *      ou null); 'ok' volta para index.php; erro volta para
 *      admin/campanha.php (com ?id= se estava editando).
 *    - 'status': mudar_status_campanha(id_campanha, status); volta para o
 *      painel com "Arrecadação pausada." ou "Arrecadação reaberta.".
 *    - 'salvar_item': salvar_item_campanha(id_campanha, nome, unidade,
 *      meta); volta para admin/itens.php?id_campanha=X.
 *    - 'remover_item': remover_item_campanha(id_campanha, id_item); volta
 *      para itens.php.
 *    Converta ids com (int). Mostre o retorno com mensagem() (verde se
 *    'ok', vermelho se erro) e use ir_para().
 *    Comente em português.
 *
 * 2) CONTEXTO
 *    Um processar para a pasta inteira, escolhendo pelo campo acao.
 *
 * 3) PASSO A PASSO (o que fazer, exatamente, nesta ordem)
 *    Ordem da pasta (Riva): 1 DoaTEC.sql > 2 repository.php > 3 funcoes.php
 *    > 4 processar_admin.php > 5 campanha.php > 6 itens.php > 7 secao_painel.php
 *    Marque [x] em cada passo quando terminar.
 *    Este arquivo é o passo 4. Modelo pronto: doador/processar_doador.php
 *    (copie a estrutura dele).
 *
 *    [ ] 1. require + exigir_perfil('ADMIN') + $acao = post_texto('acao');
 *           e, ainda antes do switch, os ids que quase toda ação usa:
 *               $id_campanha = (int) post_texto('id_campanha');
 *               $id_item     = (int) post_texto('id_item');
 *           Depois switch ($acao). Sem header, sem footer, sem HTML.
 *    [ ] 2. Leia TODO campo com post_texto('campo'); ids com
 *           (int) post_texto('campo'). Nunca $_POST direto: se vier uma
 *           lista (titulo[]=x pelo DevTools) dá erro fatal.
 *    [ ] 3. 'salvar_campanha':
 *               $id = $id_campanha;
 *               $dados = ['titulo' => post_texto('titulo'), ... as 7 chaves
 *                         do passo 4 do admin/funcoes.php, cada uma lida
 *                         com post_texto('mesmo nome da chave') ...];
 *               $resultado = salvar_campanha($dados, $id > 0 ? $id : null);
 *           'ok' -> mensagem('Campanha salva!') e ir_para('index.php').
 *           Erro -> mensagem($resultado, 'danger') e
 *           ir_para('admin/campanha.php' . ($id > 0 ? '?id=' . $id : '')).
 *    [ ] 4. 'status': mudar_status_campanha($id_campanha, post_texto('status')).
 *           'ok' -> "Arrecadação pausada." (PAUSADA), "Arrecadação reaberta."
 *           (ATIVA) ou "Campanha encerrada." (ENCERRADA). Volta para index.php.
 *    [ ] 5. 'salvar_item': salvar_item_campanha($id_campanha,
 *           post_texto('nome_item'), post_texto('unidade_medida'),
 *           post_texto('meta_item')) -> "Item salvo!".
 *           'remover_item': remover_item_campanha($id_campanha, $id_item)
 *           -> "Item removido.". Os dois voltam para
 *           'admin/itens.php?id_campanha=' . $id_campanha (com o erro, se der).
 *    [ ] 6. default: ir_para('index.php');
 *    [ ] 7. Teste de permissão: logado como DOADOR, abra
 *           http://localhost/DoaTEC/admin/processar_admin.php
 *           -> tem que aparecer "Você não tem permissão" (403).
 *
 *    Pronto quando: as 4 ações funcionam, toda ação termina em ir_para()
 *    e nenhum id vem da URL sem (int).
 */
/*
 * DoaTEC — admin/processar_admin.php
 * Dono: Pessoa 2 (Riva)
 *
 * Recebe os formulários administrativos, verifica permissões,
 * chama as funções de negócio e redireciona o usuário.
 */

// ------------------------------------------------------------
// 1. Inicialização e verificação de acesso
// ------------------------------------------------------------

require __DIR__ . '/../includes/iniciar.php';

exigir_perfil('ADMIN');

// Carrega as funções de acesso ao banco e as regras de negócio.
require_once __DIR__ . '/repository.php';
require_once __DIR__ . '/funcoes.php';

// ------------------------------------------------------------
// 2. Recupera a ação e os identificadores enviados
// ------------------------------------------------------------

$acao = post_texto('acao');

$id_campanha = (int) post_texto('id_campanha');
$id_item = (int) post_texto('id_item');

// ------------------------------------------------------------
// 3. Executa a ação solicitada
// ------------------------------------------------------------

switch ($acao) {

    // --------------------------------------------------------
    // SALVAR CAMPANHA
    // --------------------------------------------------------

    case 'salvar_campanha':

        $id = $id_campanha;

        // Recupera os dados do formulário.
        $dados = [
            'titulo' => post_texto('titulo'),
            'descricao' => post_texto('descricao'),
            'dt_inicio' => post_texto('dt_inicio'),
            'dt_fim' => post_texto('dt_fim'),
            'id_ponto' => post_texto('id_ponto'),
            'horario_entrega' => post_texto('horario_entrega'),
            'instrucoes_entrega' => post_texto('instrucoes_entrega')
        ];

        // Chama a função responsável pelas validações e gravação.
        $resultado = salvar_campanha(
            $dados,
            $id > 0 ? $id : null
        );

        if ($resultado === 'ok') {

            mensagem('Campanha salva!');
            ir_para('index.php');

        } else {

            mensagem($resultado, 'danger');

            $destino = 'admin/campanha.php';

            if ($id > 0) {
                $destino .= '?id=' . $id;
            }

            ir_para($destino);
        }

        break;

    // --------------------------------------------------------
    // ALTERAR STATUS DA CAMPANHA
    // --------------------------------------------------------

    case 'status':

        $status = post_texto('status');

        $resultado = mudar_status_campanha(
            $id_campanha,
            $status
        );

        if ($resultado === 'ok') {

            // Define a mensagem conforme o novo status.
            if ($status === 'PAUSADA') {
                mensagem('Arrecadação pausada.');

            } elseif ($status === 'ATIVA') {
                mensagem('Arrecadação reaberta.');

            } elseif ($status === 'ENCERRADA') {
                mensagem('Campanha encerrada.');
            }

        } else {

            mensagem($resultado, 'danger');
        }

        ir_para('index.php');

        break;

    // --------------------------------------------------------
    // SALVAR ITEM NA CAMPANHA
    // --------------------------------------------------------

    case 'salvar_item':

        $resultado = salvar_item_campanha(
            $id_campanha,
            post_texto('nome_item'),
            post_texto('unidade_medida'),
            post_texto('meta_item')
        );

        if ($resultado === 'ok') {

            mensagem('Item salvo!');

        } else {

            mensagem($resultado, 'danger');
        }

        ir_para(
            'admin/itens.php?id_campanha=' . $id_campanha
        );

        break;

    // --------------------------------------------------------
    // REMOVER ITEM DA CAMPANHA
    // --------------------------------------------------------

    case 'remover_item':

        $resultado = remover_item_campanha(
            $id_campanha,
            $id_item
        );

        if ($resultado === 'ok') {

            mensagem('Item removido!');

        } else {

            mensagem($resultado, 'danger');
        }

        ir_para(
            'admin/itens.php?id_campanha=' . $id_campanha
        );

        break;

    // --------------------------------------------------------
    // AÇÃO NÃO RECONHECIDA
    // --------------------------------------------------------

    default:

        ir_para('index.php');

        break;
}
