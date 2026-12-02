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
/*
 * DoaTEC — admin/itens.php
 * Dono: Pessoa 2 (Riva)
 *
 * Página responsável pelo gerenciamento dos itens e metas
 * de arrecadação de uma campanha.
 */

// ------------------------------------------------------------
// 1. Inicialização e verificação de permissão
// ------------------------------------------------------------

require __DIR__ . '/../includes/iniciar.php';

exigir_perfil('ADMIN');

// Carrega o repositório e as funções de negócio.
require_once __DIR__ . '/repository.php';
require_once __DIR__ . '/funcoes.php';

// ------------------------------------------------------------
// 2. Recupera e valida a campanha
// ------------------------------------------------------------

$id_campanha = (int) ($_GET['id_campanha'] ?? 0);

$campanha = null;
$itens = [];

if ($id_campanha > 0) {

    // Busca a campanha pelo identificador.
    $campanha = repo_campanha_por_id($id_campanha);
}

// Se a campanha não existir, retorna ao painel.
if ($campanha === null) {

    mensagem('Campanha não encontrada.', 'danger');
    ir_para('index.php');
}

// Recupera os itens associados à campanha.
$itens = repo_itens_da_campanha($id_campanha);

// ------------------------------------------------------------
// 3. Carrega o cabeçalho
// ------------------------------------------------------------

require __DIR__ . '/../includes/header.php';
?>

<div class="container py-4">

    <!-- Cabeçalho da página -->
    <div class="mb-4">

        <span class="rotulo">ADMINISTRAÇÃO</span>

        <h1 class="titulo-grande">
            Itens e metas
        </h1>

        <p class="text-secondary">
            Gerencie os itens e as quantidades que sua campanha
            pretende arrecadar.
        </p>

        <h5 class="mt-3">
            Campanha: <?= e($campanha['titulo_campanha']) ?>
        </h5>

    </div>

    <!-- -----------------------------------------------------
         4. Tabela de itens cadastrados
    ------------------------------------------------------ -->

    <div class="card shadow-sm mb-4">

        <div class="card-body p-4">

            <h2 class="h5 mb-3">
                Itens cadastrados
            </h2>

            <?php if (empty($itens)): ?>

                <?= aviso_vazio('Nenhum item nesta campanha.') ?>

            <?php else: ?>

                <div class="table-responsive">

                    <table class="table table-hover align-middle">

                        <thead>
                            <tr>
                                <th scope="col">Item</th>
                                <th scope="col">Unidade</th>
                                <th scope="col">Meta</th>
                                <th scope="col" class="text-end">
                                    Ações
                                </th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php foreach ($itens as $linha): ?>

                                <tr>

                                    <td>
                                        <?= e($linha['nome_item']) ?>
                                    </td>

                                    <td>
                                        <?= e($linha['unidade_medida']) ?>
                                    </td>

                                    <td>
                                        <?= numero($linha['meta_item']) ?>
                                    </td>

                                    <td class="text-end">

                                        <?= botao_acao(
                                            'Remover',
                                            'admin/processar_admin.php',
                                            [
                                                'acao' => 'remover_item',
                                                'id_campanha' => $id_campanha,
                                                'id_item' => (int) $linha['id_item']
                                            ],
                                            'outline-danger',
                                            'Remover este item da campanha?'
                                        ) ?>

                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

            <?php endif; ?>

        </div>

    </div>

    <!-- -----------------------------------------------------
         5. Formulário para adicionar ou atualizar item
    ------------------------------------------------------ -->

    <div class="card shadow-sm">

        <div class="card-body p-4">

            <h2 class="h5 mb-3">
                Adicionar item à campanha
            </h2>

            <p class="text-secondary">
                Informe o item, sua unidade de medida e a meta
                desejada para esta campanha.
            </p>

            <form
                action="processar_admin.php"
                method="POST"
            >

                <!-- Identifica a ação e a campanha. -->
                <input
                    type="hidden"
                    name="acao"
                    value="salvar_item"
                >

                <input
                    type="hidden"
                    name="id_campanha"
                    value="<?= e((string) $id_campanha) ?>"
                >

                <!-- Nome do item. -->
                <div class="mb-3">

                    <label
                        for="nome_item"
                        class="form-label"
                    >
                        Nome do item
                    </label>

                    <input
                        type="text"
                        class="form-control"
                        id="nome_item"
                        name="nome_item"
                        maxlength="80"
                        required
                        placeholder="Ex.: Cobertor"
                    >

                </div>

                <!-- Unidade de medida. -->
                <div class="mb-3">

                    <label
                        for="unidade_medida"
                        class="form-label"
                    >
                        Unidade de medida
                    </label>

                    <input
                        type="text"
                        class="form-control"
                        id="unidade_medida"
                        name="unidade_medida"
                        maxlength="30"
                        required
                        placeholder="unidades"
                        value="unidades"
                    >

                </div>

                <!-- Meta de arrecadação. -->
                <div class="mb-3">

                    <label
                        for="meta_item"
                        class="form-label"
                    >
                        Meta de arrecadação
                    </label>

                    <input
                        type="number"
                        class="form-control"
                        id="meta_item"
                        name="meta_item"
                        min="1"
                        max="100000"
                        step="1"
                        required
                        placeholder="Ex.: 50"
                    >

                    <div class="form-text">
                        Informe uma quantidade inteira entre 1 e 100.000.
                    </div>

                </div>

                <div class="d-flex flex-wrap gap-2">

                    <button
                        type="submit"
                        class="btn btn-primary"
                    >
                        Salvar item
                    </button>

                    <?= botao_link(
                        'Voltar ao painel',
                        'index.php',
                        'outline-primary'
                    ) ?>

                </div>

            </form>

            <p class="text-secondary small mt-3 mb-0">
                Para mudar a meta, salve o mesmo item com a meta nova.
            </p>

        </div>

    </div>

</div>

<?php
// ------------------------------------------------------------
// 6. Carrega o rodapé
// ------------------------------------------------------------

require __DIR__ . '/../includes/footer.php';
?>
