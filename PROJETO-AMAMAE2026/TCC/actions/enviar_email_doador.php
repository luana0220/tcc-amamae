<?php
session_start();
require_once '../config/conexao.php';

require_once '../PHPMailer/src/PHPMailer.php';
require_once '../PHPMailer/src/SMTP.php';
require_once '../PHPMailer/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

if (!isset($_SESSION['usuario_id'])) {
    echo "<p style='color:red; text-align:center;'>Usuário não logado.</p>";
    exit;
}

$post_id   = $_POST['post_id'] ?? null;
$item      = $_POST['item'] ?? '';
$quantidade = $_POST['quantidade'] ?? '';
$resposta  = $_POST['resposta'] ?? '';
$mensagem  = $_POST['mensagem'] ?? '';
$data_envio = date('d/m/Y');
$hora_envio = date('H:i:s');

if (!$post_id) {
    echo "<p style='color:red; text-align:center;'>ID do post não informado.</p>";
    exit;
}

$stmt = $pdo->prepare("
    SELECT p.id, u.email, pf.nome AS autor_nome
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
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'amamaeeoficial@gmail.com';
    $mail->Password = 'tkhm eplg zkrl djgn';
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;
    $mail->CharSet = 'UTF-8';
    $mail->Encoding = 'base64';
    $mail->setFrom('amamaeeoficial@gmail.com', 'Sistema Amamae');
    $mail->addAddress($post['email'], $post['autor_nome']); 
    $mail->isHTML(true);
    $mail->Subject = 'Nova solicitação de doação - Amamae';
    $mail->Body = $corpo;
    
    $mail->send();
    
    header("Location: ../feed.php?status=success");
    exit;
    
} catch (Exception $e) {
    header("Location: ../feed.php?status=error&message=" . urlencode($e->getMessage()));
    exit;
}
?>