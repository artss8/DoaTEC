<?php
// Funções de segurança e de sessão usadas em todas as páginas (Arthur).
// Carregado pelo iniciar.php.

// Escapa o texto antes de imprimir na tela (prevenção de XSS).
function e($texto)
{
    return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
}

// SHA-256 com o login (e-mail) como salt.
// No SQL o equivalente é SHA2(CONCAT('email@exemplo.com', 'senha'), 256), usado no admin do DoaTEC.sql.
function senha_hash($email, $senha)
{
    return hash('sha256', strtolower(trim($email)) . $senha);
}

// Guarda na sessão só o necessário. Trocar o id da sessão evita sequestro de sessão.
function entrar(array $usuario)
{
    session_regenerate_id(true);
    $_SESSION['usuario'] = [
        'id_usuario'     => (int) $usuario['id_usuario'],
        'nome_usuario'   => $usuario['nome_usuario'],
        'perfil_usuario' => $usuario['perfil_usuario'],
    ];
}

// Apaga os dados e troca o id. A sessão continua aberta, então mensagem() funciona logo depois.
function sair()
{
    $_SESSION = [];
    session_regenerate_id(true);
}

function usuario_logado()
{
    return $_SESSION['usuario'] ?? null;
}

function usuario_id()
{
    return isset($_SESSION['usuario']) ? (int) $_SESSION['usuario']['id_usuario'] : null;
}

// O admin pode mudar o perfil de alguém a qualquer hora (perfis.php), então a cada página o perfil
// da sessão é lido de novo do banco. Quem foi rebaixado perde o acesso na hora.
function recarregar_usuario()
{
    if (!isset($_SESSION['usuario'])) {
        return;
    }
    $usuario = repo_usuario_por_id(usuario_id());
    if ($usuario === null) {
        $_SESSION = [];
        return;
    }
    $_SESSION['usuario']['nome_usuario']   = $usuario['nome_usuario'];
    $_SESSION['usuario']['perfil_usuario'] = $usuario['perfil_usuario'];
}

// Ex.: exigir_perfil('ORGANIZADOR', 'ADMIN'); logo depois do require do iniciar.php.
function exigir_perfil(...$perfis)
{
    $usuario = usuario_logado();

    if ($usuario === null) {
        mensagem('Entre para continuar.', 'warning');
        ir_para('usuarios/login.php');
    }

    if (!in_array($usuario['perfil_usuario'], $perfis, true)) {
        http_response_code(403);
        $titulo_pagina = 'Acesso negado';
        require __DIR__ . '/header.php';
        echo '<div class="alert alert-danger">Você não tem permissão para acessar esta página.</div>';
        echo botao_link('Voltar ao início', 'index.php');
        require __DIR__ . '/footer.php';
        exit;
    }
}

// Aviso para a próxima página. Tipos: success, danger, warning, info.
function mensagem($texto, $tipo = 'success')
{
    $_SESSION['mensagens'][] = ['texto' => $texto, 'tipo' => $tipo];
}

function mostrar_mensagens()
{
    foreach ($_SESSION['mensagens'] ?? [] as $m) {
        echo '<div class="alert alert-' . e($m['tipo']) . ' alert-dismissible fade show" role="alert">'
            . e($m['texto'])
            . '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>'
            . '</div>';
    }
    unset($_SESSION['mensagens']);
}

// Se o campo não veio, veio como lista (ex.: email[] mandado pelo DevTools) ou com texto
// quebrado (fora do UTF-8, que o banco recusaria), devolve ''.
function post_texto($campo)
{
    if (isset($_POST[$campo]) && is_string($_POST[$campo]) && mb_check_encoding($_POST[$campo], 'UTF-8')) {
        return $_POST[$campo];
    }
    return '';
}

// Inteiro entre $min e $max vindo do formulário (só dígitos: "-1" e "2.5" não passam, "05" vale 5).
// Devolve o número ou false.
function inteiro_entre($texto, $min, $max)
{
    $texto = trim((string) $texto);
    if (!ctype_digit($texto)) {
        return false;
    }
    $n = (int) $texto;
    return ($n >= $min && $n <= $max) ? $n : false;
}

// Caminho sempre a partir da raiz do projeto: ir_para('index.php');
function ir_para($caminho)
{
    header('Location: ' . BASE_URL . '/' . ltrim($caminho, '/'));
    exit;
}
