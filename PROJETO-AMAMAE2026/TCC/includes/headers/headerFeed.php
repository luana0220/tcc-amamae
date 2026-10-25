<?php
if(session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../config/conexao.php';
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
    <script src="js/preferencias.js"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Amamae - Feed</title>
    <link rel="stylesheet" href="css/header.css">
    <link rel="icon" type="image/x-icon" href="image/heart.png">

</head>

<body>
    <header>

        <div class="navHeader">
            <div class="ladoEsquerdo">
                <img src="image/iconn.png" alt="Logo do site" id="icon">

                <?php if ($usuario['tipo'] === 'mae'): ?>
                    <a class="navlink" href="paginas/instituicoesApoio.php">
                        Ver instituições de apoio
                    </a>
                <?php elseif ($usuario['tipo'] === 'ong'): ?>
                    <a class="navlink" href="paginas/dashboard.php">
                        Dashboard
                    </a>
                <?php endif; ?>

            </div>

            <div class="perfil">
                <a href="paginas/usuario.php">
                    <img class="Usuario" src="<?= htmlspecialchars($usuario['foto_perfil'] ?? 'image/semPerfil.png') ?>"
                        alt="Foto do usuário">
                </a>
            </div>
        </div>
        <div class="icones">
            <div class="ladoPesquisa">
                <button class="botao">
                    <a href="paginas/pesquisar.php">
                        <img class="icone" src="image/search.png" alt="icone pesquisar">
                        
                    </a>
                </button>
            </div>
            <div class="ladoDireito">
            <button class="botao">
                <a href="paginas/notificacoes.php">
                    <img class="icone" src="image/notificacoes.png" alt="icone notificacoes">
                    <span id="badge-notificacoes" class="badge" style="display: none;">0</span>
                </a>
            </button>
            <button class="botao">
                <a href="paginas/mensagens.php">
                    <img class="icone" src="image/chat.png" alt="icone mensagem">
                </a>
            </button>
            <button class="botao">
                <a href="paginas/configuracoes.php">
                    <img class="icone" src="image/settings.png" alt="icone configuracao">
                </a>
            </button>
            <button class="botao" id="btn-mais">
                <img class="icone" src="image/mais.png" alt="icone mais" class="mais">
            </button>
            </div>
        </div>
    </header>
</body>
 <script src="js/badgeNotificacoes.js"></script>

</html>