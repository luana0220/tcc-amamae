<?php
require_once __DIR__ . '/../includes/gestao.php';
validarPost();

$itemId = inteiroPost('item_id');
$quantidade = inteiroPost('quantidade');
$observacao = textoPost('observacao', 255);
$lancamento = $_POST['lancamento'] ?? '';

$mapa = [
    'doacao_direta' => ['entrada', 'doacao_direta'],
    'doacao_plataforma' => ['entrada', 'doacao_plataforma'],
    'ajuste_entrada' => ['entrada', 'ajuste'],
    'ajuste_saida' => ['saida', 'ajuste'],
];

if (!$itemId) {
    redirecionar('../paginas/estoque.php');
}
$voltar = '../paginas/estoque_item.php?id=' . $itemId;

if (!isset($mapa[$lancamento])) {
    avisar('erro', 'Escolha o que aconteceu com o item.');
    redirecionar($voltar);
}
if ($quantidade === null || $quantidade < 1) {
    avisar('erro', 'Informe uma quantidade maior que zero.');
    redirecionar($voltar);
}

[$tipo, $origem] = $mapa[$lancamento];

try {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM estoque_itens WHERE id = ? AND ong_id = ? AND ativo = 1");
    $stmt->execute([$itemId, $ongId]);
    if (!(int) $stmt->fetchColumn()) {
        avisar('erro', 'Item não encontrado ou desativado.');
        redirecionar('../paginas/estoque.php');
    }

    $stmt = $pdo->prepare("INSERT INTO estoque_movimentacoes (item_id, ong_id, tipo, quantidade, origem, observacao)
                           VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$itemId, $ongId, $tipo, $quantidade, $origem, $observacao]);
    avisar('sucesso', $tipo === 'entrada' ? 'Entrada registrada.' : 'Saída registrada.');
} catch (PDOException $ex) {
    avisar('erro', mensagemBanco($ex, 'Não foi possível registrar agora. Tente de novo.'));
}
redirecionar($voltar);
