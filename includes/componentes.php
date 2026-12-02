<?php
// Pedaços de HTML que se repetem nas páginas (Arthur). Cada função devolve o HTML,
// e a página imprime com echo, por exemplo: echo botao_link('Quero doar', 'doador/doar.php');

// $url a partir da raiz do projeto: 'admin/itens.php?id_campanha=3'
function botao_link($texto, $url, $cor = 'primary')
{
    return '<a class="btn btn-' . e($cor) . '" href="' . e(BASE_URL . '/' . ltrim($url, '/')) . '">'
        . e($texto) . '</a>';
}

// Botão que envia um POST com campos escondidos. Com $confirmar, o app.js pergunta antes de enviar.
function botao_acao($texto, $url, $campos = [], $cor = 'danger', $confirmar = '')
{
    $html = '<form method="post" class="d-inline" action="' . e(BASE_URL . '/' . ltrim($url, '/')) . '"';
    if ($confirmar !== '') {
        $html .= ' data-confirmar="' . e($confirmar) . '"';
    }
    $html .= '>';
    foreach ($campos as $nome => $valor) {
        $html .= '<input type="hidden" name="' . e($nome) . '" value="' . e($valor) . '">';
    }
    return $html . '<button type="submit" class="btn btn-sm btn-' . e($cor) . '">' . e($texto) . '</button></form>';
}

function imagem_campanha($arquivo)
{
    if (empty($arquivo)) {
        return '<div class="img-campanha img-campanha-vazia">Sem imagem</div>';
    }
    return '<img class="img-campanha" src="' . e(UPLOAD_URL . rawurlencode(basename($arquivo))) . '" alt="Imagem da campanha">';
}

// "PENDENTE" vira "Pendente" com a cor da classe .status-pendente do style.css.
function badge_status($status)
{
    return '<span class="badge status-' . e(strtolower($status)) . '">' . e(ucfirst(strtolower($status))) . '</span>';
}

// Recebido em relação à meta, no máximo 100%. $fina = barra fina, sem o número.
function barra_progresso($recebido, $meta, $fina = false)
{
    $pct = $meta > 0 ? (int) min(100, round($recebido / $meta * 100)) : 0;
    $classe = $fina ? 'progress progress-fina' : 'progress';
    $texto = $fina ? '' : $pct . '%';
    return '<div class="' . $classe . '" role="progressbar" aria-valuenow="' . $pct . '" aria-valuemin="0" aria-valuemax="100">'
        . '<div class="progress-bar" style="width: ' . $pct . '%">' . $texto . '</div></div>';
}

// O banco guarda DECIMAL ("84.000"), mas toda quantidade é inteira: mostra "84".
function numero($valor)
{
    return number_format((float) $valor, 0, ',', '.');
}

function aviso_vazio($texto)
{
    return '<div class="alert alert-light border text-center">' . e($texto) . '</div>';
}

// Título de coluna ordenável. Mantém os outros parâmetros da URL (ex.: id_campanha).
function link_ordenar($texto, $ordem, $ordem_atual)
{
    $params = $_GET;
    $params['ordem'] = $ordem;
    $classe = $ordem === $ordem_atual ? 'fw-bold text-decoration-underline' : 'text-decoration-none';
    return '<a class="' . $classe . '" href="?' . e(http_build_query($params)) . '">' . e($texto) . '</a>';
}
