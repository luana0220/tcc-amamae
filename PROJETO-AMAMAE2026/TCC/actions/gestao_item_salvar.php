<?php
require_once __DIR__ . '/../includes/gestao.php';
validarPost();

$id = inteiroPost('id');
$nome = textoPost('nome', 150);
$categoria = inteiroPost('categoria_id');
$minimo = inteiroPost('estoque_minimo');
$validadeTexto = textoPost('validade', 10);
$validade = dataValida($validadeTexto);
$inicial = inteiroPost('quantidade_inicial') ?? 0;
$ativo = isset($_POST['ativo']) ? 1 : 0;

$voltar = $id ? '../paginas/estoque_form.php?id=' . $id : '../paginas/estoque_form.php';
$dadosForm = [
    'nome' => $nome, 'categoria_id' => $categoria, 'estoque_minimo' => $minimo,
    'validade' => $validadeTexto, 'quantidade_inicial' => $inicial, 'ativo' => $ativo,
];

$erros = [];
if ($nome === null) {
    $erros[] = 'Informe o nome do item.';
}
if ($minimo === null || $minimo < 0) {
    $erros[] = 'O mínimo precisa ser um número igual ou maior que zero.';
}
if ($validadeTexto !== null && $validade === null) {
    $erros[] = 'A data de validade não é válida.';
}
if ($inicial < 0) {
    $erros[] = 'A quantidade inicial não pode ser negativa.';
}
if ($erros) {
    $_SESSION['gestao_form_item'] = $dadosForm;
    avisar('erro', implode(' ', $erros));
    redirecionar($voltar);
}

try {
    if ($categoria !== null) {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM categorias_doacoes WHERE id = ?");
        $stmt->execute([$categoria]);
        if (!(int) $stmt->fetchColumn()) {
            $categoria = null;
        }
    }

    if ($id) {
        $stmt = $pdo->prepare("UPDATE estoque_itens SET nome = ?, categoria_id = ?, estoque_minimo = ?, validade = ?, ativo = ?
                               WHERE id = ? AND ong_id = ?");
        $stmt->execute([$nome, $categoria, $minimo, $validade, $ativo, $id, $ongId]);
        avisar('sucesso', 'Item atualizado.');
    } else {
        $pdo->beginTransaction();
        $stmt = $pdo->prepare("INSERT INTO estoque_itens (ong_id, nome, categoria_id, estoque_minimo, validade)
                               VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$ongId, $nome, $categoria, $minimo, $validade]);
        $id = (int) $pdo->lastInsertId();
        if ($inicial > 0) {
            $stmt = $pdo->prepare("INSERT INTO estoque_movimentacoes (item_id, ong_id, tipo, quantidade, origem, observacao)
                                   VALUES (?, ?, 'entrada', ?, 'ajuste', 'Saldo inicial')");
            $stmt->execute([$id, $ongId, $inicial]);
        }
        $pdo->commit();
        avisar('sucesso', 'Item cadastrado.');
    }
    redirecionar('../paginas/estoque_item.php?id=' . $id);
} catch (PDOException $ex) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    $_SESSION['gestao_form_item'] = $dadosForm;
    if ($ex->getCode() === '23000') {
        avisar('erro', 'Já existe um item com esse nome no seu estoque.');
    } else {
        avisar('erro', mensagemBanco($ex, 'Não foi possível salvar agora. Tente de novo ou peça ajuda à equipe técnica.'));
    }
    redirecionar($voltar);
}
