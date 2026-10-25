<?php
require_once __DIR__ . '/../includes/gestao.php';
validarPost();

$voltar = ($_POST['voltar'] ?? '') === 'recebidas' ? '../paginas/doacoesRecebidas.php' : '../paginas/doacoesPendentes.php';

$doacaoId = inteiroPost('doacao_id');
$acao = $_POST['acao'] ?? '';
$quantidade = inteiroPost('quantidade');

// item_id pode ser o id de um item do estoque ou a palavra "novo" (primeira vez que a ONG recebe este item)
$itemNovo = ($_POST['item_id'] ?? '') === 'novo';
$itemId = $itemNovo ? null : inteiroPost('item_id');
$novoNome = $itemNovo ? textoPost('novo_nome', 150) : null;
$novaCategoria = $itemNovo ? inteiroPost('novo_categoria_id') : null;
$itemCriado = false;

if (!$doacaoId || !in_array($acao, ['confirmar', 'negar'], true)) {
    avisar('erro', 'Pedido inválido.');
    redirecionar($voltar);
}

if ($acao === 'confirmar') {
    if (!$itemNovo && !$itemId) {
        avisar('erro', 'Escolha em qual item do estoque a doação entra.');
        redirecionar($voltar);
    }
    if ($itemNovo && $novoNome === null) {
        avisar('erro', 'Informe o nome do item novo.');
        redirecionar($voltar);
    }
    if ($quantidade === null || $quantidade < 1) {
        avisar('erro', 'Informe uma quantidade maior que zero.');
        redirecionar($voltar);
    }
}

try {
    $pdo->beginTransaction();

    // Trava a linha da doação até o fim da transação. Dois cliques ao mesmo tempo
    // não passam juntos por aqui.
    $stmt = $pdo->prepare("SELECT status FROM doacoes WHERE id = ? AND ong_id = ? FOR UPDATE");
    $stmt->execute([$doacaoId, $ongId]);
    $status = $stmt->fetchColumn();

    if ($status === false) {
        $pdo->rollBack();
        avisar('erro', 'Doação não encontrada.');
        redirecionar($voltar);
    }

    if ($acao === 'negar') {
        if ($status !== 'pendente') {
            $pdo->rollBack();
            avisar('atencao', 'Esta doação já foi respondida.');
            redirecionar($voltar);
        }
        $stmt = $pdo->prepare("UPDATE doacoes SET status = 'nao_realizada', data_confirmacao = NOW()
                               WHERE id = ? AND ong_id = ?");
        $stmt->execute([$doacaoId, $ongId]);
        $pdo->commit();
        avisar('sucesso', 'Doação marcada como não realizada.');
        redirecionar($voltar);
    }

    // acao = confirmar: vale para doação pendente, ou para uma já confirmada
    // antes desta tela existir e que ainda não entrou no estoque.
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM estoque_movimentacoes WHERE doacao_id = ?");
    $stmt->execute([$doacaoId]);
    if ((int) $stmt->fetchColumn() > 0) {
        $pdo->rollBack();
        avisar('atencao', 'Esta doação já foi lançada no estoque.');
        redirecionar($voltar);
    }

    if (!in_array($status, ['pendente', 'confirmada'], true)) {
        $pdo->rollBack();
        avisar('atencao', 'Esta doação já foi respondida.');
        redirecionar($voltar);
    }

    if ($itemNovo) {
        if ($novaCategoria !== null) {
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM categorias_doacoes WHERE id = ?");
            $stmt->execute([$novaCategoria]);
            if (!(int) $stmt->fetchColumn()) {
                $novaCategoria = null;
            }
        }

        // Se a ONG digitou o nome de um item que já existe, usa o existente em vez de duplicar.
        $stmt = $pdo->prepare("SELECT id, ativo FROM estoque_itens WHERE ong_id = ? AND nome = ?");
        $stmt->execute([$ongId, $novoNome]);
        $existente = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($existente && !(int) $existente['ativo']) {
            $pdo->rollBack();
            avisar('atencao', 'Já existe um item desativado com esse nome. Reative-o em Estoque ou use outro nome.');
            redirecionar($voltar);
        }

        if ($existente) {
            $itemId = (int) $existente['id'];
        } else {
            $stmt = $pdo->prepare("INSERT INTO estoque_itens (ong_id, nome, categoria_id) VALUES (?, ?, ?)");
            $stmt->execute([$ongId, $novoNome, $novaCategoria]);
            $itemId = (int) $pdo->lastInsertId();
            $itemCriado = true;
        }
    } else {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM estoque_itens WHERE id = ? AND ong_id = ? AND ativo = 1");
        $stmt->execute([$itemId, $ongId]);
        if (!(int) $stmt->fetchColumn()) {
            $pdo->rollBack();
            avisar('erro', 'Item não encontrado ou desativado.');
            redirecionar($voltar);
        }
    }

    if ($status === 'pendente') {
        $stmt = $pdo->prepare("UPDATE doacoes SET status = 'confirmada', data_confirmacao = NOW()
                               WHERE id = ? AND ong_id = ?");
        $stmt->execute([$doacaoId, $ongId]);
    }

    $stmt = $pdo->prepare("INSERT INTO estoque_movimentacoes
                               (item_id, ong_id, tipo, quantidade, origem, doacao_id, observacao)
                           VALUES (?, ?, 'entrada', ?, 'doacao_plataforma', ?, ?)");
    $stmt->execute([$itemId, $ongId, $quantidade, $doacaoId, 'Doação #' . $doacaoId]);

    $pdo->commit();
    $mensagem = $status === 'pendente'
        ? 'Doação confirmada e lançada no estoque.'
        : 'Doação lançada no estoque.';
    if ($itemCriado) {
        $mensagem .= ' Item novo cadastrado: ' . $novoNome . '.';
    }
    avisar('sucesso', $mensagem);
} catch (PDOException $ex) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    if ($ex->getCode() === '23000' && strpos($ex->getMessage(), 'uq_item_ong') !== false) {
        avisar('atencao', 'Já existe um item com esse nome. Escolha-o na lista.');
    } elseif ($ex->getCode() === '23000') {
        avisar('atencao', 'Esta doação já foi lançada no estoque.');
    } else {
        avisar('erro', mensagemBanco($ex, 'Não foi possível registrar agora. Tente de novo.'));
    }
}
redirecionar($voltar);