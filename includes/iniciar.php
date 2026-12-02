<?php
// Toda página e todo processar_*.php começam com require deste arquivo (Arthur).
// Carrega o config, a sessão, a conexão e as funções de todas as pastas, então ninguém precisa de outro require.

if (!file_exists(__DIR__ . '/../config.php')) {
    exit('Copie config.exemplo.php para config.php e coloque a senha do seu MySQL.');
}
require_once __DIR__ . '/../config.php';

date_default_timezone_set('America/Sao_Paulo');
if (session_status() === PHP_SESSION_NONE) {
    // cookie da sessão fora do alcance do JavaScript e não enviado por outros sites
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
    session_start();
}

// Como o conecta.php da aula, mas só conecta quando alguém chama db().
function db()
{
    static $con = null;
    if ($con === null) {
        mysqli_report(MYSQLI_REPORT_OFF);   // desligado só aqui, para o if($con) funcionar
        $con = @mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        if (!$con) {
            exit('Não foi possível conectar ao banco de dados. Ligue o MySQL no XAMPP e importe database/DoaTEC.sql.');
        }
        // daqui em diante qualquer erro do banco é fatal, por isso o PHP valida tudo antes de gravar
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        mysqli_set_charset($con, 'utf8mb4');
    }
    return $con;
}

require_once __DIR__ . '/seguranca.php';
require_once __DIR__ . '/componentes.php';

foreach (['usuarios', 'admin', 'doador', 'organizador'] as $pasta) {
    require_once __DIR__ . '/../' . $pasta . '/repository.php';
    require_once __DIR__ . '/../' . $pasta . '/funcoes.php';
}

recarregar_usuario();
