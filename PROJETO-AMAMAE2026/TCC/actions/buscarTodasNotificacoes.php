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
$stmtTipo = $pdo->prepare("SELECT tipo FROM usuarios WHERE id = ?");
$stmtTipo->execute([$usuario_id]);
$usuario_tipo = $stmtTipo->fetchColumn();

$sql = "SELECT n.id, n.mensagem, n.lida, DATE_FORMAT(n.data_criacao, '%d/%m/%Y %H:%i') as horario,
               n.remetente_id, pr.nome AS remetente_nome, ur.tipo AS remetente_tipo
        FROM notificacoes n
        LEFT JOIN usuarios ur ON ur.id = n.remetente_id
        LEFT JOIN perfis pr ON pr.usuario_id = n.remetente_id
        WHERE n.usuario_id = :usuario_id
        ORDER BY n.data_criacao DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute([':usuario_id' => $usuario_id]);
$notificacoes = array_map(function ($notificacao) use ($usuario_id, $usuario_tipo) {
    $remetente_id = $notificacao['remetente_id'] !== null ? (int) $notificacao['remetente_id'] : null;
    $par = [$usuario_tipo, $notificacao['remetente_tipo']];
    $notificacao['remetente_id'] = $remetente_id;
    $notificacao['chat_permitido'] = $remetente_id !== null
        && $remetente_id !== (int) $usuario_id
        && $notificacao['remetente_tipo'] !== null
        && !in_array($par, [['mae', 'doador'], ['doador', 'mae']], true);
    return $notificacao;
}, $stmt->fetchAll(PDO::FETCH_ASSOC));

header('Content-Type: application/json');
echo json_encode($notificacoes);