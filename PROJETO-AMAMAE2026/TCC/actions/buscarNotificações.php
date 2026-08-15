<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require '../config/conexao.php';
require '../includes/autenticarUsuario.php';
exigirLogin();

$usuario_id = $_SESSION['usuario_id'];

// Diferente de buscar_notificacoes.php (que só traz as não lidas, pro
// contador do sininho), este endpoint traz o histórico completo — a
// página de notificações precisa mostrar tudo, marcando visualmente o
// que já foi lido.
$sql = "SELECT id, mensagem, lida, DATE_FORMAT(data_criacao, '%d/%m/%Y %H:%i') as horario 
        FROM notificacoes 
        WHERE usuario_id = :usuario_id
        ORDER BY data_criacao DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute([':usuario_id' => $usuario_id]);
$notificacoes = $stmt->fetchAll(PDO::FETCH_ASSOC);

header('Content-Type: application/json');
echo json_encode($notificacoes);