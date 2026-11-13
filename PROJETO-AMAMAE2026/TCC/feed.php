<?php
require_once __DIR__ . '/includes/csrf.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$paginaAtual = "feed";
$_SESSION['estaNoFeed'] = true;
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

//regular o tipo de post que cada usuário vê: mãe vê post de oferta da ONG. ONG vê post de doação de doador. Doaodr vê post de solicitação da ong
switch ($usuario['tipo']) {
    case 'mae':
        $tipoPost = 'ong';
        $subtipoPost = 'oferta';
        break;
    case 'doador':
        $tipoPost = 'ong';
        $subtipoPost = 'necessidade';
        break;
    case 'ong':
        $tipoPost = 'doador';
        $subtipoPost = 'oferta';
        break;
}

//consulta que calcula a distância do usuário e do post, e ordena de acordo com os posts destinados a cada tipo de usuario e de menor diatncia
$sqlPosts = "
    SELECT
        post.*,
        p.nome,

        (
            SELECT pi.caminho_imagem
            FROM postagem_imagens pi
            WHERE pi.postagem_id = post.id
            ORDER BY pi.ordem ASC
            LIMIT 1
        ) AS caminho_imagem,

        (
        SELECT GROUP_CONCAT(
            pi.caminho_imagem
            ORDER BY pi.ordem ASC
            SEPARATOR '|||'
        )
        FROM postagem_imagens pi
        WHERE pi.postagem_id = post.id
) AS imagens,

        (
            6371 * ACOS(
                LEAST(
                    1,
                    GREATEST(
                        -1,
                        COS(RADIANS(?))
                        * COS(RADIANS(post.latitude))
                        * COS(
                            RADIANS(post.longitude) - RADIANS(?)
                        )
                        + SIN(RADIANS(?))
                        * SIN(RADIANS(post.latitude))
                    )
                )
            )
        ) AS distancia

    FROM posts post

    LEFT JOIN perfis p
        ON post.usuario_id = p.usuario_id

    WHERE post.tipo = ?
      AND post.subtipo = ?

    ORDER BY distancia ASC
";

$stmtPosts = $pdo->prepare($sqlPosts);

$stmtPosts->execute([
    $usuario['latitude'],
    $usuario['longitude'],
    $usuario['latitude'],
    $tipoPost,
    $subtipoPost
]);

$posts = $stmtPosts->fetchAll(PDO::FETCH_ASSOC);
foreach ($posts as &$post) {
    $post['imagens'] = !empty($post['imagens'])
        ? explode('|||', $post['imagens'])
        : [];

    // Se por algum motivo não houver o array,
    // usa a imagem antiga como primeira imagem
    if (empty($post['imagens']) && !empty($post['caminho_imagem'])) {
        $post['imagens'] = [$post['caminho_imagem']];
    }
}

unset($post);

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
    <?= csrf_meta() ?>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="css/base.css">
    <link rel="stylesheet" href="css/feed.css">
    <link rel="stylesheet" href="css/novaPostagem.css">
    <link rel="stylesheet" href="css/formularios_Doacao.css">
    <link rel="stylesheet" href="css/postagens.css">
    <link rel="stylesheet" href="css/postagens_carrossel.css">
    <!-- <link rel="stylesheet" href="css/preferencias.css"> -->
    <link rel="icon" type="image/x-icon" href="image/heart.png">
    <script src="js/preferencias.js"></script>
</head>
<script>
    const posts = <?= json_encode($posts) ?>;
    console.log(":", posts);
</script>

<body>
    <div class="container">



        <?php if ($usuario['tipo'] !== 'mae') {
            include 'includes/formulario_Postagem.php';
        } ?>

        <?php if ($usuario['tipo'] === 'mae') {
            include 'includes/formulario_Mae.php';
        } ?>
        <?php if ($usuario['tipo'] === 'doador') {
            include 'includes/formulario_Doador.php';
        } ?>
        <?php if ($usuario['tipo'] === 'ong') {
            include 'includes/formulario_Ong.php';
        } ?>



        <div class="feed-container">
            <?php if (isset($_SESSION['aviso_feed'])): ?>
                <div class="aviso-feed" role="status"><?= htmlspecialchars($_SESSION['aviso_feed']) ?></div>
                <?php unset($_SESSION['aviso_feed']); ?>
            <?php endif; ?>
            <?php if (isset($_SESSION['erro_feed'])): ?>
                <div class="aviso-feed erro" role="status"><?= htmlspecialchars($_SESSION['erro_feed']) ?></div>
                <?php unset($_SESSION['erro_feed']); ?>
            <?php endif; ?>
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
                                <input type="radio" name="categoria" value="<?= htmlspecialchars($categoria['nome']) ?>"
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
                    <div id="listaPerfisProximos"></div>
                </div>
            </div>

            <div class="sidebar escondida" id="sidebar">
                <div class="sidebar-header">
                    <h3>Mais Opções</h3>
                    <button type="button" class="sidebar-close" id="sidebar-close">&times;</button>
                </div>
                <ul class="sidebar-menu">
                    <?php if ($usuario['tipo'] === 'mae'): ?>
                        <li><a href="paginas/instituicoesApoio.php" class="link">Instituições de apoio</a></li>
                    <?php elseif ($usuario['tipo'] === 'ong'): ?>
                        <li><a href="paginas/dashboard.php" class="link">Dashboard</a></li>
                        <li><button type="button" class="novaPostagem-btn" onclick="openNovaPostagem()">Nova Postagem de
                                Doação</button></li>
                    <?php elseif ($usuario['tipo'] === 'doador'): ?>
                        <li><button type="button" class="novaPostagem-btn" onclick="openNovaPostagem()">Nova Postagem de
                                Doação</button></li>
                    <?php endif; ?>
                    <li class="logout">
                        <form action="actions/logins/logout.php" method="POST">
                            <?= csrf_campo() ?>
                            <button type="submit" class="link">Sair</button>
                        </form>
                    </li>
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
                    $("#listaPerfisProximos").html(data);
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
        <script src="js/solicitacao.js"></script>
        <script src="js/badgeNotificacoes.js"></script>
        <script src="js/preferencias.js"></script>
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
    <script src="js/logout-seguro.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const params = new URLSearchParams(window.location.search);
            if (params.get('nova_postagem') === '1' && typeof openNovaPostagem === 'function') {
                openNovaPostagem();
            }
        });
    </script>
</body>

</html>