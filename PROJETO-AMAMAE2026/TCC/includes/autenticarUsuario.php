<?php
//página para exigir o login do usuário em todas as páginas e controlar acessos de acordo com cada tipo  de usuário
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
//verifica se está logado
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_logado'] !== true) {
    echo "<div class='alert alert-danger erros'><ul><li><p style='color:red; text-align:center;'>Você ainda não fez login.</p></li></ul></div>";
    header('Location: ../login.php');
    exit();
}

function exigirLogin(?array $tiposPermitidos = null): void
{
    if (!isset($_SESSION['usuario_id'])) {
        header('Location: ../login.php');
        exit;
    }

    if ($tiposPermitidos !== null) {
        $tipoAtual = $_SESSION['usuario_tipo'] ?? null;
        if (!in_array($tipoAtual, $tiposPermitidos, true)) {
            http_response_code(403);
            die('Você não tem permissão para acessar esta página.');
        }
    }
}
?>