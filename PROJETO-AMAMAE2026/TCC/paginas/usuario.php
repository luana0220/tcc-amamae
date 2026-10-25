<?php
require_once __DIR__ . '/../includes/csrf.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../config/conexao.php';

require_once '../includes/autenticarUsuario.php';
exigirLogin();// qualquer usuário logado

$usuario_id = $_SESSION['usuario_id'];

if (empty(trim($usuario_id))) {

}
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

$isOng = ($usuario['tipo'] === 'ong');
$isDoador = ($usuario['tipo'] === 'doador');
$isMae = ($usuario['tipo'] === 'mae');

$profile_user_id = isset($_GET['id']) ? intval($_GET['id']) : $_SESSION['usuario_id'];
$is_own_profile = ($profile_user_id == $_SESSION['usuario_id']);

// Regra de privacidade: mãe e doador não acessam diretamente o perfil um do outro.
$stmtTipoPerfil = $pdo->prepare("SELECT tipo FROM usuarios WHERE id = ?");
$stmtTipoPerfil->execute([$profile_user_id]);
$tipoPerfilAlvo = $stmtTipoPerfil->fetchColumn();
if (!$tipoPerfilAlvo) { http_response_code(404); exit('Usuário não encontrado.'); }
if (!$is_own_profile && (($usuario['tipo'] === 'mae' && $tipoPerfilAlvo === 'doador') || ($usuario['tipo'] === 'doador' && $tipoPerfilAlvo === 'mae'))) {
    http_response_code(403);
    exit('Este perfil não está disponível para o seu tipo de conta.');
}

$sqlPostsUser = "
    SELECT 
        post.*,
        p.nome,

        (
            SELECT GROUP_CONCAT(
                pi.caminho_imagem
                ORDER BY pi.ordem ASC
                SEPARATOR '|||'
            )
            FROM postagem_imagens pi
            WHERE pi.postagem_id = post.id
        ) AS imagens

    FROM posts post

    LEFT JOIN perfis p
        ON post.usuario_id = p.usuario_id

    WHERE post.usuario_id = ?

    ORDER BY post.criado_em DESC, post.id DESC
";

$stmtPostsUser = $pdo->prepare($sqlPostsUser);

$stmtPostsUser->execute([
    $profile_user_id
]);

$postsUser = $stmtPostsUser->fetchAll(PDO::FETCH_ASSOC);

foreach ($postsUser as &$post) {

    $post['imagens'] = !empty($post['imagens'])
        ? explode('|||', $post['imagens'])
        : [];

    // Mantém compatibilidade com o código antigo
    if (!empty($post['imagens'])) {
        $post['caminho_imagem'] = $post['imagens'][0];
    }
}

unset($post);
$sql_profile = "SELECT u.tipo, p.nome, p.foto_perfil 
                FROM usuarios u 
                LEFT JOIN perfis p ON u.id = p.usuario_id 
                WHERE u.id = :profile_id";
$stmt_profile = $pdo->prepare($sql_profile);
$stmt_profile->execute(['profile_id' => $profile_user_id]);
$profile_user = $stmt_profile->fetch(PDO::FETCH_ASSOC);

if (!$profile_user) {
    echo "Usuário não encontrado.";
    exit;
}

$is_profile_ong = ($profile_user['tipo'] === 'ong');
$is_profile_doador = ($profile_user['tipo'] === 'doador');
$is_profile_mae = ($profile_user['tipo'] === 'mae');
$show_posts = ($is_profile_ong || $is_profile_doador);

$show_message_button = !$is_own_profile &&
    !(($isMae && $is_profile_doador) || ($isDoador && $is_profile_mae));
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <?= csrf_meta() ?>
    <meta charset="UTF-8">
    <script src="../js/preferencias.js"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Amamae - Perfil</title>
    <link rel="icon" type="../image/x-icon" href="../image/heart.png">
    <link rel="stylesheet" href="../css/base.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet"href="../css/postagens.css">
    <link rel="stylesheet" href="../css/postagens_anteriores.css">
    <link rel="stylesheet" href="../css/postagens_carrossel.css">
    <link rel="stylesheet" href="../css/usuario.css">
    <?php if ($usuario['tipo'] === 'doador' || $usuario['tipo'] === 'mae'): ?>
        <style>
            .description-section h3,
            .description-content {
                display: none;
            }
        </style>
    <?php endif; ?>
    <link rel="stylesheet" href="../css/header.css">
