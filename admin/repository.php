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
 * 3) PASSO A PASSO (o que fazer, exatamente, nesta ordem)
 *    Ordem da pasta (Riva): 1 DoaTEC.sql > 2 repository.php > 3 funcoes.php
 *    > 4 processar_admin.php > 5 campanha.php > 6 itens.php > 7 secao_painel.php
 *    Marque [x] em cada passo quando terminar.
 *    Este arquivo é o passo 2.
 *
 *    [ ] 1. Antes de começar: faça o passo 1 (topo do database/DoaTEC.sql)
 *           e reimporte o banco.
 *    [ ] 2. Escreva PRIMEIRO estas 3: repo_campanha_atual(),
 *           repo_campanha_por_id() e repo_pontos_da_campanha().
 *           Para copiar a estrutura: uma linha só -> repo_doador_item_da_campanha()
 *           em doador/repository.php; lista -> repo_doacoes_do_usuario().
 *    [ ] 3. Vá para o admin/funcoes.php e faça o passo 1 de lá
 *           (campanha_atual e pontos_da_campanha). Commit + push e avise o
 *           grupo: são elas que destravam o painel, o doar e o relatório.
 *    [ ] 4. Volte aqui e escreva as outras 12, na ordem do prompt:
 *           campanha (listar, inserir, atualizar, status), pontos (ativos,
 *           ponto_salvar) e itens (as 6 de itens).
 *    [ ] 5. Confira cada função:
 *           - todo valor vai com ? + mysqli_stmt_bind_param;
 *           - o ÚNICO valor colado no SQL é o $order_by de
 *             repo_campanhas_listar (ele chega pronto da lista branca);
 *           - tipos do bind: 'i' para id e meta, 's' para texto e data
 *             ('AAAA-MM-DD'); $dt_fim = null com 's' grava NULL;
 *           - os dois "inserir" devolvem mysqli_insert_id(db()); atualizar, status, salvar e remover
 *             não devolvem nada.
 *    [ ] 6. Teste rápido: abra http://localhost/DoaTEC/ logado como admin.
 *           Sem campanha, tem que aparecer "Nenhuma campanha no momento."
 *           (isso só testa o repo_campanha_atual). As outras 14 são testadas
 *           de verdade nos passos 5 e 6 (campanha.php e itens.php): se lá
 *           der "Unknown column" (nome de coluna diferente do DoaTEC.sql)
 *           ou "Call to undefined function" (nome errado), volte aqui.
 *
 *    Pronto quando: as 15 funções do prompt existem com estes nomes exatos
 *    e nenhuma monta SQL juntando texto vindo do formulário.
 */
/*
 * DoaTEC — admin/repository.php
 * Dono: Pessoa 2 (Riva)
 * Tipo: consultas SQL (somente banco de dados)
 *
 * Todas as funções utilizam mysqli procedural e prepared statements.
 * As regras de negócio e validações ficam em admin/funcoes.php.
 *
 * IMPORTANTE:
 * - db() fornece a conexão mysqli.
 * - Os valores recebidos são enviados por parâmetros (?).
 * - O único trecho dinâmico de SQL é $order_by, que deve chegar
 *   validado por uma lista branca em admin/funcoes.php.
 */


/* ============================================================
   CAMPANHAS
   ============================================================ */

/**
 * Busca a campanha que deve aparecer no painel geral.
 *
 * Prioridade:
 * 1. Campanhas ATIVAS.
 * 2. Data de início mais recente.
 * 3. ID mais recente.
 *
 * Campanhas ENCERRADAS não aparecem.
 *
 * Retorna um array associativo ou null.
 */
function repo_campanha_atual()
{
    $sql = "
        SELECT *
        FROM tb_campanhas
        WHERE status_campanha <> 'ENCERRADA'
        ORDER BY
            status_campanha = 'ATIVA' DESC,
            dt_inicio DESC,
            id_campanha DESC
        LIMIT 1
    ";

    $stmt = mysqli_stmt_init(db());
    mysqli_stmt_prepare($stmt, $sql);
    mysqli_stmt_execute($stmt);

    $resultado = mysqli_stmt_get_result($stmt);
    $campanha = mysqli_fetch_assoc($resultado) ?: null;

    mysqli_free_result($resultado);
    mysqli_stmt_close($stmt);

    return $campanha;
}


