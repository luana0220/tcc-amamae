<?php
require_once '../includes/gestao.php';

$inicio = dataValida($_GET['inicio'] ?? '') ?? date('Y-m-d', strtotime('-90 days'));
$fim = dataValida($_GET['fim'] ?? '') ?? date('Y-m-d');
if ($inicio > $fim) {
    [$inicio, $fim] = [$fim, $inicio];
}
$busca = trim((string) ($_GET['busca'] ?? ''));

$erroBanco = false;
$entregas = [];

try {
    $sql = "SELECT e.id, e.data_entrega, e.observacoes, m.id AS mae_id, m.nome AS mae_nome,
                   GROUP_CONCAT(CONCAT(i.nome, ' (', ei.quantidade, ')') ORDER BY i.nome SEPARATOR ', ') AS itens,
                   COALESCE(SUM(ei.quantidade), 0) AS total
            FROM entregas e
            JOIN maes_atendidas m ON m.id = e.mae_id AND m.ong_id = e.ong_id
            LEFT JOIN entrega_itens ei ON ei.entrega_id = e.id
            LEFT JOIN estoque_itens i ON i.id = ei.item_id AND i.ong_id = e.ong_id
            WHERE e.ong_id = :ong AND e.data_entrega BETWEEN :inicio AND :fim";
    $params = ['ong' => $ongId, 'inicio' => $inicio, 'fim' => $fim];
    if ($busca !== '') {
        $sql .= " AND m.nome LIKE :busca";
        $params['busca'] = '%' . $busca . '%';
    }
    $sql .= " GROUP BY e.id, e.data_entrega, e.observacoes, m.id, m.nome
              ORDER BY e.data_entrega DESC, e.id DESC
              LIMIT 300";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $entregas = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $ex) {
    $erroBanco = true;
}

$totalItens = array_sum(array_column($entregas, 'total'));

gestaoInicio('Entregas', 'entregas');
?>
<div class="topo">
    <h1>Entregas</h1>
    <a class="btn btn-primary" href="entrega_nova.php">Registrar entrega</a>
</div>

<?php if ($erroBanco): ?>
    <?php avisoBanco(); ?>
<?php endif; ?>

<form class="painel filtros" method="get" action="entregas.php">
    <label for="inicio">De
        <input type="date" id="inicio" name="inicio" value="<?= e($inicio) ?>">
    </label>
    <label for="fim">Até
        <input type="date" id="fim" name="fim" value="<?= e($fim) ?>">
    </label>
    <label for="busca">Nome da mãe
        <input type="search" id="busca" name="busca" value="<?= e($busca) ?>">
    </label>
    <button type="submit" class="btn btn-primary">Filtrar</button>
</form>

<section class="painel">
    <?php if (empty($entregas)): ?>
        <p class="vazio">Nenhuma entrega neste período.</p>
    <?php else: ?>
        <table class="tabela">
            <thead>
                <tr>
                    <th scope="col">Data</th>
                    <th scope="col">Mãe</th>
                    <th scope="col">Itens</th>
                    <th scope="col" class="num">Total</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($entregas as $ent): ?>
                    <tr>
                        <td data-rotulo="Data"><?= e(dataBr($ent['data_entrega'])) ?></td>
                        <td data-rotulo="Mãe"><a href="mae.php?id=<?= (int) $ent['mae_id'] ?>"><?= e($ent['mae_nome']) ?></a></td>
                        <td data-rotulo="Itens"><?= e($ent['itens']) ?><?= $ent['observacoes'] ? '. ' . e($ent['observacoes']) : '' ?></td>
                        <td data-rotulo="Total" class="num"><?= numeroBr($ent['total']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <p class="dica"><?= count($entregas) ?> <?= count($entregas) === 1 ? 'entrega' : 'entregas' ?>, <?= numeroBr($totalItens) ?> itens no período</p>
    <?php endif; ?>
</section>
<?php gestaoFim(); ?>
