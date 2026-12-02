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
 * 3) PASSO A PASSO (o que fazer, exatamente, nesta ordem)
 *    Ordem da pasta (Riva): 1 DoaTEC.sql > 2 repository.php > 3 funcoes.php
 *    > 4 processar_admin.php > 5 campanha.php > 6 itens.php > 7 secao_painel.php
 *    Marque [x] em cada passo quando terminar.
 *    Este arquivo é o passo 7 (o último). Modelo pronto: doador/secao_painel.php.
 *
 *    [ ] 1. Primeira linha: if (!defined('BASE_URL')) { exit; }
 *    [ ] 2. $ordem = $_GET['ordem'] ?? 'inicio';
 *           $lista = listar_campanhas($ordem);
 *           (o listar_campanhas já recusa valor fora da lista branca)
 *    [ ] 3. Cabeçalho da tabela: link_ordenar('Título', 'titulo', $ordem),
 *           link_ordenar('Período', 'inicio', $ordem),
 *           link_ordenar('Situação', 'status', $ordem) e "Ações".
 *    [ ] 4. foreach ($lista as $linha): título com e(); período com
 *           date('d/m/Y', strtotime($linha['dt_inicio'])) e o fim (ou
 *           "sem data de fim"); badge_status($linha['status_campanha']).
 *    [ ] 5. Ações: Editar e Itens e metas sempre; botao_acao 'Pausar'
 *           (status PAUSADA) se está ATIVA, 'Reabrir' (status ATIVA) se
 *           está PAUSADA, nenhum se está ENCERRADA.
 *    [ ] 6. Teste: clique nos 3 títulos e veja a ordem mudar; Pausar ->
 *           o painel mostra "Campanha pausada" e o doador não consegue
 *           doar; Reabrir -> volta ao normal.
 *    [ ] 7. Print para o manual. Depois: brModelo e relatório (avise no
 *           relatório que os pontos de entrega entram pelo DoaTEC.sql).
 *
 *    Pronto quando: a tabela ordena pelos 3 campos e os botões funcionam.
 */
/*
 * DoaTEC — admin/secao_painel.php
 * Dono: Pessoa 2 (Riva)
 *
 * Seção administrativa incluída pelo painel principal.
 * Exibe campanhas e permite gerenciar suas informações.
 */

// ------------------------------------------------------------
// 1. Impede o acesso direto pela URL
// ------------------------------------------------------------

if (!defined('BASE_URL')) {
    exit;
}

// ------------------------------------------------------------
// 2. Recupera a ordenação e lista as campanhas
// ------------------------------------------------------------

$ordem = $_GET['ordem'] ?? 'inicio';

$lista = listar_campanhas($ordem);

?>

<section class="secao">

    <!-- Cabeçalho da seção -->
    <div class="mb-4">

        <p class="rotulo">
            ADMINISTRAÇÃO
        </p>

        <h2 class="titulo-secao">
            Campanhas
        </h2>

        <p class="text-secondary">
            Gerencie as campanhas, suas metas e o estado da arrecadação.
        </p>

    </div>

    <!-- Card com a tabela de campanhas -->
    <div class="card shadow-sm">

        <div class="card-body p-4">

            <?php if (empty($lista)): ?>

                <?= aviso_vazio('Nenhuma campanha cadastrada.') ?>

            <?php else: ?>

                <div class="table-responsive">

                    <table class="table table-hover align-middle">

                        <thead>

                            <tr>

                                <th scope="col">
                                    <?= link_ordenar(
                                        'Título',
                                        'titulo',
                                        $ordem
                                    ) ?>
                                </th>

                                <th scope="col">
                                    <?= link_ordenar(
                                        'Período',
                                        'inicio',
                                        $ordem
                                    ) ?>
                                </th>

                                <th scope="col">
                                    <?= link_ordenar(
                                        'Situação',
                                        'status',
                                        $ordem
                                    ) ?>
                                </th>

                                <th scope="col" class="text-end">
                                    Ações
                                </th>

                            </tr>

                        </thead>

                        <tbody>

                            <?php foreach ($lista as $linha): ?>

                                <?php
                                // Formata a data de início.
                                $data_inicio = date(
                                    'd/m/Y',
                                    strtotime($linha['dt_inicio'])
                                );

                                // Formata a data de fim, quando existir.
                                $data_fim = !empty($linha['dt_fim'])
                                    ? date(
                                        'd/m/Y',
                                        strtotime($linha['dt_fim'])
                                    )
                                    : 'Sem data de fim';
                                ?>

                                <tr>

                                    <!-- Título da campanha -->
                                    <td>
                                        <strong>
                                            <?= e($linha['titulo_campanha']) ?>
                                        </strong>
                                    </td>

                                    <!-- Período da campanha -->
                                    <td>
                                        <?= e($data_inicio) ?>
                                        <span class="text-secondary"> até </span>
                                        <?= e($data_fim) ?>
                                    </td>

                                    <!-- Situação da campanha -->
                                    <td>
                                        <?= badge_status(
                                            $linha['status_campanha']
                                        ) ?>
                                    </td>

                                    <!-- Ações disponíveis -->
                                    <td class="text-end">

                                        <div class="d-flex flex-wrap justify-content-end gap-2">

                                            <!-- Editar campanha -->
                                            <?= botao_link(
                                                'Editar',
                                                'admin/campanha.php?id=' .
                                                (int) $linha['id_campanha'],
                                                'outline-primary'
                                            ) ?>

                                            <!-- Gerenciar itens e metas -->
                                            <?= botao_link(
                                                'Itens e metas',
                                                'admin/itens.php?id_campanha=' .
                                                (int) $linha['id_campanha'],
                                                'outline-primary'
                                            ) ?>

                                            <!-- Pausar ou reabrir arrecadação -->
                                            <?php if (
                                                $linha['status_campanha'] === 'ATIVA'
                                            ): ?>

                                                <?= botao_acao(
                                                    'Pausar',
                                                    'admin/processar_admin.php',
                                                    [
                                                        'acao' => 'status',
                                                        'id_campanha' => (int) $linha['id_campanha'],
                                                        'status' => 'PAUSADA'
                                                    ],
                                                    'outline-primary'
                                                ) ?>

                                            <?php elseif (
                                                $linha['status_campanha'] === 'PAUSADA'
                                            ): ?>

                                                <?= botao_acao(
                                                    'Reabrir',
                                                    'admin/processar_admin.php',
                                                    [
                                                        'acao' => 'status',
                                                        'id_campanha' => (int) $linha['id_campanha'],
                                                        'status' => 'ATIVA'
                                                    ],
                                                    'outline-primary'
                                                ) ?>

                                            <?php endif; ?>

                                        </div>

                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

            <?php endif; ?>

        </div>

    </div>

</section>
