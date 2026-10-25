<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../config/conexao.php';

require_once '../includes/autenticarUsuario.php';
exigirLogin();// qualquer usuário logado

$usuario_id = $_SESSION['usuario_id'];

$sql = "SELECT d.*, pf.nome as ong_nome
        FROM doacoes d
        JOIN usuarios u ON d.ong_id = u.id
        LEFT JOIN perfis pf ON u.id = pf.usuario_id
        LEFT JOIN posts p ON d.post_id = p.id
        WHERE d.doador_id = ?
        ORDER BY d.criado_em DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute([$usuario_id]);
$doacoes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <script src="../js/preferencias.js"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Minhas Doações - Amamae</title>
    <link rel="icon" type="image/x-icon" href="../image/heart.png">
    <link rel="stylesheet" href="../css/base.css">
    <link rel="stylesheet" href="../css/configuracoes.css">
</head>

<body>
    <div class="navbar">
        <img src="../image/iconn.png" alt="Logo do site" class="Logo">
    </div>

    <div class="barra-esquerda">
        <ul class="menu-lista">
            <li><strong><a href="../feed.php" title="Ir para o feed"><img src="image/homeWhite.png" alt="Página Inicial"
                            class="menu-icon">Página Inicial</a></li></strong>
            <li><strong><a href="explorar.php" title="Pesquisar perfis"><img src="image/lupa.png" style="height: 30px; width: 30px;"
                            alt="Explorar" class="menu-icon">Explorar</a></li></strong>
            <li><strong><a href="notificacoes.php" title="Ver notificações"><img src="image/notificacoes.png" alt="Notificações"
                            class="menu-icon">Notificações</a></li></strong>
            <li><strong><a href="mensagens.php" title="Ir para o chat"><img src="image/mensagens.png" alt="Mensagens"
                            class="menu-icon">Mensagens</a></li></strong>
        </ul>
    </div>

    <div class="conteudo">
        <div class="doacoes-container">
            <h1>Minhas Doações</h1>

            <?php if (empty($doacoes)): ?>
                <div style="text-align: center; padding: 40px; color: var(--texto-fraco);">
                    <h3>Nenhuma doação encontrada</h3>
                    <p>Você ainda não fez nenhuma doação.</p>
                </div>
            <?php else: ?>
                <div class="doacoes-list">
                    <?php foreach ($doacoes as $doacao): ?>
                        <div class="doacao-item <?php echo 'status-' . $doacao['status']; ?>">
                            <h4><?php echo htmlspecialchars($doacao['itens_doacao']); ?></h4>
                            <p><strong>ONG:</strong> <?php echo htmlspecialchars($doacao['ong_nome']); ?></p>
                            <p><strong>Quantidade:</strong> <?php echo htmlspecialchars($doacao['quantidade']); ?></p>
                            <p><strong>Data de envio:</strong> <?php echo date('d/m/Y', strtotime($doacao['criado_em'])); ?>
                            </p>
                            <p><strong>Data limite:</strong> <?php echo date('d/m/Y', strtotime($doacao['data_limite'])); ?></p>
                            <?php if ($doacao['observacoes']): ?>
                                <p><strong>Observações:</strong> <?php echo htmlspecialchars($doacao['observacoes']); ?></p>
                            <?php endif; ?>
                            <div style="margin-top: 10px;">
                                <?php if ($doacao['status'] === 'confirmada'): ?>
                                    <?php if ($doacao['data_confirmacao']): ?>
                                        <p><strong>Data de confirmação:</strong>
                                            <?php echo date('d/m/Y', strtotime($doacao['data_confirmacao'])); ?></p>
                                    <?php endif; ?>
                                    <span class="status-badge confirmada"> Doação Confirmada</span>
                                <?php elseif ($doacao['status'] === 'pendente'): ?>
                                    <span class="status-badge pendente"> Aguardando Confirmação</span>
                                <?php elseif ($doacao['status'] === 'nao_realizada'): ?>
                                    <span class="status-badge nao_realizada"> Doação Disponível</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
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