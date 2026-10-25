<?php
session_start();
require '../config/conexao.php';
require_once '../includes/csrf.php';

if (!isset($_SESSION['usuario_id'])) {
    exit('Não autenticado');
}

csrf_exigir();

$remetente_id = (int) $_SESSION['usuario_id'];
$destinatario_id = filter_var($_POST['destinatario_id'] ?? null, FILTER_VALIDATE_INT);
$mensagem = trim((string) ($_POST['mensagem'] ?? ''));

if (!$destinatario_id || $mensagem === '' || $destinatario_id === $remetente_id) {
    exit('Mensagem inválida');
}
if (mb_strlen($mensagem) > 2000) {
    exit('Mensagem muito longa (máximo de 2000 caracteres).');
}

$stmt = $pdo->prepare("SELECT tipo FROM usuarios WHERE id = ?");
$stmt->execute([$remetente_id]);
$remetenteTipo = $stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT tipo FROM usuarios WHERE id = ?");
$stmt->execute([$destinatario_id]);
$destinatarioTipo = $stmt->fetchColumn();

if ($destinatarioTipo === false) {
    exit('Destinatário não encontrado');
}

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
