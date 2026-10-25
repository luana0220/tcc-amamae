<?php
require_once __DIR__ . '/../includes/csrf.php';

require_once "../includes/autenticarUsuario.php";
exigirLogin();
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <?= csrf_meta() ?>
    <meta charset="UTF-8">
    <script src="../js/preferencias.js"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Amamae - Notificações</title>
    <link rel="icon" type="image/x-icon" href="../image/heart.png">
    <link rel="stylesheet" href="../css/base.css">
    <link rel="stylesheet" href="../css/notificacoes.css">
    <link rel="stylesheet" href="../css/header.css">
</head>

<body>
    <?php
    $paginaAtual = 'notificacoes';
    require __DIR__ . '/../includes/headers/headerPagina.php';
    ?>
    <div class="main-container">
         <a href="../feed.php" class="btn-voltar" title="Voltar feed"><span class="btn-voltar__icone" aria-hidden="true">←</span> Voltar para o feed</a>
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
    <!-- <script src="../js/preferencias.js"></script> -->
    <script>
        const fontSizeSelect = document.getElementById("fontSize");
        const themeSelect = document.getElementById("theme");

        fontSizeSelect.addEventListener("change", () => {
            localStorage.setItem("fontSize", fontSizeSelect.value);
            aplicarPreferencias();
        });

        themeSelect.addEventListener("change", () => {
            localStorage.setItem("theme", themeSelect.value);
            aplicarPreferencias();
        });

        window.addEventListener("DOMContentLoaded", () => {
            if (localStorage.getItem("fontSize")) {
                fontSizeSelect.value = localStorage.getItem("fontSize");
            }
            if (localStorage.getItem("theme")) {
                themeSelect.value = localStorage.getItem("theme");
            }
            aplicarPreferencias();
        });
    </script>
</body>

</html>