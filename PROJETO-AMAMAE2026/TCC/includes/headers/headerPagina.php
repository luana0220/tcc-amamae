<?php
require '../config/conexao.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$usuario_id = $_SESSION['usuario_id'];

$sql = "SELECT u.email, u.tipo, p.nome, p.telefone, p.cidade, p.estado, p.foto_perfil, p.descricao, p.latitude, p.longitude
        FROM usuarios u
        LEFT JOIN perfis p ON u.id = p.usuario_id
        WHERE u.id = :usuario_id";
$stmt = $pdo->prepare($sql);
$stmt->execute(['usuario_id' => $usuario_id]);
$usuario = $stmt->fetch(PDO::FETCH_ASSOC);


?>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Amamae - Pesquisar</title>

    <link rel="stylesheet" href="../css/header.css">
    <link rel="icon" type="../image/x-icon" href="../image/heart.png">

</head>

<body>
    <header>

        <div class="navHeader">
            <div class="ladoEsquerdo">
                <a href="../feed.php">
                    <img src="../image/iconn.png" alt="Logo do site" id="icon">
                </a>
                <?php if ($paginaAtual === "feed"): ?>
                    <?php if ($usuario['tipo'] === 'mae'): ?>
                        <a class="navlink" href="paginas/instituicoesApoio.html">
                            Ver instituições de apoio
                        </a>
                    <?php elseif ($usuario['tipo'] === 'ong'): ?>
                        <a class="navlink" href="gerenciamentoONG/dashboard.php">
                            Dashboard
                        </a>
                    <?php endif; ?>
                <?php endif; ?>
            </div>

            <div class="perfil">
                <a href="paginas/usuario.php">
                    <img class="Usuario"
                        src="../<?= htmlspecialchars($usuario['foto_perfil'] ?? '/image/perfil.png') ?>"
                        alt="Foto do usuário">
                </a>
            </div>
        </div>
        <div class="icones">
            <div class="ladoPesquisa">
                <?php if ($paginaAtual !== "pesquisar"): ?>
                    <button class="botao">
                        <a href="pesquisar.php">
                            <img class="icone" src="../image/search.png" alt="icone pesquisar">

                        </a>
                    </button>
                <?php endif; ?>
            </div>
            <div class="ladoDireito">
                <?php if ($paginaAtual !== "notificacoes"): ?>
                    <button class="botao">

                        <a href="notificacoes.php">
                            <img class="icone" src="../image/notificacoes.png" alt="icone notificacoes">
                            <span id="badge-notificacoes" class="badge" style="display: none;">0</span>
                        </a>
                    </button>
                <?php endif; ?>
                <?php if ($paginaAtual !== "mensagens"): ?>
                    <button class="botao">
                        <a href="mensagens.php">
                            <img class="icone" src="../image/chat.png" alt="icone mensagem">
                        </a>
                    </button>
                <?php endif; ?>
                <?php if ($paginaAtual !== "configuracoes"): ?>
                    <button class="botao">
                        <a href="configuracoes.php">
                            <img class="icone" src="../image/settings.png" alt="icone configuracao">
                        </a>
                    </button>
                <?php endif; ?>
                <button class="botao" id="btn-mais">
                    <img class="icone" src="../image/mais.png" alt="icone mais" class="mais">
                </button>
            </div>
        </div>
    </header>
</body>
 <script src="../js/notificacoes-badge.js"></script>

</html>