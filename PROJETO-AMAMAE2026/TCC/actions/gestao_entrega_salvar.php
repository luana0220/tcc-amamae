<?php
require_once __DIR__ . '/../includes/gestao.php';
validarPost();

$maeId = inteiroPost('mae_id');
$membroId = inteiroPost('membro_id');
$dataEntrega = dataValida(textoPost('data_entrega', 10));
$observacoes = textoPost('observacoes', 2000);

$quantidades = [];
foreach ((array) ($_POST['qtd'] ?? []) as $itemId => $qtd) {
    $itemId = filter_var($itemId, FILTER_VALIDATE_INT);
    $qtd = trim((string) $qtd);
    if ($itemId === false || $qtd === '') {
        continue;
    }
    $qtd = filter_var($qtd, FILTER_VALIDATE_INT);
    if ($qtd === false || $qtd < 0) {
        $quantidades = null;
        break;
    }
    if ($qtd > 0) {
        $quantidades[$itemId] = $qtd;
    }
}

$_SESSION['gestao_form_entrega'] = [
    'mae_id' => $maeId,
    'membro_id' => $membroId,
    'data_entrega' => $_POST['data_entrega'] ?? '',
    'observacoes' => $observacoes,
    'qtd' => array_map('strval', (array) ($_POST['qtd'] ?? [])),
];
$voltar = '../paginas/entrega_nova.php';

$erros = [];
if (!$maeId) {
    $erros[] = 'Escolha a mãe.';
}
if (!$dataEntrega) {
    $erros[] = 'Informe uma data válida.';
} elseif ($dataEntrega > date('Y-m-d')) {
    $erros[] = 'A data da entrega não pode ser no futuro.';
}
if ($quantidades === null) {
    $erros[] = 'As quantidades precisam ser números inteiros.';
} elseif (empty($quantidades)) {
    $erros[] = 'Preencha a quantidade de pelo menos um item.';
}
if ($erros) {
    avisar('erro', implode(' ', $erros));
    redirecionar($voltar);
}

try {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM maes_atendidas WHERE id = ? AND ong_id = ? AND ativa = 1 AND anonimizada_em IS NULL");
    $stmt->execute([$maeId, $ongId]);
    if (!(int) $stmt->fetchColumn()) {
        avisar('erro', 'Mãe não encontrada ou desativada.');
        redirecionar($voltar);
    }

    if ($membroId) {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM ong_membros WHERE id = ? AND ong_id = ?");
        $stmt->execute([$membroId, $ongId]);
        if (!(int) $stmt->fetchColumn()) {
            $membroId = null;
        }
    }

    $ids = array_keys($quantidades);
    $marcadores = implode(',', array_fill(0, count($ids), '?'));
    $stmt = $pdo->prepare("SELECT nome, ativo, (validade IS NOT NULL AND validade < CURDATE()) AS vencido
                           FROM estoque_itens
                           WHERE ong_id = ? AND id IN ($marcadores) AND (ativo = 0 OR (validade IS NOT NULL AND validade < CURDATE()))
                           ORDER BY nome");
    $stmt->execute(array_merge([$ongId], $ids));
    $bloqueados = $stmt->fetchAll(PDO::FETCH_ASSOC);
    if ($bloqueados) {
        $vencidos = array_column(array_filter($bloqueados, fn($b) => (int) $b['vencido']), 'nome');
        $inativos = array_column(array_filter($bloqueados, fn($b) => !(int) $b['vencido']), 'nome');
        $mensagens = [];
        if ($vencidos) {
            $mensagens[] = 'Não é possível entregar item vencido: ' . implode(', ', $vencidos) . '.';
        }
        if ($inativos) {
            $mensagens[] = 'Não é possível entregar item desativado: ' . implode(', ', $inativos) . '.';
        }
        avisar('erro', implode(' ', $mensagens));
        redirecionar($voltar);
    }

    $pdo->beginTransaction();

    $stmt = $pdo->prepare("INSERT INTO entregas (ong_id, mae_id, data_entrega, observacoes) VALUES (?, ?, ?, ?)");
    $stmt->execute([$ongId, $maeId, $dataEntrega, $observacoes]);
    $entregaId = (int) $pdo->lastInsertId();

    $stmtItem = $pdo->prepare("INSERT INTO entrega_itens (entrega_id, item_id, quantidade) VALUES (?, ?, ?)");
    foreach ($quantidades as $itemId => $qtd) {
        $stmtItem->execute([$entregaId, $itemId, $qtd]);
    }

    $stmt = $pdo->prepare("INSERT INTO atendimentos (ong_id, mae_id, membro_id, entrega_id, data_atendimento, tipo, descricao)
                           VALUES (?, ?, ?, ?, ?, 'entrega', ?)");
    $stmt->execute([$ongId, $maeId, $membroId, $entregaId, $dataEntrega, $observacoes]);

    $pdo->commit();
    unset($_SESSION['gestao_form_entrega']);
    avisar('sucesso', 'Entrega registrada. O estoque já foi atualizado.');
    redirecionar('../paginas/mae.php?id=' . $maeId);
} catch (PDOException $ex) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    avisar('erro', mensagemBanco($ex, 'Não foi possível registrar a entrega agora. Tente de novo.'));
    redirecionar($voltar);
}
