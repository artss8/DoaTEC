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
 * 3) PASSO A PASSO (o que fazer, exatamente, nesta ordem)
 *    Ordem da pasta (Riva): 1 DoaTEC.sql > 2 repository.php > 3 funcoes.php
 *    > 4 processar_admin.php > 5 campanha.php > 6 itens.php > 7 secao_painel.php
 *    Marque [x] em cada passo quando terminar.
 *    Este arquivo é o passo 3. Modelo pronto: doador/funcoes.php.
 *
 *    [ ] 1. campanha_atual() e pontos_da_campanha(): cada uma só faz
 *           return repo_...(). Commit + push e avise o grupo NA HORA.
 *           Os nomes e as chaves do array NÃO podem mudar.
 *    [ ] 2. listar_campanhas($ordem): igual ao minhas_doacoes() do doador:
 *               $ordens = ['titulo' => 'titulo_campanha ASC',
 *                          'inicio' => 'dt_inicio DESC',
 *                          'status' => 'status_campanha ASC'];
 *               if (!is_string($ordem) || !isset($ordens[$ordem])) { $ordem = 'inicio'; }
 *           O is_string é obrigatório: ?ordem[]=x na URL vira lista e o
 *           isset quebra a página com erro fatal.
 *    [ ] 3. listar_pontos(): return repo_pontos_ativos();
 *    [ ] 4. salvar_campanha($dados, $id = null). As chaves de $dados são:
 *           titulo, descricao, dt_inicio, dt_fim, id_ponto, horario_entrega,
 *           instrucoes_entrega (o processar_admin.php monta assim).
 *           Use trim() nos textos e mb_strlen() para contar (acento conta 1).
 *           Confira nesta ordem, devolvendo a frase de erro na primeira falha:
 *           a) editando ($id !== null) e repo_campanha_por_id($id) null ->
 *              "Campanha não encontrada."
 *           b) título vazio ou mais de 120 -> "Informe o título (até 120 caracteres)."
 *           c) data de início: $p = explode('-', $data); precisa ter 3
 *              partes e checkdate((int) $p[1], (int) $p[2], (int) $p[0])
 *              -> senão "Data de início inválida." Se passou, remonte a
 *              data no formato certo e use SÓ ela daqui em diante:
 *                  $data = sprintf('%04d-%02d-%02d', $p[0], $p[1], $p[2]);
 *              (sem isso, "2026-1-5" passa e a comparação do d) erra)
 *           d) data de fim: vazia vira null; senão valida e remonta igual
 *              e precisa ser >= início (com as duas remontadas, comparar
 *              as strings funciona) -> "A data de fim não pode ser antes do início."
 *           e) ponto: NOVA campanha -> o id_ponto precisa estar em
 *              listar_pontos() (compare com (int) dos dois lados: o do
 *              formulário chega como texto). EDITANDO -> ignore o id_ponto do formulário
 *              e use o que a campanha já tem: pontos_da_campanha($id)[0]['id_ponto']
 *              (se a lista vier vazia, aí sim valide o do formulário).
 *              Isso impede ligar um segundo ponto à campanha.
 *           f) horário vazio ou mais de 150 -> "Informe o horário de entrega."
 *           Só então: sem $id -> $id = repo_campanha_inserir(...);
 *           com $id -> repo_campanha_atualizar(...). Por fim
 *           repo_campanha_ponto_salvar($id, $id_ponto, $horario, $instrucoes)
 *           e return 'ok'.
 *    [ ] 5. mudar_status_campanha($id, $status): in_array($status,
 *           ['ATIVA', 'PAUSADA', 'ENCERRADA'], true) e a campanha precisa
 *           existir; senão "Status inválido.". Depois repo_campanha_status.
 *    [ ] 6. salvar_item_campanha($id_campanha, $nome, $unidade, $meta):
 *           campanha existe; trim() no nome e na unidade; nome 1-80;
 *           unidade 1-30 (mb_strlen); meta com
 *           filter_var($meta, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 100000]])
 *           -> senão "Informe uma meta inteira entre 1 e 100.000." (sem
 *           teto, um número gigante estoura a coluna DECIMAL).
 *           $item = repo_item_por_nome($nome, $unidade);
 *           $id_item = $item ? $item['id_item'] : repo_item_inserir($nome, $unidade);
 *           repo_campanha_item_salvar($id_campanha, $id_item, $meta); 'ok'.
 *    [ ] 7. remover_item_campanha($id_campanha, $id_item): se
 *           repo_campanha_item_tem_doacoes() -> "Este item já tem doações
 *           e não pode ser removido."; senão repo_campanha_item_remover() e 'ok'.
 *
 *    Pronto quando: tudo é conferido ANTES do INSERT/UPDATE/DELETE (o
 *    banco recusa com erro fatal) e todo erro é uma frase para o usuário.
 */
