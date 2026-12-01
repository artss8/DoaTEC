<?php
/*
 * DoaTEC — admin/repository.php
 * Dono: Pessoa 2 (Riva) · Tipo: consultas SQL (só SQL, sem regra)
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
 *    Regras do DoaTEC: PHP procedural (sem classe, objeto ou PDO); banco
 *    MariaDB com mysqli procedural e prepared statement no padrão da aula:
 *    $stmt = mysqli_stmt_init(db()); mysqli_stmt_prepare($stmt, $sql);
 *    mysqli_stmt_bind_param(...); mysqli_stmt_execute($stmt);
 *    mysqli_stmt_get_result($stmt). Modelo pronto: usuarios/repository.php
 *    e organizador/repository.php. SQL só aqui, regra só em funcoes.php.
 *    Toda função começa com repo_ (os nomes não podem se repetir entre
 *    pastas).
 *
 *    BANCO REAL (database/DoaTEC.sql). Confira os nomes lá:
 *    tb_campanhas(id_campanha, titulo_campanha, descricao_campanha,
 *      img_campanha, dt_inicio DATE, dt_fim DATE NULL, status_campanha
 *      ENUM('ATIVA','PAUSADA','ENCERRADA'))
 *    tb_itens(id_item, nome_item, unidade_medida, descricao_item, ativo)
 *      = catálogo; UNIQUE(nome_item, unidade_medida). NÃO tem id_campanha.
 *    tb_campanha_itens(id_campanha, id_item, meta_item) = item na campanha
 *      com a meta. PK (id_campanha, id_item).
 *    tb_pontos_entrega(id_ponto, nome_ponto, endereco_ponto, ativo)
 *      = cadastrados DIRETO no DoaTEC.sql (decisão do grupo: sem tela).
 *    tb_campanha_pontos(id_campanha, id_ponto, horario_entrega,
 *      instrucoes_entrega) = ponto usado na campanha, com o horário.
 *    tb_doacoes(id_doacao, id_usuario, id_campanha, id_item, id_ponto,
 *      qtd_prometida, qtd_recebida, status_doacao, dt_intencao, ...)
 *    tb_campanha_organizadores: não é usada pelo sistema (pode ficar vazia).
 *
 *    Escreva admin/repository.php com:
 *    CAMPANHA
 *    - repo_campanha_atual(): a campanha que aparece no painel de todo
 *      mundo. SELECT * FROM tb_campanhas WHERE status_campanha <>
 *      'ENCERRADA' ORDER BY status_campanha = 'ATIVA' DESC, dt_inicio DESC,
 *      id_campanha DESC LIMIT 1. Array ou null.
 *    - repo_campanha_por_id($id): SELECT * da campanha, array ou null
 *      (o organizador/relatorio.php e o organizador/funcoes.php já usam).
 *    - repo_campanhas_listar($order_by): todas; $order_by já validado.
 *    - repo_campanha_inserir($titulo, $descricao, $dt_inicio, $dt_fim):
 *      devolve mysqli_insert_id(db()). $dt_fim pode ser null.
 *    - repo_campanha_atualizar($id, $titulo, $descricao, $dt_inicio, $dt_fim)
 *    - repo_campanha_status($id, $status)
 *    PONTOS DE ENTREGA (os pontos vêm do SQL; aqui só se liga à campanha)
 *    - repo_pontos_ativos(): SELECT id_ponto, nome_ponto, endereco_ponto
 *      FROM tb_pontos_entrega WHERE ativo = 1 ORDER BY nome_ponto.
 *    - repo_pontos_da_campanha($id_campanha): JOIN tb_campanha_pontos com
 *      tb_pontos_entrega, devolvendo id_ponto, nome_ponto, endereco_ponto,
 *      horario_entrega, instrucoes_entrega.
 *    - repo_campanha_ponto_salvar($id_campanha, $id_ponto, $horario,
 *      $instrucoes): INSERT ... ON DUPLICATE KEY UPDATE horario_entrega =
 *      VALUES(horario_entrega), instrucoes_entrega = VALUES(instrucoes_entrega).
 *    ITENS DA CAMPANHA
 *    - repo_itens_da_campanha($id_campanha): JOIN tb_campanha_itens com
 *      tb_itens (id_item, nome_item, unidade_medida, meta_item), por nome.
 *    - repo_item_por_nome($nome, $unidade): procura no catálogo; array ou null.
 *    - repo_item_inserir($nome, $unidade): devolve mysqli_insert_id(db()).
 *    - repo_campanha_item_salvar($id_campanha, $id_item, $meta): INSERT ...
 *      ON DUPLICATE KEY UPDATE meta_item = VALUES(meta_item).
 *    - repo_campanha_item_tem_doacoes($id_campanha, $id_item): COUNT em
 *      tb_doacoes > 0.
 *    - repo_campanha_item_remover($id_campanha, $id_item): DELETE em
 *      tb_campanha_itens (o item continua no catálogo).
 *    Comente em português.
 *
 * 2) CONTEXTO
 *    Só executa o SQL. As decisões (pode remover? data válida?) ficam em
 *    admin/funcoes.php. O banco recusa com erro fatal (UNIQUE, FK, CHECK),
 *    então o funcoes.php confere ANTES de chamar o INSERT/DELETE.
 *
 * 3) #ToDo
 *    [ ] funções de campanha (repo_campanha_atual e repo_campanha_por_id
 *        primeiro: elas destravam o painel, o doar e o relatório)
 *    [ ] funções de pontos
 *    [ ] funções de itens
 */
