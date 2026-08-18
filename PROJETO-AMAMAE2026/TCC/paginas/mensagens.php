<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require '../config/conexao.php';

require_once '../includes/autenticarUsuario.php';
exigirLogin();// qualquer usuário logado

$usuario_id = $_SESSION['usuario_id'];
$destinatario_id = $_GET['id'] ?? null;

$stmtMeuTipo = $pdo->prepare("SELECT tipo FROM usuarios WHERE id = ?");
$stmtMeuTipo->execute([$usuario_id]);
$meu_tipo = $stmtMeuTipo->fetchColumn();

$sql = "SELECT m.*, u.tipo, p.nome, p.foto_perfil
        FROM mensagens m
        JOIN usuarios u ON (CASE 
                                WHEN m.remetente_id = :uid THEN m.destinatario_id 
                                ELSE m.remetente_id 
                            END) = u.id
        JOIN perfis p ON p.usuario_id = u.id
        WHERE m.id IN (
            SELECT MAX(id)
            FROM mensagens
            WHERE remetente_id = :uid OR destinatario_id = :uid
            GROUP BY LEAST(remetente_id, destinatario_id), GREATEST(remetente_id, destinatario_id)
        )
        AND NOT (
            (:meu_tipo = 'mae' AND u.tipo = 'doador') OR
            (:meu_tipo = 'doador' AND u.tipo = 'mae')
        )
        ORDER BY m.data_envio DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute([
    'uid' => $usuario_id,
    'meu_tipo' => $meu_tipo
]);
$conversas = $stmt->fetchAll(PDO::FETCH_ASSOC);

$mensagens = [];

if ($destinatario_id) {
    $stmtOutroTipo = $pdo->prepare("SELECT tipo FROM usuarios WHERE id = ?");
    $stmtOutroTipo->execute([$destinatario_id]);
    $outroTipo = $stmtOutroTipo->fetchColumn();

    if (
        ($meu_tipo === 'mae' && $outroTipo === 'doador') ||
        ($meu_tipo === 'doador' && $outroTipo === 'mae')
    ) {
        echo '<div style="color:red; text-align:center; margin-top:20px;"> 
        Comunicação não permitida por motivos de privacidade.
        </div>';

        return;
    }

    $stmt2 = $pdo->prepare("SELECT m.*, u.tipo, p.nome
                            FROM mensagens m
                            JOIN usuarios u ON m.remetente_id = u.id
                            JOIN perfis p ON p.usuario_id = u.id
                            WHERE (m.remetente_id = ? AND m.destinatario_id = ?)
                                OR (m.remetente_id = ? AND m.destinatario_id = ?)
                            ORDER BY m.data_envio ASC");
    $stmt2->execute([$usuario_id, $destinatario_id, $destinatario_id, $usuario_id]);
    $mensagens = $stmt2->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Mensagens</title>
    <link rel="icon" type="image/x-icon" href="../image/heart.png">
    <link rel="stylesheet" href="../css/base.css">
    <link rel="stylesheet" href="../css/mensagens.css">
</head>

<body>
    <div class="navbar">
        <a href="../feed.php">
            <img src="../image/iconn.png" alt="Logo do site" class="Logo">
        </a>
    </div>
    <div class="chat-wrapper">
        <div class="conversas">
            <ul>
                <?php foreach ($conversas as $c):
                    $outroId = $c['remetente_id'] == $usuario_id ? $c['destinatario_id'] : $c['remetente_id'];
                    ?>
                    <li class="conversa-item">
                        <div class="usuario-img">
                            <a href="usuario.php?id=<?= $outroId ?>">
                                <img class="Usuario" src="../<?= htmlspecialchars($c['foto_perfil'] ?? 'image/perfil.png') ?>"
                                    alt="Foto de perfil">
                            </a>
                        </div>
                        <a href="?id=<?= $outroId ?>" class="conteudo-conversa">
                            <strong><?= htmlspecialchars($c['nome']) ?> (<?= $c['tipo'] ?>)</strong>
                            <span><?= htmlspecialchars(mb_strimwidth($c['mensagem'], 0, 40, '...')) ?></span>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
        <div class="chat">
            <div class="chat-mensagens" id="chat-mensagens">
                <?php if ($destinatario_id && !empty($mensagens)): ?>
                    <?php foreach ($mensagens as $msg): ?>
                        <div class="mensagem <?= $msg['remetente_id'] == $usuario_id ? 'minha' : 'outra' ?>">
                            <p><?= htmlspecialchars($msg['mensagem']) ?></p>
                            <span
                                style="font-size:0.7em; color:#555"><?= date("d/m H:i", strtotime($msg['data_envio'])) ?></span>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="nenhuma-mensagem">
                        <p>Selecione uma conversa para começar a trocar mensagens</p>
                    </div>
                <?php endif; ?>
            </div>

            <?php if ($destinatario_id): ?>
                <form id="chat-form">
                    <input type="hidden" name="destinatario_id" value="<?= $destinatario_id ?>">
                    <input type="text" name="mensagem" placeholder="Digite sua mensagem..." required>
                    <button type="submit">Enviar</button>
                </form>
            <?php else: ?>
                <div class="form-desativado">
                    <input type="text" placeholder="Selecione uma conversa para enviar mensagens" disabled>
                    <button type="button" disabled>Enviar</button>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <script>
        const chatDiv = document.getElementById('chat-mensagens');

        window.onload = function () {
            if (chatDiv) {
                chatDiv.scrollTop = chatDiv.scrollHeight;
            }
        };

        const chatForm = document.getElementById('chat-form');
        if (chatForm) {
            chatForm.addEventListener('submit', async function (e) {
                e.preventDefault();
                let formData = new FormData(this);
                let res = await fetch('../actions/enviar_mensagem.php', { method: 'POST', body: formData });
                let text = await res.text();

                if (text === 'ok') {
                    let input = this.querySelector('input[name=mensagem]');
                    let novaMsg = document.createElement('div');
                    novaMsg.className = 'mensagem minha';
                    novaMsg.innerHTML = `<p>${input.value}</p><span>Agora</span>`;
                    chatDiv.appendChild(novaMsg);
                    input.value = '';
                    chatDiv.scrollTop = chatDiv.scrollHeight;
                } else {
                    alert(text);
                }
            });
        }
    </script>
    <script src="../js/preferencias.js"></script>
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