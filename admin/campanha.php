<?php
/*
 * DoaTEC — admin/campanha.php
 * Dono: Pessoa 2 (Riva) · Tipo: página (nova campanha / editar) · Acesso: ADMIN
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
 *    trechos PHP; todo texto com e() (inclusive nos value); Bootstrap 5.
 *    Modelo de página pronta: doador/doar.php e usuarios/cadastro.php.
 *
 *    Escreva admin/campanha.php:
 *    require __DIR__ . '/../includes/iniciar.php'; exigir_perfil('ADMIN');
 *    Se vier ?id=, carregue a campanha com repo_campanha_por_id((int)$id)
 *    e o ponto dela com pontos_da_campanha() para editar. $pontos =
 *    listar_pontos(). header.php, título "Nova campanha" ou "Editar
 *    campanha", formulário POST para admin/processar_admin.php com hidden
 *    acao=salvar_campanha e id_campanha, e os campos:
 *    - título (maxlength 120, required) e descrição (textarea)
 *    - data de início (type=date, required) e data de fim (opcional)
 *    - ponto de entrega: <select name="id_ponto"> com $pontos (se a lista
 *      vier vazia, mostre aviso_vazio('Cadastre um ponto de entrega no
 *      DoaTEC.sql.')). Na edição o ponto não muda: mostre só o nome dele
 *      como texto e mande o id_ponto num hidden.
 *    - horário de entrega (maxlength 150, ex.: "Seg a sex, das 9h às 17h")
 *      e instruções (textarea, opcional)
 *    Botão Salvar e botao_link('Cancelar', 'index.php'). footer.php.
 *
 * 2) CONTEXTO
 *    A campanha nasce aqui, pela interface (o enunciado exige). A imagem é
 *    cuidada pelo organizador, no painel dele. Os pontos de entrega em si
 *    vêm do DoaTEC.sql; aqui só se escolhe qual vale e o horário.
 *
 * 3) PASSO A PASSO (o que fazer, exatamente, nesta ordem)
 *    Ordem da pasta (Riva): 1 DoaTEC.sql > 2 repository.php > 3 funcoes.php
 *    > 4 processar_admin.php > 5 campanha.php > 6 itens.php > 7 secao_painel.php
 *    Marque [x] em cada passo quando terminar.
 *    Este arquivo é o passo 5. Modelo pronto: doador/doar.php (lógica no
 *    topo, depois header, HTML e footer).
 *
 *    [ ] 1. Topo (ANTES do header.php):
 *               $id = (int) ($_GET['id'] ?? 0);
 *               $campanha = null;
 *               $ponto_atual = null;
 *               if ($id > 0) {
 *                   $campanha = repo_campanha_por_id($id);
 *                   se null -> mensagem('Campanha não encontrada.', 'danger')
 *                              e ir_para('index.php');
 *                   $ponto_atual = pontos_da_campanha($id)[0] ?? null;
 *               }
 *               $pontos = listar_pontos();
 *    [ ] 2. Título da página: $campanha ? 'Editar campanha' : 'Nova campanha'.
 *    [ ] 3. Formulário com os campos do prompt. Na edição, os value vêm
 *           preenchidos: e($campanha['titulo_campanha'] ?? ''), dt_inicio,
 *           dt_fim, descricao_campanha; horário e instruções vêm de
 *           $ponto_atual['horario_entrega'] e ['instrucoes_entrega'].
 *           Hidden id_campanha = $id (0 quando é nova).
 *           O name= de cada campo é EXATAMENTE: titulo, descricao,
 *           dt_inicio, dt_fim, id_ponto, horario_entrega,
 *           instrucoes_entrega (o processar_admin.php lê esses nomes).
 *    [ ] 4. Ponto: nova -> <select name="id_ponto"> com $pontos (sem
 *           pontos -> aviso_vazio do prompt). Editando com $ponto_atual ->
 *           só o texto e($ponto_atual['nome_ponto']) + hidden id_ponto.
 *    [ ] 5. Teste: logado como admin, clique "Nova campanha" no painel e
 *           salve uma campanha -> o painel passa a mostrar a campanha.
 *           Teste os erros: título vazio e data de fim antes do início.
 *    [ ] 6. Teste a edição: abra admin/campanha.php?id=1, mude o horário
 *           e salve -> o painel mostra o horário novo (e continua 1 ponto).
 *    [ ] 7. Print da tela para o manual.
 *
 *    Pronto quando: cria e edita sem erro, e a campanha aparece no painel
 *    de todo mundo.
 */
