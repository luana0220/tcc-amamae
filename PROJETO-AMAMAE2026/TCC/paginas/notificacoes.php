<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../config/conexao.php';

require_once '../includes/autenticarUsuario.php';
exigirLogin();// qualquer usuário logado
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Amamae - Notificações</title>
    <link rel="icon" type="image/x-icon" href="i../mage/heart.png">
    <link rel="stylesheet" href="../css/base.css">
    <link rel="stylesheet" href="../css/notificacoes.css">
</head>

<body>
    <div class="navbar">
        <a href="../feed.php">
        <img src="../image/iconn.png" alt="Logo do site" class="Logo">
        </a>
    </div>
    <div class="main-container">
        <div class="container">
            <h1>Notificações</h1>
        </div>
        <div class="lista-container">
            <ul class="notificacoes-lista">
                <li class="loading">Carregando notificações</li>
            </ul>
        </div>
    </div>
    <div class="barra-esquerda"></div>
    <div class="barra-direita"></div>
    <script src="../js/notificacoes.js"></script>
</body>
</html>