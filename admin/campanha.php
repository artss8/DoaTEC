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
/*
 * DoaTEC — admin/campanha.php
 * Dono: Pessoa 2 (Riva)
 *
 * Página responsável por cadastrar e editar campanhas.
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
// 2. Identifica se é uma campanha nova ou uma edição
// ------------------------------------------------------------

$id = (int) ($_GET['id'] ?? 0);

$campanha = null;
$ponto_atual = null;

if ($id > 0) {

    // Busca os dados da campanha.
    $campanha = repo_campanha_por_id($id);

    // Se não encontrar, retorna ao painel.
    if ($campanha === null) {
        mensagem('Campanha não encontrada.', 'danger');
        ir_para('index.php');
    }

    // Recupera o ponto de entrega associado à campanha.
    $ponto_atual = pontos_da_campanha($id)[0] ?? null;
}

// Recupera os pontos de entrega disponíveis.
$pontos = listar_pontos();

// Define o título da página.
$titulo_pagina = $campanha
    ? 'Editar campanha'
    : 'Nova campanha';

// Verifica se é necessário selecionar um ponto.
$precisa_selecionar_ponto = $ponto_atual === null;

// Verifica se não existem pontos disponíveis para seleção.
$sem_pontos = $precisa_selecionar_ponto && empty($pontos);

// ------------------------------------------------------------
// 3. Carrega o cabeçalho
// ------------------------------------------------------------

require __DIR__ . '/../includes/header.php';
?>

<div class="container py-4">

    <div class="row justify-content-center">

        <div class="col-lg-8">

            <div class="mb-4">
                <span class="rotulo">ADMINISTRAÇÃO</span>

                <h1 class="titulo-grande">
                    <?= e($titulo_pagina) ?>
                </h1>

                <p class="text-secondary">
                    <?= $campanha
                        ? 'Atualize as informações da campanha.'
                        : 'Preencha os dados para criar uma nova campanha.' ?>
                </p>
            </div>

            <div class="card shadow-sm">
                <div class="card-body p-4">

                    <form
                        action="processar_admin.php"
                        method="POST"
                    >

                        <!-- Identifica a ação e a campanha. -->
                        <input
                            type="hidden"
                            name="acao"
                            value="salvar_campanha"
                        >

                        <input
                            type="hidden"
                            name="id_campanha"
                            value="<?= e((string) $id) ?>"
                        >

                        <!-- Título da campanha. -->
                        <div class="mb-3">

                            <label
                                for="titulo"
                                class="form-label"
                            >
                                Título da campanha
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                id="titulo"
                                name="titulo"
                                maxlength="120"
                                required
                                value="<?= e($campanha['titulo_campanha'] ?? '') ?>"
                                placeholder="Ex.: Campanha de arrecadação de alimentos"
                            >

                        </div>

                        <!-- Descrição da campanha. -->
                        <div class="mb-3">

                            <label
                                for="descricao"
                                class="form-label"
                            >
                                Descrição
                            </label>

                            <textarea
                                class="form-control"
                                id="descricao"
                                name="descricao"
                                rows="4"
                                placeholder="Descreva o objetivo da campanha..."
                            ><?= e($campanha['descricao_campanha'] ?? '') ?></textarea>

                        </div>

                        <!-- Datas da campanha. -->
                        <div class="row">

                            <div class="col-md-6 mb-3">

                                <label
                                    for="dt_inicio"
                                    class="form-label"
                                >
                                    Data de início
                                </label>

                                <input
                                    type="date"
                                    class="form-control"
                                    id="dt_inicio"
                                    name="dt_inicio"
                                    required
                                    value="<?= e($campanha['dt_inicio'] ?? '') ?>"
                                >

                            </div>

                            <div class="col-md-6 mb-3">

                                <label
                                    for="dt_fim"
                                    class="form-label"
                                >
                                    Data de encerramento
                                </label>

                                <input
                                    type="date"
                                    class="form-control"
                                    id="dt_fim"
                                    name="dt_fim"
                                    value="<?= e($campanha['dt_fim'] ?? '') ?>"
                                >

                                <div class="form-text">
                                    Campo opcional.
                                </div>

                            </div>

                        </div>

                        <!-- Ponto de entrega. -->
                        <div class="mb-3">

                            <label
                                for="id_ponto"
                                class="form-label"
                            >
                                Ponto de entrega
                            </label>

                            <?php if ($ponto_atual !== null): ?>

                                <!-- Na edição, o ponto não pode ser alterado. -->
                                <p class="form-control-plaintext">
                                    <?= e($ponto_atual['nome_ponto']) ?>
                                </p>

                                <input
                                    type="hidden"
                                    name="id_ponto"
                                    value="<?= e((string) $ponto_atual['id_ponto']) ?>"
                                >

                            <?php elseif (!empty($pontos)): ?>

                                <!-- Na criação, permite escolher um ponto ativo. -->
                                <select
                                    class="form-select"
                                    id="id_ponto"
                                    name="id_ponto"
                                    required
                                >

                                    <option value="">
                                        Selecione um ponto de entrega
                                    </option>

                                    <?php foreach ($pontos as $ponto): ?>

                                        <option
                                            value="<?= e((string) $ponto['id_ponto']) ?>"
                                        >
                                            <?= e($ponto['nome_ponto']) ?>
                                            — <?= e($ponto['endereco_ponto']) ?>
                                        </option>

                                    <?php endforeach; ?>

                                </select>

                            <?php else: ?>

                                <?= aviso_vazio(
                                    'Cadastre um ponto de entrega no DoaTEC.sql.'
                                ) ?>

                            <?php endif; ?>

                        </div>

                        <!-- Horário de entrega. -->
                        <div class="mb-3">

                            <label
                                for="horario_entrega"
                                class="form-label"
                            >
                                Horário de entrega
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                id="horario_entrega"
                                name="horario_entrega"
                                maxlength="150"
                                required
                                value="<?= e($ponto_atual['horario_entrega'] ?? '') ?>"
                                placeholder="Ex.: Seg a sex, das 9h às 17h"
                            >

                        </div>

                        <!-- Instruções de entrega. -->
                        <div class="mb-4">

                            <label
                                for="instrucoes_entrega"
                                class="form-label"
                            >
                                Instruções de entrega
                            </label>

                            <textarea
                                class="form-control"
                                id="instrucoes_entrega"
                                name="instrucoes_entrega"
                                rows="3"
                                placeholder="Informações adicionais para os doadores..."
                            ><?= e($ponto_atual['instrucoes_entrega'] ?? '') ?></textarea>

                            <div class="form-text">
                                Campo opcional.
                            </div>

                        </div>

                        <!-- Botões do formulário. -->
                        <div class="d-flex flex-wrap gap-2">

                            <button
                                type="submit"
                                class="btn btn-primary"
                                <?= $sem_pontos ? 'disabled' : '' ?>
                            >
                                Salvar campanha
                            </button>

                            <?= botao_link(
                                'Cancelar',
                                'index.php',
                                'outline-primary'
                            ) ?>

                        </div>

                    </form>

                </div>
            </div>

        </div>

    </div>

</div>

<?php
// ------------------------------------------------------------
// 4. Carrega o rodapé
// ------------------------------------------------------------

require __DIR__ . '/../includes/footer.php';
?>
