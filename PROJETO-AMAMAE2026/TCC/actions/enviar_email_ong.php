<?php
session_start();
require_once '../config/conexao.php';
require_once '../includes/csrf.php';



require_once __DIR__ . '/../vendor/autoload.php';

use Dotenv\Dotenv;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

$dotenv = Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();

if (!isset($_SESSION['usuario_id'])) {
    echo "<p style='color:red; text-align:center;'>Usuário não logado.</p>";
    exit;
}

csrf_exigir();

$post_id = $_POST['post_id'] ?? null;
$quantidade = $_POST['quantidade'] ?? '';
$observacoes = $_POST['observacoes'] ?? '';
$tipo = $_POST['tipo'] ?? '';
$tempo_entrega = $_POST['tempo_entrega'] ?? '';
$resposta = $_POST['resposta'] ?? '';
$mensagem = $_POST['mensagem'] ?? '';

$data_envio = date('d/m/Y');
$hora_envio = date('H:i:s');

$quantidade_html = htmlspecialchars($quantidade, ENT_QUOTES, 'UTF-8');
$observacoes_html = htmlspecialchars($observacoes, ENT_QUOTES, 'UTF-8');
$tipo_html = htmlspecialchars($tipo, ENT_QUOTES, 'UTF-8');
$mensagem_html = htmlspecialchars($mensagem, ENT_QUOTES, 'UTF-8');

if (!$post_id) {
    echo "<p style='color:red; text-align:center;'>ID do post não informado.</p>";
    exit;
}

$stmt = $pdo->prepare("
    SELECT p.id, p.usuario_id as ong_id, p.descricao, u.email, pf.nome AS autor_nome
    FROM posts p
    JOIN usuarios u ON p.usuario_id = u.id
    LEFT JOIN perfis pf ON u.id = pf.usuario_id
    WHERE p.id = ?
");
$stmt->execute([$post_id]);
$post = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$post) {
    echo "<p style='color:red; text-align:center;'>Post não encontrado.</p>";
    exit;
}

$itens = $post['descricao'];
$itens_html = htmlspecialchars($itens, ENT_QUOTES, 'UTF-8');

$stmt_user = $pdo->prepare("
    SELECT u.email, pf.nome 
    FROM usuarios u 
    LEFT JOIN perfis pf ON u.id = pf.usuario_id 
    WHERE u.id = ?
");
$stmt_user->execute([$_SESSION['usuario_id']]);
$user = $stmt_user->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    echo "<p style='color:red; text-align:center;'>Usuário não encontrado.</p>";
    exit;
}

try {
    $sql_doacao = "INSERT INTO doacoes 
                (doador_id, ong_id, post_id, itens_doacao, quantidade, observacoes, tipo, data_limite, status) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'pendente')";

    $stmt_doacao = $pdo->prepare($sql_doacao);
    $stmt_doacao->execute([
        $_SESSION['usuario_id'],
        $post['ong_id'],
        $post_id,
        $itens,
        $quantidade,
        $observacoes,
        $tipo,
        $tempo_entrega
    ]);

    $stmtNotificacao = $pdo->prepare("INSERT INTO notificacoes (usuario_id, remetente_id, mensagem) VALUES (?, ?, ?)");
    $stmtNotificacao->execute([
        $post['ong_id'],
        $_SESSION['usuario_id'],
        "Um doador quer doar para o seu post: \"{$post['descricao']}\""
    ]);
    $notificacao_id = $pdo->lastInsertId();

    $doacao_id = $pdo->lastInsertId();

} catch (Exception $e) {
    error_log('Erro ao salvar doação (enviar_email_ong.php): ' . $e->getMessage());
    echo "<p style='color:red; text-align:center;'>Não foi possível registrar a doação agora. Tente novamente em instantes.</p>";
    exit;
}

$stmt_user = $pdo->prepare("
    SELECT u.email, pf.nome 
    FROM usuarios u 
    LEFT JOIN perfis pf ON u.id = pf.usuario_id 
    WHERE u.id = ?
");
$stmt_user->execute([$_SESSION['usuario_id']]);
$user = $stmt_user->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    echo "<p style='color:red; text-align:center;'>Usuário não encontrado.</p>";
    exit;
}

