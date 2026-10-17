<?php
session_start();
require_once '../config/conexao.php';
require_once '../includes/autenticarUsuario.php';
exigirLogin(['ong']);

$sql_user = "SELECT u.tipo FROM usuarios u WHERE u.id = ?";
$stmt_user = $pdo->prepare($sql_user);
$stmt_user->execute([$_SESSION['usuario_id']]);
$usuario = $stmt_user->fetch(PDO::FETCH_ASSOC);

if (!$usuario || $usuario['tipo'] !== 'ong') {
    die("Acesso permitido apenas para ONGs.");
}

$ong_id = $_SESSION['usuario_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['acao'])) {
    $doacao_id = $_POST['doacao_id'];
    $acao = $_POST['acao'];

    if ($acao === 'confirmar') {
        $sql = "UPDATE doacoes SET status = 'confirmada', data_confirmacao = NOW() WHERE id = ? AND ong_id = ?";
        $mensagem = "Doação confirmada com sucesso!";

        $sql_info = "SELECT doador_id, itens_doacao, quantidade FROM doacoes WHERE id = ?";
        $stmt_info = $pdo->prepare($sql_info);
        $stmt_info->execute([$doacao_id]);
        $info_doacao = $stmt_info->fetch(PDO::FETCH_ASSOC);

    } elseif ($acao === 'negar') {
        $sql = "UPDATE doacoes SET status = 'nao_realizada', data_confirmacao = NOW() WHERE id = ? AND ong_id = ?";
        $mensagem = "Doação marcada como não realizada.";
    }

    $stmt = $pdo->prepare($sql);
    if ($stmt->execute([$doacao_id, $ong_id])) {
        $sucesso = $mensagem;
    }
}

$sql_doacoes = "SELECT 
                    d.*, 
                    pfd.nome AS doador_nome,
                    pfd.telefone AS doador_telefone
                FROM doacoes d
                LEFT JOIN perfis pfd 
                    ON d.doador_id = pfd.usuario_id
                WHERE d.ong_id = ?
                ORDER BY d.id DESC";

$stmt_doacoes = $pdo->prepare($sql_doacoes);
$stmt_doacoes->execute([$ong_id]);

$doacoes_pendentes = $stmt_doacoes->fetchAll(PDO::FETCH_ASSOC);

echo '<pre>';
print_r($doacoes_pendentes);
echo '</pre>';
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verificar Doações - Amamae</title>
    <link rel="stylesheet" href="../css/base.css">
    <link rel="stylesheet" href="../css/usuario.css">
    <style>
        .verificacao-container {
            max-width: 800px;
            margin: 20px auto;
            padding: 20px;
        }

        .doacao-item {
            background: #f8f9fa;
            padding: 20px;
            margin: 15px 0;
            border-radius: 8px;
            border-left: 4px solid #8b424d;
        }

        .btn-acao {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            margin: 5px;
        }

        .btn-confirmar {
            background: #78b486ff;
            color: white;
        }

        .btn-negar {
            background: #c78389ff;
            color: white;
        }

        .success-message {
            background: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 5px;
            margin: 15px 0;
        }

        .empty-state {
            text-align: center;
            padding: 40px;
            color: #6c757d;
        }

        .acoes {
            margin-top: 15px;
            text-align: center;
        }
    </style>
</head>

<body>
    <div class="navbar">
        <a href="../feed.php">
            <img src="../image/iconn.png" alt="Logo do site" class="Logo">
        </a>
    </div>

    <div class="main-container">
        <div class="verificacao-container">
            <h1>Verificar Doações</h1>
            <p>Confirme o recebimento das doações com prazo vencido.</p>

            <?php if (isset($sucesso)): ?>
                <div class="success-message">
                    <?php echo $sucesso; ?>
                </div>
            <?php endif; ?>

            <?php if (empty($doacoes_pendentes)): ?>
                <div class="empty-state">
                    <h3>Nenhuma doação pendente para verificar!</h3>
                    <p>Todas as doações estão em dia ou já foram verificadas.</p>
                    <a href="../feed.php"
                        style="display: inline-block; background: #8b424d; color: white; padding: 12px 25px; text-decoration: none; border-radius: 5px; font-weight: bold;">Voltar
                        para o Feed</a>
                </div>
            <?php else: ?>
                <div class="doacoes-list">
                    <h3>Doações Pendentes (<?php echo count($doacoes_pendentes); ?>)</h3>

                    <?php foreach ($doacoes_pendentes as $doacao): ?>
                        <div class="doacao-item">
                            <h4><?php echo htmlspecialchars($doacao['itens_doacao']); ?></h4>
                            <p><strong>Doador:</strong> <?php echo htmlspecialchars($doacao['doador_nome']); ?></p>
                            <p><strong>Quantidade:</strong> <?php echo htmlspecialchars($doacao['quantidade']); ?></p>
                            <p><strong>Data Limite:</strong> <?php echo date('d/m/Y', strtotime($doacao['data_limite'])); ?></p>
                            <?php if ($doacao['observacoes']): ?>
                                <p><strong>Observações:</strong> <?php echo htmlspecialchars($doacao['observacoes']); ?></p>
                            <?php endif; ?>

                            <div class="acoes">
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="doacao_id" value="<?php echo $doacao['id']; ?>">
                                    <button type="submit" name="acao" value="confirmar" class="btn-acao btn-confirmar">
                                        Sim, recebi a doação
                                    </button>
                                    <button type="submit" name="acao" value="negar" class="btn-acao btn-negar">
                                        Não recebi a doação
                                    </button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <script src="../js/preferencias.js"></script>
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