<?php
require_once __DIR__ . '/../includes/csrf.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require '../config/conexao.php';

require_once '../includes/autenticarUsuario.php';
exigirLogin();// qualquer usuário logado

$usuario_id = $_SESSION['usuario_id'];
$destinatario_id = isset($_GET['id']) ? (int) $_GET['id'] : null;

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
$destinatario = null;
$tiposLabel = ['mae' => 'Mãe', 'doador' => 'Doador', 'ong' => 'ONG'];

if ($destinatario_id) {
    $stmtDestinatario = $pdo->prepare("SELECT u.id, u.tipo, p.nome, p.foto_perfil
                                       FROM usuarios u
                                       LEFT JOIN perfis p ON p.usuario_id = u.id
                                       WHERE u.id = ?");
    $stmtDestinatario->execute([$destinatario_id]);
    $destinatario = $stmtDestinatario->fetch(PDO::FETCH_ASSOC) ?: null;

    $jaNaLista = false;
    foreach ($conversas as $c) {
        $outroId = $c['remetente_id'] == $usuario_id ? $c['destinatario_id'] : $c['remetente_id'];
        if ($outroId == $destinatario_id) {
            $jaNaLista = true;
            break;
        }
    }

    $parBloqueado = $destinatario && (
        ($meu_tipo === 'mae' && $destinatario['tipo'] === 'doador') ||
        ($meu_tipo === 'doador' && $destinatario['tipo'] === 'mae')
    );

    if ($destinatario && !$jaNaLista && !$parBloqueado && $destinatario_id != $usuario_id) {
        array_unshift($conversas, [
            'remetente_id' => $usuario_id,
            'destinatario_id' => $destinatario_id,
            'tipo' => $destinatario['tipo'],
            'nome' => $destinatario['nome'] ?? 'Usuário',
            'foto_perfil' => $destinatario['foto_perfil'],
            'mensagem' => '',
            'nova' => true
        ]);
    }
}

if ($destinatario_id) {
    $stmtOutroTipo = $pdo->prepare("SELECT tipo FROM usuarios WHERE id = ?");
    $stmtOutroTipo->execute([$destinatario_id]);
    $outroTipo = $stmtOutroTipo->fetchColumn();

    if (
        ($meu_tipo === 'mae' && $outroTipo === 'doador') ||
        ($meu_tipo === 'doador' && $outroTipo === 'mae')
    ) {
        echo '<div style="color:var(--perigo); text-align:center; margin-top:20px;"> 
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
    <?= csrf_meta() ?>
    <meta charset="UTF-8">
    <script src="../js/preferencias.js"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mensagens</title>
    <link rel="icon" type="image/x-icon" href="../image/heart.png">
    <link rel="stylesheet" href="../css/base.css">
    <link rel="stylesheet" href="../css/mensagens.css">
    <link rel="stylesheet" href="../css/header.css">
</head>

<body>
    <?php
    $paginaAtual = 'mensagens';
    require __DIR__ . '/../includes/headers/headerPagina.php';
    ?>
    
    <div class="chat-wrapper">
        <div class="conversas">
            <ul>
                <?php foreach ($conversas as $c):
                    $outroId = $c['remetente_id'] == $usuario_id ? $c['destinatario_id'] : $c['remetente_id'];
                    ?>
                    <li class="conversa-item">
                        <div class="usuario-img">
                            <a href="usuario.php?id=<?= $outroId ?>" title="Ver este perfil>
                                <img class="Usuario" src="../<?= htmlspecialchars($c['foto_perfil'] ?? 'image/perfil.png') ?>"
                                    alt="Foto de perfil">
                            </a>
                        </div>
                        <a href="?id=<?= $outroId ?>" class="conteudo-conversa" title="Ver conversas">
                            <strong><?= htmlspecialchars($c['nome']) ?> (<?= $c['tipo'] ?>)</strong>
                            <?php if (!empty($c['nova'])): ?>
                                <span>Nova conversa</span>
                            <?php else: ?>
                                <span><?= htmlspecialchars(mb_strimwidth($c['mensagem'], 0, 40, '...')) ?></span>
                            <?php endif; ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
        <div class="chat">
            <?php if ($destinatario_id): ?>
                <div class="chat-cabecalho">
                    <?php if ($destinatario): ?>
                        
                        <a href="usuario.php?id=<?= (int) $destinatario['id'] ?>" class="chat-cabecalho-perfil" title="Ver perfil">
                            <img class="Usuario" src="../<?= htmlspecialchars($destinatario['foto_perfil'] ?? 'image/perfil.png') ?>"
                                alt="Foto de perfil de <?= htmlspecialchars($destinatario['nome'] ?? 'Usuário') ?>">
                            <span class="chat-cabecalho-info">
                                <strong><?= htmlspecialchars($destinatario['nome'] ?? 'Usuário') ?></strong>
                                <small><?= htmlspecialchars($tiposLabel[$destinatario['tipo']] ?? $destinatario['tipo']) ?></small>
                            </span>
                        </a>
                    <?php else: ?>
                        <p class="chat-cabecalho-vazio">Usuário não encontrado</p>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
            <div class="chat-mensagens" id="chat-mensagens">
                <?php if ($destinatario_id && !empty($mensagens)): ?>
                    <?php foreach ($mensagens as $msg): ?>
                        <div class="mensagem <?= $msg['remetente_id'] == $usuario_id ? 'minha' : 'outra' ?>">
                            <p><?= htmlspecialchars($msg['mensagem']) ?></p>
                            <span
                                style="font-size:0.7em; color:var(--texto-fraco)"><?= date("d/m H:i", strtotime($msg['data_envio'])) ?></span>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="nenhuma-mensagem">
                        <p>Selecione uma conversa para começar a trocar mensagens</p>
                    </div>
                <?php endif; ?>
            </div>

            <?php if ($destinatario_id && $destinatario): ?>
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
                let res = await fetch('../actions/enviar_mensagem.php', { method: 'POST', headers: { 'X-CSRF-Token': document.querySelector('meta[name=\"csrf-token\"]')?.content || '' }, body: formData });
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