<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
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

if (($_SESSION['usuario_tipo'] ?? '') !== 'ong') {
    echo "<p style='color:red; text-align:center;'>Apenas ONGs podem solicitar doações de um doador.</p>";
    exit;
}

csrf_exigir();

$post_id = $_POST['post_id'] ?? null;
$quantidade = htmlspecialchars($_POST['quantidade'] ?? '', ENT_QUOTES, 'UTF-8');
$resposta = $_POST['resposta'] ?? '';
$mensagem = htmlspecialchars($_POST['mensagem'] ?? '', ENT_QUOTES, 'UTF-8');
$data_envio = date('d/m/Y');
$hora_envio = date('H:i:s');

if (!$post_id) {
    echo "<p style='color:red; text-align:center;'>ID do post não informado.</p>";
    exit;
}

$stmt = $pdo->prepare("
    SELECT p.id, p.usuario_id, p.descricao, p.entrega, u.email, pf.nome AS autor_nome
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

$item = htmlspecialchars($post['descricao'], ENT_QUOTES, 'UTF-8');

$tiposEntrega = [
    'consigo_entregar' => 'entregar',
    'preciso_que_busquem' => 'recolher',
];

if (($_SESSION['usuario_tipo'] ?? '') === 'ong') {
    $stmtDoacao = $pdo->prepare("
        INSERT INTO doacoes (doador_id, ong_id, post_id, origem, itens_doacao, quantidade, observacoes, tipo, data_limite, status)
        VALUES (?, ?, ?, 'ong', ?, ?, ?, ?, NULL, 'pendente')
    ");
    $stmtDoacao->execute([
        $post['usuario_id'],
        $_SESSION['usuario_id'],
        $post_id,
        $post['descricao'],
        (int) ($_POST['quantidade'] ?? 0) ?: null,
        trim($_POST['mensagem'] ?? '') !== '' ? trim($_POST['mensagem']) : null,
        $tiposEntrega[$post['entrega'] ?? ''] ?? null,
    ]);
}

//adiciona os dados das solicitações no banco de dados
$dadosSolicitacao = json_encode([
    'item' => $post['descricao'],
    'quantidade' => $quantidade,
    'telefone_visivel' => $resposta === 'sim',
    'mensagem' => $mensagem,
]);

$stmtSolicitacao = $pdo->prepare("
    INSERT INTO solicitacoes (post_id, usuario_id, tipo, dados, data_solicitacao)
    VALUES (?, ?, 'ong', ?, NOW())
");

$stmtSolicitacao->execute([$post_id, $_SESSION['usuario_id'], $dadosSolicitacao]);
$solicitacao_id = $pdo->lastInsertId();
$stmtNotificacao = $pdo->prepare("INSERT INTO notificacoes (usuario_id, remetente_id, solicitacao_id, mensagem) VALUES (?, ?, ?, ?)");
$stmtNotificacao->execute([
    $post['usuario_id'],
    $_SESSION['usuario_id'],
    $solicitacao_id,
    "Uma ONG quer receber a doação do seu post: \"{$post['descricao']}\""
]);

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
    </style>
</head>
<body>
    <div class='container'>
        <h2>Solicitação de Doação - Amamãe</h2>

        <p><b>Olá {$post['autor_nome']},</b></p>
        <p>Você recebeu uma nova solicitação de doação através do sistema Amamãe.</p>

        <div class='user-info'>
            <h3> Interessado:</h3>
            <p><b>Nome:</b> {$user['nome']}</p>
            <p><b>Email:</b> {$user['email']}</p>
            <p><b>Telefone visível:</b> " . ($resposta === 'sim' ? 'Sim' : 'Não') . "</p>
        </div>

        <h3> Detalhes da solicitação:</h3>
        <p><b>Item:</b> $item</p>
        <p><b>Quantidade:</b> $quantidade</p>
        <p><b>Mensagem do interessado:</b></p>
        <p><i>\"$mensagem\"</i></p>

        <p> Solicitação enviada em <b>$data_envio</b> às <b>$hora_envio</b></p>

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
    $mail->Subject = 'Nova solicitação de doação - Amamae';
    $mail->Body = $corpo;

    if (!empty($_ENV['MAIL_HOST']) && !empty($_ENV['MAIL_USERNAME'])) {
        $mail->send();
    }

    $_SESSION['aviso_feed'] = 'Solicitação enviada com sucesso!';
    header("Location: ../feed.php");
    exit;

} catch (Exception $e) {
    $_SESSION['aviso_feed'] = 'Solicitação enviada com sucesso!';
    header("Location: ../feed.php");
    exit;
}
?>