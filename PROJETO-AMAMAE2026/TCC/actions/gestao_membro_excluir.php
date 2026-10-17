<?php
require_once __DIR__ . '/../includes/gestao.php';
validarPost();

$id = inteiroPost('id');
if (!$id || ($_POST['confirmar'] ?? '') !== '1') {
    avisar('atencao', 'Marque "Confirmo" para excluir.');
    redirecionar('../paginas/equipe.php');
}

try {
    $stmt = $pdo->prepare("DELETE FROM ong_membros WHERE id = ? AND ong_id = ?");
    $stmt->execute([$id, $ongId]);
    avisar('sucesso', 'Pessoa removida da equipe.');
} catch (PDOException $ex) {
    avisar('erro', mensagemBanco($ex, 'Não foi possível excluir agora. Tente de novo.'));
}
redirecionar('../paginas/equipe.php');
