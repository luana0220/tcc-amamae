<?php
session_start();

if (!isset($_SESSION['usuario_logado']) || $_SESSION['usuario_logado'] !== true) {
    header("Location: ../login.php");
    exit;
}

$email_usuario = $_SESSION['usuario_email'];
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="image/heart.png">
    <title>Amamãe - Configurações</title>
    <link href="../css/configuracoes.css" rel="stylesheet">
    <script src="js/preferencias.js"></script>
</head>

<body>
        <div class="navbar">
            <a href="../feed.php">
            <img src="../image/Logo.png" alt="Logo do site" class="Logo">
            </a>
        </div>
    <div class="barra-esquerda">
        <ul class="menu-lista">
            <li><strong>
                    <a href="../feed.php">
                        <img src="../image/homeWhite.png" style="color: white;" alt="Página Inicial" class="menu-icon">
                        Página Inicial
                    </a>
            </li></strong>
            <li><strong>
                    <a href="explorar.php">
                        <img src="../image/lupa.png" style="height: 30px; width: 30px;" alt="Explorar" class="menu-icon">
                        Explorar
                    </a>
            </li></strong>
            <li><strong>
                    <a href="notificacoes.php">
                        <img src="../image/notificacoes.png" alt="Notificações" class="menu-icon">
                        Notificações
                    </a>
            </li></strong>
            <li><strong>
                    <a href="mensagens.php">
                        <img src="image/mensagens.png" alt="Mensagens" class="menu-icon">
                        Mensagens
                    </a>
            </li></strong>
        </ul>
    </div>
    <div class="conteudo">
        <div class="container">
            <h1>Configurações</h1>
        </div>
        <ul class="config-lista">
            <li><strong>
                    <a href="editar_perfil.php" class="link">
                        <img src="../image/editarPerfil.png" alt="Editar Perfil" class="icon">
                        Editar perfil
                    </a>
            </li></strong>
            <?php if ($_SESSION['usuario_tipo'] === 'doador'): ?>
            <li><strong>
                <a href="minhas_doacoes.php" class="link">
                    <img src="../image/doacoes.png" alt="Minhas Doações" class="icon">
                    Minhas doações
                </a>
            </li></strong>
            <?php endif; ?>
            <li><strong>
                    <a href="preferencias.php" class="link">
                        <img src="../image/preferencias.png" alt="Preferências" class="icon">
                        Preferências
                    </a>
            </li></strong>
            <li><strong>
                    <a href="suporte.php" class="link">
                        <img src="../image/ajuda.png" alt="Ajuda" class="icon">
                        Ajuda
                    </a>
            </li>
        </ul>
    </div>
</body>

</html>