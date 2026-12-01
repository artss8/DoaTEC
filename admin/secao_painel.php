<?php
/*
 * DoaTEC — admin/secao_painel.php
 * Dono: Pessoa 2 (Riva) · Tipo: seção do painel (incluída por includes/painel.php)
 * Aparece para: ADMIN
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
 *    Regras do DoaTEC: PHP procedural; este arquivo só tem HTML e pequenos
 *    trechos PHP; todo texto com e(); Bootstrap 5 e as funções de
 *    includes/componentes.php. NÃO inclua header, footer nem iniciar: o
 *    painel já fez isso. Modelo pronto: doador/secao_painel.php.
 *
 *    Escreva admin/secao_painel.php. Primeiras linhas:
 *        if (!defined('BASE_URL')) { exit; }   (bloqueia abrir pela URL)
 *    <section class="secao"> com <p class="rotulo">Administração</p>,
 *    <h2 class="titulo-secao">Campanhas</h2> e um card com a tabela de
 *    listar_campanhas($_GET['ordem'] ?? 'inicio'): títulos com
 *    link_ordenar (titulo, inicio, status), título, período, badge_status()
 *    e, por linha: botao_link('Editar', 'admin/campanha.php?id=' . id),
 *    botao_link('Itens e metas', 'admin/itens.php?id_campanha=' . id) e
 *    botao_acao('Pausar' ou 'Reabrir', 'admin/processar_admin.php',
 *    ['acao' => 'status', 'id_campanha' => id, 'status' => 'PAUSADA' ou
 *    'ATIVA'], 'outline-primary').
 *    No foreach use outro nome, ex.: foreach ($lista as $linha). NÃO use
 *    $campanha, $itens, $pontos nem $perfil: o painel e a seção do
 *    organizador (incluída logo depois) usam essas variáveis.
 *    Lista vazia: aviso_vazio('Nenhuma campanha cadastrada.').
 *
 * 2) CONTEXTO
 *    Os botões Nova campanha e Usuários e perfis já aparecem no painel
 *    (mesmo sem campanha). Aqui fica a gestão das campanhas. Abaixo desta
 *    seção o admin também vê a do organizador.
 *
 * 3) #ToDo
 *    [ ] tabela de campanhas ordenável
 *    [ ] Editar, Itens e metas, Pausar/Reabrir
 *    [ ] print para o manual
 */
