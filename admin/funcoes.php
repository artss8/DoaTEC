<?php
/*
 * DoaTEC — admin/funcoes.php
 * Dono: Pessoa 2 (Riva) · Tipo: regras de negócio (sem SQL)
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
 *    Regras do DoaTEC: PHP procedural (sem classe, objeto ou PDO); aqui
 *    NÃO tem SQL: use as funções repo_ de admin/repository.php. Funções de
 *    salvar devolvem 'ok' ou uma mensagem de erro para a página mostrar.
 *    Modelo pronto: usuarios/funcoes.php.
 *
 *    Escreva admin/funcoes.php com:
 *    USADAS POR OUTRAS PASTAS (o nome e as chaves não podem mudar)
 *    - campanha_atual(): return repo_campanha_atual(). Array com
 *      id_campanha, titulo_campanha, descricao_campanha, img_campanha,
 *      dt_inicio, dt_fim, status_campanha, ou null. Usada pelo painel, pelo
 *      doador/doar.php, pelo doador/funcoes.php e pelo relatório.
 *    - pontos_da_campanha($id_campanha): return
 *      repo_pontos_da_campanha($id_campanha). Lista com id_ponto,
 *      nome_ponto, endereco_ponto, horario_entrega, instrucoes_entrega.
 *      Usada pelo painel (hero) e pelo doador/doar.php.
 *    DO ADMIN
 *    - listar_campanhas($ordem): só aceita 'titulo', 'inicio' ou 'status'
 *      (lista branca convertida em ORDER BY); outro valor vira 'inicio'.
 *    - listar_pontos(): return repo_pontos_ativos() (para o select da tela
 *      de campanha).
 *    - salvar_campanha($dados, $id = null): título obrigatório até 120;
 *      datas válidas com explode('-') + checkdate() (não use DateTime, é
 *      classe); fim vazio vira null; fim >= início; id_ponto precisa estar
 *      em listar_pontos(); horário obrigatório até 150. Insere ou atualiza
 *      a campanha e depois chama repo_campanha_ponto_salvar(). Um ponto por
 *      campanha: na edição o ponto não muda, só horário e instruções.
 *    - mudar_status_campanha($id, $status): só ATIVA, PAUSADA ou ENCERRADA.
 *    - salvar_item_campanha($id_campanha, $nome, $unidade, $meta): nome
 *      obrigatório até 80, unidade obrigatória até 30 (ex.: "unidades",
 *      "litros"), meta inteira >= 1 (filter_var FILTER_VALIDATE_INT). Se o
 *      item ainda não existe no catálogo (repo_item_por_nome), cria com
 *      repo_item_inserir. Depois repo_campanha_item_salvar (se o item já
 *      estava na campanha, só atualiza a meta).
 *    - remover_item_campanha($id_campanha, $id_item): recusa com "Este item
 *      já tem doações e não pode ser removido." se
 *      repo_campanha_item_tem_doacoes() for verdadeiro.
 *    Comente em português.
 *
 * 2) CONTEXTO
 *    A meta é por item dentro da campanha (50 cobertores, 30 meias). Os
 *    pontos de entrega são cadastrados no DoaTEC.sql; a tela de campanha só
 *    escolhe qual ponto vale para ela e qual o horário. Sem ponto ligado à
 *    campanha, ninguém consegue doar (o banco exige id_ponto).
 *
 * 3) #ToDo
 *    [ ] campanha_atual e pontos_da_campanha (avisar o Arthur e o Rhyan)
 *    [ ] listar_campanhas com lista branca e listar_pontos
 *    [ ] salvar_campanha com validação de datas e ponto
 *    [ ] mudar_status_campanha
 *    [ ] salvar_item_campanha e remover_item_campanha
 */
