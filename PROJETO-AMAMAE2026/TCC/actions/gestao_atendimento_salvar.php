<?php
require_once __DIR__ . '/../includes/gestao.php';
validarPost();

$maeId = inteiroPost('mae_id');
$membroId = inteiroPost('membro_id');
$dataTexto = textoPost('data_atendimento', 10);
$data = dataValida($dataTexto);
$tipo = $_POST['tipo'] ?? '';
$descricao = textoPost('descricao', 5000);

$_SESSION['gestao_form_atendimento'] = [
    'mae_id' => $maeId, 'membro_id' => $membroId, 'data_atendimento' => $dataTexto,
    'tipo' => is_string($tipo) ? $tipo : '', 'descricao' => $descricao,
];
$voltar = '../paginas/atendimentos.php' . ($maeId ? '?mae=' . $maeId : '') . '#novo';

$erros = [];
if (!$maeId) {
    $erros[] = 'Escolha a mãe.';
}
if (!$data) {
    $erros[] = 'Informe uma data válida.';
} elseif ($data > date('Y-m-d')) {
    $erros[] = 'A data não pode ser no futuro.';
}
if (!is_string($tipo) || !isset(GESTAO_TIPOS_ATENDIMENTO[$tipo]) || $tipo === 'entrega') {
    $erros[] = 'Escolha o tipo de atendimento.';
}
if ($erros) {
    avisar('erro', implode(' ', $erros));
    redirecionar($voltar);
}

try {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM maes_atendidas WHERE id = ? AND ong_id = ? AND anonimizada_em IS NULL");
    $stmt->execute([$maeId, $ongId]);
    if (!(int) $stmt->fetchColumn()) {
        avisar('erro', 'Mãe não encontrada.');
        redirecionar($voltar);
    }

    if ($membroId) {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM ong_membros WHERE id = ? AND ong_id = ?");
        $stmt->execute([$membroId, $ongId]);
        if (!(int) $stmt->fetchColumn()) {
            $membroId = null;
        }
    }

    $stmt = $pdo->prepare("INSERT INTO atendimentos (ong_id, mae_id, membro_id, data_atendimento, tipo, descricao)
                           VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$ongId, $maeId, $membroId, $data, $tipo, $descricao]);
    unset($_SESSION['gestao_form_atendimento']);
    avisar('sucesso', 'Atendimento registrado.');
    redirecionar('../paginas/mae.php?id=' . $maeId);
} catch (PDOException $ex) {
    avisar('erro', mensagemBanco($ex, 'Não foi possível salvar o atendimento agora. Tente de novo.'));
    redirecionar($voltar);
}
