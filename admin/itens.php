<?php
/*
 * DoaTEC — admin/itens.php
 * Dono: Pessoa 2 (Riva) · Tipo: página (itens e metas) · Acesso: ADMIN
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
 *    Regras do DoaTEC: PHP procedural; página só com HTML e pequenos
 *    trechos PHP; todo texto com e(); Bootstrap 5 e as funções de
 *    includes/componentes.php (botao_acao, aviso_vazio, numero).
 *
 *    Escreva admin/itens.php:
 *    require __DIR__ . '/../includes/iniciar.php'; exigir_perfil('ADMIN');
 *    $id_campanha = (int) ($_GET['id_campanha'] ?? 0); carregue a campanha
 *    com repo_campanha_por_id (se não existir, mensagem de erro e
 *    ir_para('index.php')). $itens = repo_itens_da_campanha($id_campanha).
 *    header.php, título "Itens e metas — {campanha}", tabela com Item,
 *    Unidade e Meta (numero()) e, por linha, botao_acao Remover para
 *    admin/processar_admin.php com acao=remover_item, id_campanha, id_item
 *    e confirmação. Abaixo, formulário POST para admin/processar_admin.php
 *    com hidden acao=salvar_item e id_campanha, e os campos nome do item
 *    (maxlength 80), unidade (maxlength 30, placeholder "unidades") e meta
 *    (type=number, min 1, step 1). Texto pequeno: "Para mudar a meta,
 *    salve o mesmo item com a meta nova." footer.php.
 *
 * 2) CONTEXTO
 *    A meta é por item. É com ela que a view vw_arrecadacao_item calcula
 *    quanto falta. O item fica no catálogo (tb_itens) e a meta na campanha
 *    (tb_campanha_itens).
 *
 * 3) PASSO A PASSO (o que fazer, exatamente, nesta ordem)
 *    Ordem da pasta (Riva): 1 DoaTEC.sql > 2 repository.php > 3 funcoes.php
 *    > 4 processar_admin.php > 5 campanha.php > 6 itens.php > 7 secao_painel.php
 *    Marque [x] em cada passo quando terminar.
 *    Este arquivo é o passo 6. Modelo pronto: doador/doar.php (topo) e
 *    doador/secao_painel.php (tabela).
 *
 *    [ ] 1. Topo (ANTES do header.php): $id_campanha e $campanha como no
 *           prompt; campanha inexistente -> mensagem('Campanha não
 *           encontrada.', 'danger') e ir_para('index.php').
 *    [ ] 2. Tabela: Item, Unidade, Meta (numero($linha['meta_item'])) e
 *           botao_acao('Remover', 'admin/processar_admin.php',
 *           ['acao' => 'remover_item', 'id_campanha' => $id_campanha,
 *           'id_item' => $linha['id_item']], 'outline-danger',
 *           'Remover este item da campanha?'). Lista vazia ->
 *           aviso_vazio('Nenhum item nesta campanha.').
 *    [ ] 3. Formulário de item do prompt (hidden acao=salvar_item e
 *           id_campanha) + botao_link('Voltar ao painel', 'index.php').
 *           Os name= dos campos são EXATAMENTE nome_item, unidade_medida e
 *           meta_item (o processar_admin.php lê esses nomes). Meta com
 *           type=number min="1" max="100000" step="1".
 *    [ ] 4. Teste (enquanto o painel não tem o botão, abra pela URL
 *           admin/itens.php?id_campanha=1):
 *           - salve "Cobertor / unidades / 50" -> aparece na tabela e no
 *             card "O que falta doar?" do painel (o botão "Quero doar" só
 *             aparece para quem está logado como DOADOR);
 *           - salve "Cobertor / unidades / 60" -> a meta muda, não duplica;
 *           - entre como doador, doe 1 cobertor; volte como admin e tente
 *             Remover -> tem que recusar ("Este item já tem doações...").
 *    [ ] 5. Print da tela para o manual.
 *
 *    Pronto quando: adiciona, muda a meta e remove (só sem doações).
 */