</head>
<script>
    const posts = <?= json_encode($postsUser) ?>;
    console.log(":", posts);
</script>

<body>
    <?php
    $paginaAtual = 'usuario';
    require __DIR__ . '/../includes/headers/headerPagina.php';
    ?>

    <div class="main-container">
        <a href="../feed.php" class="btn-voltar" title="Voltar para o feed"><span class="btn-voltar__icone" aria-hidden="true">←</span> Voltar para o feed</a>
        <div class="profile-header">
            <div class="profile-image-container">
                <img id="imgPerfil" class="profile-image"
                    src="../<?= htmlspecialchars($profile_user['foto_perfil'] ?? 'image/semPerfil.png') ?>"
                    alt="Foto do usuário" />
            </div>

            <div class="profile-info">
                <h1 class="profile-name"><?= htmlspecialchars($profile_user['nome'] ?? 'Sem nome') ?></h1>
                <p class="profile-type"><strong>Tipo:</strong> <?= htmlspecialchars($profile_user['tipo']) ?></p>

                <?php if ($is_own_profile): ?>
                    <div class="profile-actions">
                        <form id="formFotoPerfil" enctype="multipart/form-data" method="post"
                            action="../actions/upload_foto.php">
    <?= csrf_campo() ?>
                            <input type="file" id="fotoPerfil" name="fotoPerfil" accept="image/*" style="display:none" />
                            <button type="button" id="btnAlterarFoto" onclick="openAlterarFoto()">Alterar Foto</button>
                        </form>
                        <button id="btnEditarPerfil" type="button" onclick="openEditarPerfil()">Editar Perfil</button>
                    </div>
                <?php elseif ($show_message_button): ?>
                    <div class="profile-actions">
                        <a href="mensagens.php?id=<?= $profile_user_id ?>" class="btn-mensagem">
                            <i class="bi bi-chat-dots"> Enviar Mensagem</i>

                        </a>
                    </div>
                <?php endif; ?>
                <?php if ($isOng && $is_own_profile): ?>
                    <div class="profile-actions">
                        <a href="verificar_doacoes_ong.php" class="btn-verificar">Verificar Doações</a>
                    </div>
                <?php endif; ?>
            </div>

            <div class="contact-info">
                <div class="contact-item">
                    <i class="bi bi-telephone"></i>
                    <p><strong>Telefone:</strong> <?= htmlspecialchars($usuario['telefone'] ?? '-') ?></p>
                </div>

                <div class="contact-item">
                    <i class="bi bi-geo-alt"></i>
                    <p><strong>Localização:</strong> <?= htmlspecialchars($usuario['cidade'] ?? '-') ?> -
                        <?= htmlspecialchars($usuario['estado'] ?? '-') ?>
                    </p>
                </div>

                <div class="contact-item">
                    <i class="bi bi-envelope-at"></i>
                    <p><strong>Email:</strong> <?= htmlspecialchars($usuario['email']) ?></p>
                </div>
            </div>
        </div>

        <?php if ($isOng && $is_own_profile): ?>
            <div class="description-section">
                <h3>Descrição do trabalho realizado:</h3>
                <div class="description-content">
                    <p><?= nl2br(htmlspecialchars($usuario['descricao'] ?? '')) ?></p>
                </div>

                <div id="containerEditarPerfil">
                    <form id="formEditarPerfil" method="post" action="editar_perfil.php">
    <?= csrf_campo() ?>
                        <label>
                            Nome:
                            <input type="text" name="nome" value="<?= htmlspecialchars($usuario['nome'] ?? '') ?>" required>
                        </label>
                        <label>
                            Telefone:
                            <input type="text" name="telefone" value="<?= htmlspecialchars($usuario['telefone'] ?? '') ?>">
                        </label>
                        <label>
                            Cidade:
                            <input type="text" name="cidade" value="<?= htmlspecialchars($usuario['cidade'] ?? '') ?>">
                        </label>
                        <label>
                            Estado:
                            <input type="text" name="estado" value="<?= htmlspecialchars($usuario['estado'] ?? '') ?>">
                        </label>
                        <label>
                            Email:
                            <input type="text" name="email" value="<?= htmlspecialchars($usuario['email'] ?? '') ?>">
                        </label>
                        <label>
                            Descrição do trabalho:
                            <textarea name="descricao"
                                rows="4"><?= htmlspecialchars($usuario['descricao'] ?? '') ?></textarea>
                        </label>

                        <div class="form-buttons">
                            <button type="submit" id="salvarEditarPerfil">Salvar</button>
                            <button type="button" id="btnCancelarEdicao">Cancelar</button>
                        </div>
                    </form>
                </div>
            </div>
        <?php else: ?>
            <div id="containerEditarPerfil">
                <form id="formEditarPerfil" method="post" action="editar_perfil.php">
    <?= csrf_campo() ?>
                    <label>
                        Nome:
                        <input type="text" name="nome" value="<?= htmlspecialchars($usuario['nome'] ?? '') ?>" required>
                    </label>
                    <label>
                        Telefone:
                        <input type="text" name="telefone" value="<?= htmlspecialchars($usuario['telefone'] ?? '') ?>">
                    </label>
                    <label>
                        Cidade:
                        <input type="text" name="cidade" value="<?= htmlspecialchars($usuario['cidade'] ?? '') ?>">
                    </label>
                    <label>
                        Estado:
                        <input type="text" name="estado" value="<?= htmlspecialchars($usuario['estado'] ?? '') ?>">
                    </label>
                    <label>
                        Email:
                        <input type="text" name="email" value="<?= htmlspecialchars($usuario['email'] ?? '') ?>">
                    </label>
                    <div class="form-buttons">
                        <button type="submit" id="salvarEditarPerfil">Salvar</button>
                        <button type="button" id="btnCancelarEdicao">Cancelar</button>
                    </div>
                </form>
            </div>
        <?php endif; ?>

        <?php if ($show_posts): ?>
            <section class="postagens-anteriores">
                <div class="postagens-cabecalho">
                    <div>
                        <span class="postagens-rotulo">PUBLICAÇÕES</span>
                        <h2><?= $is_own_profile ? 'Minhas publicações' : 'Publicações de ' . htmlspecialchars($profile_user['nome'] ?? 'usuário') ?></h2>
                        <p><?= $is_own_profile ? 'Suas publicações anteriores na plataforma.' : 'Publicações anteriores deste perfil.' ?></p>
                    </div>
                    <span class="postagens-total"><?= count($postsUser) ?> <?= count($postsUser) === 1 ? 'publicação' : 'publicações' ?></span>
                </div>
                <main id="meus-posts"></main>
                <div id="sentinela"></div>
            </section>
        <?php else: ?>
            <section class="postagens-anteriores" style="display: none;">
                <h2>Doações anteriores</h2>
                <main id="meus-posts"></main>
                <div id="sentinela"></div>
            </section>
        <?php endif; ?>
    </div>
    <script>
        const usuarioId = <?php echo $profile_user_id; ?>;
        const showPosts = <?php echo $show_posts ? 'true' : 'false'; ?>;
        const isOwnProfile = <?= $is_own_profile ? 'true' : 'false' ?>;
        const profileName = <?= json_encode($profile_user['nome'] ?? 'Usuário', JSON_UNESCAPED_UNICODE) ?>;
    </script>
    <script src="../js/usuario.js"></script>
    <script src="../js/preferencias.js"></script>
    <script src="../js/feed.js"></script>
    <script src="../js/carrossel.js"></script>
    <script>
        window.addEventListener("DOMContentLoaded", () => {
            gerarMeusPosts(posts);
        });
    </script>
    <script>
        // const fontSizeSelect = document.getElementById("fontSize");
        // const themeSelect = document.getElementById("theme");

        // fontSizeSelect.addEventListener("change", () => {
        //     localStorage.setItem("fontSize", fontSizeSelect.value);
        //     aplicarPreferencias();
        // });

        // themeSelect.addEventListener("change", () => {
        //     localStorage.setItem("theme", themeSelect.value);
        //     aplicarPreferencias();
        // });

        // window.addEventListener("DOMContentLoaded", () => {
        //     if (localStorage.getItem("fontSize")) {
        //         fontSizeSelect.value = localStorage.getItem("fontSize");
        //     }
        //     if (localStorage.getItem("theme")) {
        //         themeSelect.value = localStorage.getItem("theme");
        //     }
        //     aplicarPreferencias();
        // });
    </script>
</body>

</html>