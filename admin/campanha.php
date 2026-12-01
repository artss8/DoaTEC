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
 * 3) #ToDo
 *    [ ] modo novo e modo editar
 *    [ ] select de ponto + horário
 *    [ ] print para o manual
 */
