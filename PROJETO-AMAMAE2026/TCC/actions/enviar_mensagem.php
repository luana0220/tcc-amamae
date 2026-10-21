<?php
session_start();
require '../config/conexao.php';

if (!isset($_SESSION['usuario_id'])) {
    exit('Não autenticado');
}

$remetente_id = $_SESSION['usuario_id'];
$destinatario_id = $_POST['destinatario_id'] ?? null;
$mensagem = trim($_POST['mensagem'] ?? '');

if (!$destinatario_id || !$mensagem) {
    exit('Mensagem inválida');
}

$stmt = $pdo->prepare("SELECT tipo FROM usuarios WHERE id = ?");
$stmt->execute([$remetente_id]);
$remetenteTipo = $stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT tipo FROM usuarios WHERE id = ?");
$stmt->execute([$destinatario_id]);
$destinatarioTipo = $stmt->fetchColumn();

if (($remetenteTipo === 'mae' && $destinatarioTipo === 'doador') ||
    ($remetenteTipo === 'doador' && $destinatarioTipo === 'mae')) {
    exit('Comunicação não permitida');
}

$stmt = $pdo->prepare("INSERT INTO mensagens (remetente_id, destinatario_id, mensagem) VALUES (?, ?, ?)");
$stmt->execute([$remetente_id, $destinatario_id, $mensagem]);

$sql = "INSERT INTO notificacoes (usuario_id, remetente_id, mensagem) VALUES (:usuario_id, :remetente_id, :mensagem)";
$stmt = $pdo->prepare($sql);
$stmt->execute([
    ':usuario_id' => $destinatario_id,
    ':remetente_id' => $remetente_id,
    ':mensagem'   => "Você recebeu uma nova mensagem no chat!"
]);

echo "ok";

?>