/**
 * Busca uma campanha pelo seu ID.
 *
 * Retorna um array associativo ou null se não encontrar.
 */
function repo_campanha_por_id($id)
{
    $sql = "
        SELECT *
        FROM tb_campanhas
        WHERE id_campanha = ?
        LIMIT 1
    ";

    $stmt = mysqli_stmt_init(db());
    mysqli_stmt_prepare($stmt, $sql);
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);

    $resultado = mysqli_stmt_get_result($stmt);
    $campanha = mysqli_fetch_assoc($resultado) ?: null;

    mysqli_free_result($resultado);
    mysqli_stmt_close($stmt);

    return $campanha;
}


/**
 * Lista todas as campanhas.
 *
 * $order_by deve ser validado antes da chamada, usando uma lista
 * branca de ordenações permitidas em admin/funcoes.php.
 *
 * Não passe diretamente dados recebidos do formulário ou da URL.
 */
function repo_campanhas_listar($order_by)
{
    $sql = "
        SELECT *
        FROM tb_campanhas
        ORDER BY $order_by
    ";

    $stmt = mysqli_stmt_init(db());
    mysqli_stmt_prepare($stmt, $sql);
    mysqli_stmt_execute($stmt);

    $resultado = mysqli_stmt_get_result($stmt);

    $campanhas = [];

    while ($linha = mysqli_fetch_assoc($resultado)) {
        $campanhas[] = $linha;
    }

    mysqli_free_result($resultado);
    mysqli_stmt_close($stmt);

    return $campanhas;
}


/**
 * Insere uma nova campanha.
 *
 * O status não é informado porque o banco já define ATIVA
 * como valor padrão.
 *
 * $dt_fim pode ser null.
 *
 * Retorna o ID da campanha criada.
 */
function repo_campanha_inserir($titulo, $descricao, $dt_inicio, $dt_fim)
{
    $sql = "
        INSERT INTO tb_campanhas (
            titulo_campanha,
            descricao_campanha,
            dt_inicio,
            dt_fim
        )
        VALUES (?, ?, ?, ?)
    ";

    $stmt = mysqli_stmt_init(db());
    mysqli_stmt_prepare($stmt, $sql);
    mysqli_stmt_bind_param(
        $stmt,
        'ssss',
        $titulo,
        $descricao,
        $dt_inicio,
        $dt_fim
    );
    mysqli_stmt_execute($stmt);

    $id = mysqli_insert_id(db());

    mysqli_stmt_close($stmt);

    return $id;
}


/**
 * Atualiza os dados principais de uma campanha.
 *
 * Não altera imagem nem status.
 */
function repo_campanha_atualizar(
    $id,
    $titulo,
    $descricao,
    $dt_inicio,
    $dt_fim
) {
    $sql = "
        UPDATE tb_campanhas
        SET
            titulo_campanha = ?,
            descricao_campanha = ?,
            dt_inicio = ?,
            dt_fim = ?
        WHERE id_campanha = ?
    ";

    $stmt = mysqli_stmt_init(db());
    mysqli_stmt_prepare($stmt, $sql);
    mysqli_stmt_bind_param(
        $stmt,
        'ssssi',
        $titulo,
        $descricao,
        $dt_inicio,
        $dt_fim,
        $id
    );
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}


/**
 * Atualiza o status de uma campanha.
 *
 * A validação dos status permitidos fica em funcoes.php.
 */
