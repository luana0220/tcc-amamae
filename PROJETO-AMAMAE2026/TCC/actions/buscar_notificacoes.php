<?php
session_start();
require '../config/conexao.php';

$usuario_id = $_SESSION['usuario_id'] ?? 0;

$sql = "SELECT id, mensagem, DATE_FORMAT(data_criacao, '%d/%m %H:%i') as horario 
        FROM notificacoes 
        WHERE usuario_id = :usuario_id AND lida = 0
        ORDER BY data_criacao DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute([':usuario_id' => $usuario_id]);
$notificacoes = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($notificacoes);
?>