<?php
require_once __DIR__ . '/../includes/gestao.php';
validarPost();

$id = inteiroPost('id');
$ativa = ($_POST['ativa'] ?? '') === '1' ? 1 : 0;

if (!$id) {
    redirecionar('../paginas/maes.php');
}

try {
    $stmt = $pdo->prepare("UPDATE maes_atendidas SET ativa = ? WHERE id = ? AND ong_id = ?");
    $stmt->execute([$ativa, $id, $ongId]);
    avisar('sucesso', $ativa ? 'Cadastro reativado.' : 'Cadastro desativado. O histórico continua guardado.');
} catch (PDOException $ex) {
    avisar('erro', mensagemBanco($ex, 'Não foi possível mudar a situação agora. Tente de novo.'));
}
redirecionar('../paginas/mae.php?id=' . $id);