function repo_campanha_status($id, $status)
{
    $sql = "
        UPDATE tb_campanhas
        SET status_campanha = ?
        WHERE id_campanha = ?
    ";

    $stmt = mysqli_stmt_init(db());
    mysqli_stmt_prepare($stmt, $sql);
    mysqli_stmt_bind_param($stmt, 'si', $status, $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}


/* ============================================================
   PONTOS DE ENTREGA
   ============================================================ */

/**
 * Lista os pontos de entrega ativos cadastrados no banco.
 *
 * Os pontos são cadastrados diretamente no DoaTEC.sql.
 */
function repo_pontos_ativos()
{
    $sql = "
        SELECT
            id_ponto,
            nome_ponto,
            endereco_ponto
        FROM tb_pontos_entrega
        WHERE ativo = 1
        ORDER BY nome_ponto
    ";

    $stmt = mysqli_stmt_init(db());
    mysqli_stmt_prepare($stmt, $sql);
    mysqli_stmt_execute($stmt);

    $resultado = mysqli_stmt_get_result($stmt);

    $pontos = [];

    while ($linha = mysqli_fetch_assoc($resultado)) {
        $pontos[] = $linha;
    }

    mysqli_free_result($resultado);
    mysqli_stmt_close($stmt);

    return $pontos;
}


/**
 * Busca os pontos associados a uma campanha.
 *
 * Retorna também o horário e as instruções de entrega.
 * Uma campanha pode possuir mais de um ponto.
 */
function repo_pontos_da_campanha($id_campanha)
{
    $sql = "
        SELECT
            p.id_ponto,
            p.nome_ponto,
            p.endereco_ponto,
            cp.horario_entrega,
            cp.instrucoes_entrega
        FROM tb_campanha_pontos cp
        INNER JOIN tb_pontos_entrega p
            ON p.id_ponto = cp.id_ponto
        WHERE cp.id_campanha = ?
        ORDER BY p.nome_ponto
    ";

    $stmt = mysqli_stmt_init(db());
    mysqli_stmt_prepare($stmt, $sql);
    mysqli_stmt_bind_param($stmt, 'i', $id_campanha);
    mysqli_stmt_execute($stmt);

    $resultado = mysqli_stmt_get_result($stmt);

    $pontos = [];

    while ($linha = mysqli_fetch_assoc($resultado)) {
        $pontos[] = $linha;
    }

    mysqli_free_result($resultado);
    mysqli_stmt_close($stmt);

    return $pontos;
}


/**
 * Salva o vínculo entre uma campanha e um ponto de entrega.
 *
 * Se o vínculo já existir, atualiza o horário e as instruções.
 */
function repo_campanha_ponto_salvar(
    $id_campanha,
    $id_ponto,
    $horario,
    $instrucoes
) {
    $sql = "
        INSERT INTO tb_campanha_pontos (
            id_campanha,
            id_ponto,
            horario_entrega,
            instrucoes_entrega
        )
        VALUES (?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE
            horario_entrega = VALUES(horario_entrega),
            instrucoes_entrega = VALUES(instrucoes_entrega)
    ";

    $stmt = mysqli_stmt_init(db());
    mysqli_stmt_prepare($stmt, $sql);
    mysqli_stmt_bind_param(
        $stmt,
        'iiss',
        $id_campanha,
        $id_ponto,
        $horario,
        $instrucoes
    );
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}


/* ============================================================
   ITENS DA CAMPANHA
   ============================================================ */

/**
 * Lista os itens vinculados a uma campanha.
 *
 * Retorna os dados do catálogo e a meta definida para a campanha.
 */
function repo_itens_da_campanha($id_campanha)
{
    $sql = "
        SELECT
            i.id_item,
            i.nome_item,
            i.unidade_medida,
            ci.meta_item
        FROM tb_campanha_itens ci
        INNER JOIN tb_itens i
            ON i.id_item = ci.id_item
        WHERE ci.id_campanha = ?
        ORDER BY i.nome_item
    ";

    $stmt = mysqli_stmt_init(db());
    mysqli_stmt_prepare($stmt, $sql);
    mysqli_stmt_bind_param($stmt, 'i', $id_campanha);
    mysqli_stmt_execute($stmt);

    $resultado = mysqli_stmt_get_result($stmt);

    $itens = [];

    while ($linha = mysqli_fetch_assoc($resultado)) {
        $itens[] = $linha;
    }

    mysqli_free_result($resultado);
    mysqli_stmt_close($stmt);

    return $itens;
}


/**
 * Procura um item no catálogo pelo nome e pela unidade.
 *
 * Retorna um array associativo ou null.
 */
function repo_item_por_nome($nome, $unidade)
{
    $sql = "
        SELECT *
        FROM tb_itens
        WHERE nome_item = ?
          AND unidade_medida = ?
        LIMIT 1
    ";

    $stmt = mysqli_stmt_init(db());
    mysqli_stmt_prepare($stmt, $sql);
    mysqli_stmt_bind_param($stmt, 'ss', $nome, $unidade);
    mysqli_stmt_execute($stmt);

    $resultado = mysqli_stmt_get_result($stmt);
    $item = mysqli_fetch_assoc($resultado) ?: null;

    mysqli_free_result($resultado);
    mysqli_stmt_close($stmt);

    return $item;
}


/**
 * Insere um item novo no catálogo.
 *
 * Retorna o ID do item criado.
 */
function repo_item_inserir($nome, $unidade)
{
    $sql = "
        INSERT INTO tb_itens (
            nome_item,
            unidade_medida
        )
        VALUES (?, ?)
    ";

    $stmt = mysqli_stmt_init(db());
    mysqli_stmt_prepare($stmt, $sql);
    mysqli_stmt_bind_param($stmt, 'ss', $nome, $unidade);
    mysqli_stmt_execute($stmt);

    $id = mysqli_insert_id(db());

    mysqli_stmt_close($stmt);

    return $id;
}


/**
 * Vincula um item do catálogo a uma campanha e define sua meta.
 *
 * Se o vínculo já existir, atualiza a meta.
 *
 * meta_item é DECIMAL(12,3), por isso utiliza o tipo 'd'.
 */
function repo_campanha_item_salvar($id_campanha, $id_item, $meta)
{
    $sql = "
        INSERT INTO tb_campanha_itens (
            id_campanha,
            id_item,
            meta_item
        )
        VALUES (?, ?, ?)
        ON DUPLICATE KEY UPDATE
            meta_item = VALUES(meta_item)
    ";

    $stmt = mysqli_stmt_init(db());
    mysqli_stmt_prepare($stmt, $sql);
    mysqli_stmt_bind_param(
        $stmt,
        'iid',
        $id_campanha,
        $id_item,
        $meta
    );
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}


/**
 * Verifica se existem doações relacionadas ao item da campanha.
 *
 * Retorna true se existir pelo menos uma doação; caso contrário,
 * retorna false.
 */
function repo_campanha_item_tem_doacoes($id_campanha, $id_item)
{
    $sql = "
        SELECT COUNT(*) AS total
        FROM tb_doacoes
        WHERE id_campanha = ?
          AND id_item = ?
    ";

    $stmt = mysqli_stmt_init(db());
    mysqli_stmt_prepare($stmt, $sql);
    mysqli_stmt_bind_param($stmt, 'ii', $id_campanha, $id_item);
    mysqli_stmt_execute($stmt);

    $resultado = mysqli_stmt_get_result($stmt);
    $linha = mysqli_fetch_assoc($resultado);

    mysqli_free_result($resultado);
    mysqli_stmt_close($stmt);

    return (int) $linha['total'] > 0;
}


/**
 * Remove o vínculo entre um item e uma campanha.
 *
 * O item continua cadastrado no catálogo tb_itens.
 * A regra que impede a remoção quando existem doações fica
 * em admin/funcoes.php.
 */
function repo_campanha_item_remover($id_campanha, $id_item)
{
    $sql = "
        DELETE FROM tb_campanha_itens
        WHERE id_campanha = ?
          AND id_item = ?
    ";

    $stmt = mysqli_stmt_init(db());
    mysqli_stmt_prepare($stmt, $sql);
    mysqli_stmt_bind_param($stmt, 'ii', $id_campanha, $id_item);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}
