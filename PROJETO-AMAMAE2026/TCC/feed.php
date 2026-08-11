<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$paginaAtual = "feed";
require 'includes/headers/headerFeed.php';

require_once 'includes/autenticarUsuario.php';
exigirLogin();// qualquer usuário logado

$usuario_id = $_SESSION['usuario_id'];

$sql = "SELECT u.email, u.tipo, p.nome, p.telefone, p.cidade, p.estado, p.foto_perfil, p.descricao, p.latitude, p.longitude
        FROM usuarios u
        LEFT JOIN perfis p ON u.id = p.usuario_id
        WHERE u.id = :usuario_id";
$stmt = $pdo->prepare($sql);
$stmt->execute(['usuario_id' => $usuario_id]);
$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

//consulta que calcula a distância do usuário e do post, e ordena da menor para a maior
$sqlPosts = "SELECT
    post.*,
    p.nome,
    imagem.caminho_imagem,
    (
        6371 * ACOS(
            COS(RADIANS(?))
            * COS(RADIANS(post.latitude))
            * COS(RADIANS(post.longitude) - RADIANS(?))
            + SIN(RADIANS(?))
            * SIN(RADIANS(post.latitude))
        )
    ) AS distancia
FROM posts post
LEFT JOIN perfis p
    ON post.usuario_id = p.id
LEFT JOIN postagem_imagens imagem
    ON post.id = imagem.postagem_id
ORDER BY distancia ASC;";


$stmtPosts = $pdo->prepare($sqlPosts);
$stmtPosts->execute([$usuario['latitude'], $usuario['longitude'], $usuario['latitude']]);
$posts = $stmtPosts->fetchAll(PDO::FETCH_ASSOC);

$sqlCat = "SELECT * FROM categorias_doacoes";
$categorias = $pdo->query($sqlCat)->fetchAll(PDO::FETCH_ASSOC);

if (!$usuario) {
    echo "Usuário não encontrado.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="css/feed.css">
    <link rel="stylesheet" href="css/novaPostagem.css">
    <link rel="stylesheet" href="css responsivo/feed_responsivo.css">
    <link rel="stylesheet" href="css/formularios_Doacao.css">
    <link rel="stylesheet" href="css/postagens.css">
    <link rel="stylesheet" href="css/postagens_carrossel.css">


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
<script>
    const posts = <?= json_encode($posts) ?>;
</script>

<body>
    <div class="container">



        <?php //include 'includes/formulario_Postagem.php'; ?>
        <?php //include 'includes/formulario_Ong.php'; ?>
        <?php //include 'includes/formulario_Doador.php'; ?>
        <?php //include 'includes/formulario_Mae.php'; ?>


        <!-- <?php if ($usuario['tipo'] === 'mae'): ?>
        <button class="btn btnSolicitacao" onclick="abrirFormulario('form-mae')">oi</button>
    <?php endif; ?>

    <?php if ($usuario['tipo'] === 'ong'): ?>
        <button class="btn btnSolicitacao" onclick="abrirFormulario('form-ong')">oi</button>
    <?php endif; ?>
    <?php if ($usuario['tipo'] === 'doador'): ?>
        <button class="btn btnSolicitacao" onclick="abrirFormulario('form-doador')">oi</button>
    <?php endif; ?>-->


        <div class="feed-container">
            <div class="barra-esquerda">
                <aside class="filtro">
                    <h3>Filtrar por Categoria</h3>
                    <div class="categoria-opcoes">
                        <label class="filtro-option">
                            <input type="radio" name="categoria" value="todas" checked
                                onchange="filtrarPorCategoria(this.value)">
                            <span>Todas as Categorias</span>
                        </label>
                        <?php foreach ($categorias as $categoria): ?>

                            <label class="filtro-option">
                                <input type="radio" name="categoria" value="<?= $categoria['id'] ?>"
                                    onchange="filtrarPorCategoria(this.value)">
                                <span><?= htmlspecialchars($categoria['nome']) ?></span>
                            </label>

                        <?php endforeach; ?>
                    </div>
                </aside>

            </div>
            <main id="feed">
            </main>
            <div class="barra-direita">
                <div id="perfisProximos">
                    <h3>Perfis próximos</h3>
                </div>
            </div>

            <div class="sidebar escondida" id="sidebar">
                <div class="sidebar-header">
                    <h3>Mais Opções</h3>
                    <button class="sidebar-close" id="sidebar-close">&times;</button>
                </div>
                <ul class="sidebar-menu">
                    <?php if ($usuario['tipo'] !== 'mae'): ?>
                        <li><button class="novaPostagem-btn" onclick="openNovaPostagem()">Nova Postagem de Doação</button>
                        </li>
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

        </div>
        <div id="sentinela"></div>
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
        <script>
            $.ajax({
                url: "paginas/perfis_proximos.php",
                method: "GET",
                success: function (data) {
                    $("#perfisProximos").html(data);
                }
            });
        </script>
        <script>
            const usuarioLogadoId = <?= json_encode($usuario_id) ?>;
            const usuarioTipo = <?= json_encode($usuario['tipo']) ?>;
        </script>

        <script src="js/feed.js"></script>
        <script src="js/feed_interacoes.js"></script>
        <script src="js/feed_sidebarEnotificacoes.js"></script>
        <script src="js/carrossel.js"></script>
        <script>
            window.addEventListener("DOMContentLoaded", () => {
                gerarPosts(posts);
            });
            window.addEventListener('DOMContentLoaded', function () {
                const urlParams = new URLSearchParams(window.location.search);
                if (urlParams.get('abrir_postagem') === 'true') {
                    window.history.replaceState({}, document.title, window.location.pathname);
                    openNovaPostagem();
                }
            });
        </script>
    </div>
</body>

</html>