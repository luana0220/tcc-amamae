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
// if (!isset($_SESSION['usuario_id'])) {
//     echo "<p style='color:red; text-align:center;'>Usuário não logado.</p>";
//     exit;
// }

csrf_exigir();

$email = $_POST['email'] ?? '';

$email = trim($_POST['email'] ?? '');

if ($email === '') {
    header("Location: recuperarSenha.php");
    exit;
}
//dados para o envio de email
//pega os dados(nome, id e email) do usuário pelo email
$sql = "SELECT
            u.id,
            u.email,
            u.tipo,
            p.nome
        FROM usuarios u
        LEFT JOIN perfis p
            ON p.usuario_id = u.id
        WHERE u.email = :email";
$stmt = $pdo->prepare($sql);
$stmt->execute([
    'email' => $email
]);
$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

//verifica se um usuário com aquele email foi encontrado
if (!$usuario) {
    header("Location: recuperarSenha.php?status=enviado");
    exit;
}
$codigo = random_int(100000, 999999);

$_SESSION['codigo_recuperacao'] = (string) $codigo;
$_SESSION['usuario_recuperacao_id'] = $usuario['id'];
$_SESSION['codigo_expira'] = time() + 600; // 10 minutos para o código expirar

//tratamento pra caso o usuário ainda não tenha informado o nome
$nome = trim($usuario['nome'] ?? '');

if ($nome === '' || $nome === 'Nome não informado') {
    $nome = 'Usuário';
}

$_SESSION['email_recuperacao'] = $usuario['email'];
$_SESSION['usuario_recuperacao_id'] = $usuario['id'];
$_SESSION['tipo_usuario'] = $usuario['tipo']; //salva o tipo de usuário na sessão para redirecionar para o login correto
$corpo = "
<html>
<head>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background: #f9f9f9;
            border-radius: 8px;
        }
        h2 {
            background: #8b424d;
            color: white;
            padding: 10px;
            text-align: center;
            border-radius: 6px;
        }

        p {
            margin: 8px 0;
        }

        .codigo {
            background: #f0f8f0;
            padding: 20px;
            border-radius: 5px;
            margin: 20px 0;
            text-align: center;
        }

        .codigo h1 {
            color: #8b424d;
            font-size: 36px;
            letter-spacing: 8px;
        }

        .footer {
            margin-top: 20px;
            font-size: 12px;
            color: #777;
            text-align: center;
        }
    </style>
</head>

<body>

    <div class='container'>
        <h2>🔐 Recuperação de senha - Amamãe</h2>
        <p><b>Olá, $nome !</b></p>
        <p> Recebemos uma solicitação para redefinir a senha da sua conta no sistema <b>Amamãe</b>.</p>
        <p> Para continuar, utilize o código de verificação abaixo: </p>
        <div class='codigo'>
            <p><b>Seu código de recuperação é:</b></p>
            <h1>$codigo</h1>
        </div>
        <p>Digite este código na tela de recuperação de senha para criar uma nova senha.</p>
        <p>⚠️ Por segurança, não compartilhe este código com outras pessoas.</p>
        <div class='footer'>
            <p>Este é um e-mail automático do sistema Amamãe.</p>
            <p>Caso você não tenha solicitado a recuperação de senha, ignore este e-mail.</p>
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
        $_ENV['MAIL_FROM_ADDRESS'],
        $_ENV['MAIL_FROM_NAME']
    );
    $mail->addAddress($usuario['email'], $nome);
    $mail->isHTML(true);
    $mail->Subject = 'Recuperar senha - Amamae';
    $mail->Body = $corpo;

    $mail->send();

    header("Location: verificarCodigo.php");
    exit;
} catch (Exception $e) {
    error_log('Erro ao enviar e-mail de recuperação: ' . $mail->ErrorInfo);
    echo "Não foi possível enviar o e-mail agora. Tente novamente em instantes.";
} ?>