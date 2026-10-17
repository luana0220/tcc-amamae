<?php
require_once __DIR__ . '/../includes/gestao.php';
validarPost();

$id = inteiroPost('id');
if (!$id) {
    redirecionar('../paginas/maes.php');
}
if (($_POST['confirmar'] ?? '') !== '1') {
    avisar('atencao', 'Marque a caixa de confirmação para anonimizar.');
    redirecionar('../paginas/mae.php?id=' . $id);
}

try {
    $stmt = $pdo->prepare("UPDATE maes_atendidas SET anonimizada_em = NOW() WHERE id = ? AND ong_id = ? AND anonimizada_em IS NULL");
    $stmt->execute([$id, $ongId]);
    avisar('sucesso', 'Dados pessoais apagados. As entregas continuam contando nos relatórios, sem identificar a mãe.');
} catch (PDOException $ex) {
    avisar('erro', mensagemBanco($ex, 'Não foi possível anonimizar agora. Tente de novo.'));
}
redirecionar('../paginas/mae.php?id=' . $id);
