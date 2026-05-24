<?php
session_start();
require 'config/conexao.php';

if (!isset($_SESSION['usuario_logado']) || $_SESSION['usuario_logado'] !== true) {
    header('Location: login.php');
    exit;
}

$usuario_id = $_SESSION['usuario_id'];

$sql = "SELECT u.email, u.tipo, p.nome, p.telefone, p.cidade, p.estado, p.foto_perfil, p.descricao
        FROM usuarios u
        LEFT JOIN perfis p ON u.id = p.usuario_id
        WHERE u.id = :usuario_id";
$stmt = $pdo->prepare($sql);
$stmt->execute(['usuario_id' => $usuario_id]);
$usuario = $stmt->fetch(PDO::FETCH_ASSOC);



if (!$usuario) {
    echo "Usuário não encontrado.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Amamae - Feed</title>
    <link rel="stylesheet" href="css/feed.css">
    <link rel="stylesheet" href="css/novaPostagem.css">
    <link rel="stylesheet" href="css responsivo/feed_responsivo.css">
    <link rel="stylesheet" href="css/formularios_Doacao.css">
    <link rel="stylesheet" href="css/postagens.css">
    <link rel="stylesheet" href="css/postagens_carrossel.css">
    <link rel="icon" type="image/x-icon" href="image/heart.png">
    <script src="js/preferencias.js"></script>
    <?php
    if (isset($_GET['status'])) {
        if ($_GET['status'] === 'success') {
            echo "<script>alert('Solicitação enviada com sucesso!');</script>";
        } else if ($_GET['status'] === 'error') {
            $erro = $_GET['message'] ?? 'Erro desconhecido';
            echo "<script>alert('Erro: $erro');</script>";
        }
    }
    ?>
</head>

<body>
    <div class="navbar">
        <img src="image/Logo.png" alt="Logo do site" class="Logo">
        <a href="paginas/usuario.php" class="perfil-link">
            <img class="Usuario" src="<?= htmlspecialchars($usuario['foto_perfil'] ?? 'image/perfil.png') ?>"
                alt="Foto do usuário" />
        </a>
    </div>
    <div class="container">
        <div class="icones">
            <button class="button">
                <a href="paginas/pesquisar.php">
                    <img src="image/lupa.png" alt="icone pesquisar">
                </a>
            </button>
            <button class="button">
                <a href="paginas/notificacoes.php">
                    <img src="image/notificacoes.png" alt="icone notificacoes">
                    <span id="badge-notificacoes" class="badge" style="display: none;">0</span>
                </a>
            </button>
            <button class="button">
                <a href="paginas/mensagens.php">
                    <img src="image/mensagem.png" alt="icone mensagem">
                </a>
            </button>
            <button class="button">
                <a href="paginas/configuracoes.php">
                    <img src="image/configuracao.png" alt="icone configuracao">
                </a>
            </button>
            <button class="button" id="btn-mais">
                <img src="image/mais.png" alt="icone mais" class="mais">
            </button>
        </div>
    </div>
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <h3>Mais Opções</h3>
            <button class="sidebar-close" id="sidebar-close">&times;</button>
        </div>
        <ul class="sidebar-menu">
            <?php if ($usuario['tipo'] !== 'mae'): ?>
                <li><button class="novaPostagem-btn" onclick="openNovaPostagem()">Nova Postagem de Doação</button></li>
            <?php endif; ?>
            <strong>
                <li class="logout"><strong>
                        <a href="actions/logins/logout.php" class="link">
                            <img src="image/sair.png" alt="Sair" class="icon">
                            Sair
                        </a>
                </li>
            </strong>
        </ul>

    </div>

    <div class="barra-esquerda"></div>
    <div class="barra-direita"></div>

    <?php include 'includes/formulario_Postagem.php'; ?>
    <?php include 'includes/formulario_Ong.php'; ?>
    <?php include 'includes/formulario_Doador.php'; ?>
    <?php include 'includes/formulario_Mae.php'; ?>


    <?php if ($usuario['tipo'] === 'mae'): ?>
        <button class="btn btnSolicitacao" onclick="abrirFormulario('form-mae')">oi</button>
    <?php endif; ?>

    <?php if ($usuario['tipo'] === 'ong'): ?>
        <button class="btn btnSolicitacao" onclick="abrirFormulario('form-ong')">oi</button>
    <?php endif; ?>
    <?php if ($usuario['tipo'] === 'doador'): ?>
        <button class="btn btnSolicitacao" onclick="abrirFormulario('form-doador')">oi</button>
    <?php endif; ?>


    <div class="feed-container">
        <aside class="filtro-lateral">
            <h3>Filtrar por Categoria</h3>
            <div class="categoria-opcoes">
                <label class="filtro-option">
                    <input type="radio" name="categoria" value="todas" checked
                        onchange="filtrarPorCategoria(this.value)">
                    <span>Todas as Categorias</span>
                </label>
                <label class="filtro-option">
                    <input type="radio" name="categoria" value="alimentos" onchange="filtrarPorCategoria(this.value)">
                    <span>Alimentos</span>
                </label>
                <label class="filtro-option">
                    <input type="radio" name="categoria" value="roupas" onchange="filtrarPorCategoria(this.value)">
                    <span>Roupas</span>
                </label>
                <label class="filtro-option">
                    <input type="radio" name="categoria" value="brinquedos" onchange="filtrarPorCategoria(this.value)">
                    <span>Brinquedos</span>
                </label>
                <label class="filtro-option">
                    <input type="radio" name="categoria" value="higiene" onchange="filtrarPorCategoria(this.value)">
                    <span>Itens de Higiene</span>
                </label>
                <label class="filtro-option">
                    <input type="radio" name="categoria" value="eletronicos" onchange="filtrarPorCategoria(this.value)">
                    <span>Eletrônicos</span>
                </label>
                <label class="filtro-option">
                    <input type="radio" name="categoria" value="moveis" onchange="filtrarPorCategoria(this.value)">
                    <span>Móveis</span>
                </label>
                <label class="filtro-option">
                    <input type="radio" name="categoria" value="utensilios" onchange="filtrarPorCategoria(this.value)">
                    <span>Utensílios Domésticos</span>
                </label>
                <label class="filtro-option">
                    <input type="radio" name="categoria" value="outros" onchange="filtrarPorCategoria(this.value)">
                    <span>Outros</span>
                </label>
            </div>
        </aside>

        <main id="feed"></main>
    </div>
    <div id="sentinela"></div>

    <script>
        const usuarioLogadoId = <?= json_encode($usuario_id) ?>;
        const usuarioTipo = <?= json_encode($usuario['tipo']) ?>;
    </script>

    <script src="js/feed.js"></script>
    <script src="js/feed_interacoes.js"></script>
    <script src="js/feed_sidebarEnotificacoes.js"></script>
    <script src="js/carrossel.js"></script>
    <script>
        window.addEventListener('DOMContentLoaded', function () {
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.get('abrir_postagem') === 'true') {
                window.history.replaceState({}, document.title, window.location.pathname);
                openNovaPostagem();
            }
        });
    </script>
</body>

</html>