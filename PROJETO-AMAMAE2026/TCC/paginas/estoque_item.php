<?php
require_once '../includes/gestao.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    redirecionar('estoque.php');
}

$erroBanco = false;
$item = null;
$movimentos = [];

try {
    $stmt = $pdo->prepare("SELECT i.*, c.nome AS categoria FROM estoque_itens i
                           LEFT JOIN categorias_doacoes c ON c.id = i.categoria_id
                           WHERE i.id = ? AND i.ong_id = ?");
    $stmt->execute([$id, $ongId]);
    $item = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$item) {
        avisar('erro', 'Item não encontrado.');
        redirecionar('estoque.php');
    }

    $stmt = $pdo->prepare("SELECT mv.id, mv.tipo, mv.quantidade, mv.origem, mv.observacao, mv.criado_em, mv.entrega_id,
                                  m.id AS mae_id, m.nome AS mae_nome
                           FROM estoque_movimentacoes mv
                           LEFT JOIN entregas e ON e.id = mv.entrega_id AND e.ong_id = mv.ong_id
                           LEFT JOIN maes_atendidas m ON m.id = e.mae_id AND m.ong_id = mv.ong_id
                           WHERE mv.item_id = ? AND mv.ong_id = ?
                           ORDER BY mv.criado_em DESC, mv.id DESC
                           LIMIT 200");
    $stmt->execute([$id, $ongId]);
    $movimentos = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $ex) {
    $erroBanco = true;
}

$lancamentos = [
    'doacao_direta' => 'Chegou doação (entrada)',
    'doacao_plataforma' => 'Chegou doação pela plataforma (entrada)',
    'ajuste_entrada' => 'Correção: somar ao estoque (entrada)',
    'ajuste_saida' => 'Perda, vencimento ou correção (saída)',
];

gestaoInicio($item['nome'] ?? 'Item do estoque', 'estoque');
?>
<?php if (!$item): ?>
    <?php avisoBanco(); ?>
<?php else: ?>
    <?php
    $baixo = (int) $item['quantidade_atual'] < (int) $item['estoque_minimo'];
    $sitValidade = situacaoValidade($item['validade'] ?? null);
    ?>
    <a href="estoque.php" class="btn-voltar"><span class="btn-voltar__icone" aria-hidden="true">←</span> Voltar para estoque</a>
    <h1><?= e($item['nome']) ?></h1>

    <?php if ($erroBanco): ?>
        <?php avisoBanco(); ?>
    <?php endif; ?>

    <section class="painel">
        <p><strong>Saldo atual:</strong> <?= numeroBr($item['quantidade_atual']) ?>
            <?php if ($baixo && (int) $item['ativo']): ?>
                <span class="badge badge-perigo">Estoque baixo</span>
            <?php endif; ?>
        </p>
        <p><strong>Mínimo:</strong> <?= numeroBr($item['estoque_minimo']) ?></p>
        <p><strong>Categoria:</strong> <?= e($item['categoria']) ?: '-' ?></p>
        <p><strong>Validade:</strong> <?= !empty($item['validade']) ? e(dataBr($item['validade'])) : '-' ?>
            <?php if ($sitValidade === 'vencido'): ?>
                <span class="badge badge-perigo">Vencido</span>
            <?php elseif ($sitValidade === 'vencendo'): ?>
                <span class="badge badge-aviso">Vence logo</span>
            <?php endif; ?>
        </p>
        <p><strong>Situação:</strong> <?= (int) $item['ativo'] ? 'em uso' : 'desativado' ?></p>
        <div class="acoes">
            <a class="btn btn-outline" href="estoque_form.php?id=<?= (int) $id ?>">Editar item</a>
        </div>
    </section>

    <?php if ($sitValidade === 'vencido' && (int) $item['quantidade_atual'] > 0): ?>
        <div class="alert alert-danger">Item vencido: registre uma saída de ajuste para descartar.</div>
    <?php endif; ?>

    <?php if ((int) $item['ativo']): ?>
        <form class="painel form-gestao" id="movimentar" method="post" action="../actions/gestao_movimentacao.php">
            <h2>Registrar entrada ou saída</h2>
            <p class="dica">Entregas a mães são descontadas sozinhas. Um lançamento não pode ser apagado: se errar, faça uma correção.</p>
            <?= campoCsrf() ?>
            <input type="hidden" name="item_id" value="<?= (int) $id ?>">
            <div class="campos">
                <label for="lancamento">O que aconteceu?
                    <select id="lancamento" name="lancamento" required>
                        <?php foreach ($lancamentos as $valor => $rotulo): ?>
                            <option value="<?= e($valor) ?>"><?= e($rotulo) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label for="quantidade">Quantidade
                    <input type="number" id="quantidade" name="quantidade" min="1" step="1" required>
                </label>
            </div>
            <label for="observacao">Observação
                <input type="text" id="observacao" name="observacao" maxlength="255">
            </label>
            <div class="acoes">
                <button type="submit" class="btn btn-primary">Registrar</button>
            </div>
        </form>
    <?php else: ?>
        <div class="alert alert-warning">Item desativado. Edite o item e marque "Item em uso" para voltar a movimentar.</div>
    <?php endif; ?>

    <section class="painel">
        <h2>Histórico</h2>
        <?php if (empty($movimentos)): ?>
            <p class="vazio">Nenhuma entrada ou saída registrada.</p>
        <?php else: ?>
            <ul class="lista">
                <?php foreach ($movimentos as $mv): ?>
                    <li>
                        <p><strong><?= e(date('d/m/Y H:i', strtotime($mv['criado_em']))) ?>:</strong>
                            <?php if ($mv['tipo'] === 'entrada'): ?><span class="badge badge-sucesso">Entrada</span><?php else: ?><span class="badge badge-perigo">Saída</span><?php endif; ?> de <?= numeroBr($mv['quantidade']) ?>,
                            <?= e(GESTAO_ORIGENS[$mv['origem']] ?? $mv['origem']) ?><?php if ($mv['mae_id']): ?> para <a href="mae.php?id=<?= (int) $mv['mae_id'] ?>"><?= e($mv['mae_nome']) ?></a><?php endif; ?><?= $mv['observacao'] ? '. ' . e($mv['observacao']) : '' ?>
                        </p>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>
<?php endif; ?>
<?php gestaoFim(); ?>
