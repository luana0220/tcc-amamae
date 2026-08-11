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
        ORDER BY d.data_envio DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute([$usuario_id]);
$doacoes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Minhas Doações - Amamae</title>
    <link rel="stylesheet" href="../css/configuracoes.css">
    <style>
        .doacoes-container { max-width: 800px; margin: 20px auto; padding: 20px; }
        .doacao-item { background: #f8f9fa; padding: 15px; margin: 10px 0; border-radius: 8px; border-left: 4px solid #8b424d; }
        .status-confirmada { border-left-color: #28a745; }
        .status-pendente { border-left-color: #ffc107; }
        .status-nao_realizada { border-left-color: #dc3545; }
        .status-badge { padding: 4px 8px; border-radius: 12px; font-size: 12px; font-weight: bold; }
        .confirmada { background: #d4edda; color: #155724; }
        .pendente { background: #fff3cd; color: #856404; }
        .nao_realizada { background: #f8d7da; color: #721c24; }
    </style>
</head>
<body>
    <div class="navbar">
        <img src="../image/Logo.png" alt="Logo do site" class="Logo">
    </div>
    
    <div class="barra-esquerda">
        <ul class="menu-lista">
            <li><strong><a href="../feed.php"><img src="image/homeWhite.png" alt="Página Inicial" class="menu-icon">Página Inicial</a></li></strong>
            <li><strong><a href="explorar.php"><img src="image/lupa.png" style="height: 30px; width: 30px;" alt="Explorar" class="menu-icon">Explorar</a></li></strong>
            <li><strong><a href="notificacoes.php"><img src="image/notificacoes.png" alt="Notificações" class="menu-icon">Notificações</a></li></strong>
            <li><strong><a href="mensagens.php"><img src="image/mensagens.png" alt="Mensagens" class="menu-icon">Mensagens</a></li></strong>
        </ul>
    </div>

    <div class="conteudo">
        <div class="doacoes-container">
            <h1>Minhas Doações</h1>
            
            <?php if (empty($doacoes)): ?>
                <div style="text-align: center; padding: 40px; color: #6c757d;">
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
                            <p><strong>Data de envio:</strong> <?php echo date('d/m/Y', strtotime($doacao['data_envio'])); ?></p>
                            <p><strong>Data limite:</strong> <?php echo date('d/m/Y', strtotime($doacao['data_limite'])); ?></p>
                            <?php if ($doacao['observacoes']): ?>
                                <p><strong>Observações:</strong> <?php echo htmlspecialchars($doacao['observacoes']); ?></p>
                            <?php endif; ?>
                            <div style="margin-top: 10px;">
                                <?php if ($doacao['status'] === 'confirmada'): ?>
                                    <?php if ($doacao['data_confirmacao']): ?>
                                        <p><strong>Data de confirmação:</strong> <?php echo date('d/m/Y', strtotime($doacao['data_confirmacao'])); ?></p>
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
</body>
</html>