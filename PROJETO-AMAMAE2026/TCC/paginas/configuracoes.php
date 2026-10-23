<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require '../config/conexao.php';
require_once '../includes/autenticarUsuario.php';
exigirLogin();// qualquer usuário logado
$paginaAtual = "configuracoes";
require '../includes/headers/headerPagina.php';

$email_usuario = $_SESSION['usuario_email'];
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <script src="../js/preferencias.js"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="../image/heart.png">
    <title>Amamãe - Configurações</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../css/base.css">
    <link href="../css/configuracoes.css" rel="stylesheet">
</head>

<body>
    <div class="conteudo">
        <div class="container">
            <h1>Configurações</h1>
        </div>
        <ul class="config-lista">
            <li>
                <a href="editar_perfil.php" class="link">
                    <i class="bi bi-person-circle icon" aria-hidden="true"></i>
                    Editar perfil
                </a>
            </li>
            <?php if ($_SESSION['usuario_tipo'] === 'doador'): ?>
                <li>
                    <a href="minhas_doacoes.php" class="link">
                        <i class="bi bi-gift icon" aria-hidden="true"></i>
                        Minhas doações
                    </a>
                </li>
            <?php endif; ?>
            <li>
                <a href="preferencias.php" class="link">
                    <i class="bi bi-sliders icon" aria-hidden="true"></i>
                    Preferências
                </a>
            </li>
            <li>
                <a href="suporte.php" class="link">
                    <i class="bi bi-question-circle icon" aria-hidden="true"></i>
                    Ajuda
                </a>
            </li>
        </ul>
    </div>
</body>

</html>