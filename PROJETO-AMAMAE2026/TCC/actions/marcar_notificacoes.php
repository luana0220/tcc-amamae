<?php
session_start();
require '../config/conexao.php';
require_once '../includes/csrf.php';

if (!isset($_SESSION['usuario_id'])) {
    exit("Não autenticado");
}

csrf_exigir('json');

$usuario_id = $_SESSION['usuario_id'];

$sql = "UPDATE notificacoes SET lida = 1 WHERE usuario_id = :usuario_id AND lida = 0";
$stmt = $pdo->prepare($sql);
$stmt->execute([':usuario_id' => $usuario_id]);

echo json_encode(["status" => "ok"]);
?>