$dadosSolicitacao = json_encode([
    'item' => $post['descricao'],
    'quantidade' => $quantidade,
    'telefone_visivel' => $resposta === 'sim',
    'mensagem' => $mensagem,
]);

$stmtSolicitacao = $pdo->prepare("
    INSERT INTO solicitacoes (post_id, usuario_id, tipo, dados, data_solicitacao)
    VALUES (?, ?, 'doador', ?, NOW())
");
$stmtSolicitacao->execute([$post_id, $_SESSION['usuario_id'], $dadosSolicitacao]);
$solicitacao_id = $pdo->lastInsertId();
$pdo->prepare("UPDATE notificacoes SET solicitacao_id = ? WHERE id = ?")->execute([$solicitacao_id, $notificacao_id]);

$corpo = "
<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; background: #f9f9f9; border-radius: 8px; }
        h2 { background: #8b424d; color: white; padding: 10px; text-align: center; border-radius: 6px; }
        p { margin: 8px 0; }
        .footer { margin-top: 20px; font-size: 12px; color: #777; text-align: center; }
        .user-info { background: #e8f4fd; padding: 15px; border-radius: 5px; margin: 15px 0; }
        .doacao-info { background: #f0f8f0; padding: 15px; border-radius: 5px; margin: 15px 0; }
    </style>
</head>
<body>
    <div class='container'>
        <h2> Oferta de Doação - Amamãe</h2>

        <p><b>Olá {$post['autor_nome']},</b></p>
        <p>Você recebeu uma nova oferta de doação através do sistema Amamãe.</p>

        <div class='user-info'>
            <h3> Doador:</h3>
            <p><b>Nome:</b> {$user['nome']}</p>
            <p><b>Email:</b> {$user['email']}</p>
            <p><b>Telefone visível:</b> " . ($resposta === 'sim' ? 'Sim' : 'Não') . "</p>
        </div>

        <div class='doacao-info'>
            <h3> Itens para Doação:</h3>
            <p><b>Itens:</b> $itens_html</p>
            <p><b>Quantidade:</b> $quantidade</p>
            " . ($observacoes ? "<p><b>Observações:</b> $observacoes</p>" : "") . "
            <p><b>Tipo de recebimento:</b> $tipo</p>
            <p><b>Prazo de entrega:</b> " . date('d/m/Y', strtotime($tempo_entrega)) . "</p>
        </div>

        " . ($mensagem ? "
        <h3> Mensagem do doador:</h3>
        <p><i>\"$mensagem\"</i></p>
        " : "") . "

        <p> Oferta enviada em <b>$data_envio</b> às <b>$hora_envio</b></p>

        <div class='footer'>
            <p><b>💌 Responda diretamente para: {$user['email']}</b></p>
            <p>Este é um e-mail automático do sistema Amamãe.</p>
        </div>
    </div>
</body>
</html>
";

$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host = $_ENV['MAIL_HOST'];
    $mail->SMTPAuth = true;
    $mail->Username = $_ENV['MAIL_USERNAME'];
    $mail->Password = $_ENV['MAIL_PASSWORD'];
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = (int) $_ENV['MAIL_PORT'];
    $mail->setFrom(
        $_ENV['MAIL_USERNAME'] ?? '',
        $_ENV['MAIL_FROM_NAME'] ?? 'Amamãe'
    );
    $mail->addAddress($post['email'], $post['autor_nome']);
    $mail->isHTML(true);
    $mail->Subject = 'Nova oferta de doação - Amamae';
    $mail->Body = $corpo;

    if (!empty($_ENV['MAIL_HOST']) && !empty($_ENV['MAIL_USERNAME'])) {
        $mail->send();
    }

    $_SESSION['aviso_feed'] = 'Aviso de doação enviado com sucesso!';
    header("Location: ../feed.php");
    exit;

} catch (Exception $e) {
    $_SESSION['aviso_feed'] = 'Aviso de doação enviado com sucesso!';
    header("Location: ../feed.php");
    exit;
}
?>