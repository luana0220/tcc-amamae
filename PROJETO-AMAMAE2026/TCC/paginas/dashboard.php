<?php
require_once '../includes/gestao.php';

$erroBanco = false;
$numeros = ['maes' => 0, 'itens' => 0, 'tipos' => 0, 'alertas' => 0, 'entregas' => 0, 'pendentes' => 0];
$baixos = [];
$vencendo = [];
$ultimasEntregas = [];

$inicioMes = date('Y-m-01');
$inicioProximoMes = date('Y-m-01', strtotime('first day of next month'));

try {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM maes_atendidas WHERE ong_id = ? AND ativa = 1");
    $stmt->execute([$ongId]);
    $numeros['maes'] = (int) $stmt->fetchColumn();

    $stmt = $pdo->prepare("SELECT COALESCE(SUM(quantidade_atual), 0) AS total, COUNT(*) AS tipos FROM estoque_itens WHERE ong_id = ? AND ativo = 1");
    $stmt->execute([$ongId]);
    $linha = $stmt->fetch(PDO::FETCH_ASSOC);
    $numeros['itens'] = (int) $linha['total'];
    $numeros['tipos'] = (int) $linha['tipos'];

    $stmt = $pdo->prepare("SELECT id, nome, quantidade_atual, estoque_minimo FROM v_estoque_baixo WHERE ong_id = ? ORDER BY quantidade_atual ASC, nome ASC");
    $stmt->execute([$ongId]);
    $baixos = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $numeros['alertas'] = count($baixos);

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM entregas WHERE ong_id = ? AND data_entrega >= ? AND data_entrega < ?");
    $stmt->execute([$ongId, $inicioMes, $inicioProximoMes]);
    $numeros['entregas'] = (int) $stmt->fetchColumn();

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM doacoes WHERE ong_id = ? AND status = 'pendente'");
    $stmt->execute([$ongId]);
    $numeros['pendentes'] = (int) $stmt->fetchColumn();

    $stmt = $pdo->prepare("SELECT id, nome, quantidade_atual, validade, dias_para_vencer FROM v_estoque_vencendo
                           WHERE ong_id = ? ORDER BY validade ASC");
    $stmt->execute([$ongId]);
    $vencendo = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $stmt = $pdo->prepare("SELECT e.id, e.data_entrega, m.id AS mae_id, m.nome, m.cidade,
                                  (SELECT COALESCE(SUM(ei.quantidade), 0) FROM entrega_itens ei WHERE ei.entrega_id = e.id) AS total_itens
                           FROM entregas e
                           JOIN maes_atendidas m ON m.id = e.mae_id AND m.ong_id = e.ong_id
                           WHERE e.ong_id = ?
                           ORDER BY e.data_entrega DESC, e.id DESC
                           LIMIT 5");
    $stmt->execute([$ongId]);
    $ultimasEntregas = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $ex) {
    $erroBanco = true;
}

$meses = ['janeiro', 'fevereiro', 'março', 'abril', 'maio', 'junho', 'julho', 'agosto', 'setembro', 'outubro', 'novembro', 'dezembro'];
$semana = ['domingo', 'segunda-feira', 'terça-feira', 'quarta-feira', 'quinta-feira', 'sexta-feira', 'sábado'];
$hojeExtenso = $semana[(int) date('w')] . ', ' . date('j') . ' de ' . $meses[(int) date('n') - 1] . ' de ' . date('Y');
$totalAlertas = count($baixos) + count($vencendo);

gestaoInicio('Gestão da ONG', 'dashboard');
?>
<h1>Gestão da ONG</h1>

<?php if ($erroBanco): ?>
    <?php avisoBanco(); ?>
<?php endif; ?>

<section class="numeros" aria-label="Números da ONG">
    <a class="numero numero-vinho" href="maes.php">
        <strong><?= numeroBr($numeros['maes']) ?></strong>
        <span>Mães ativas</span>
    </a>
    <a class="numero numero-sucesso" href="estoque.php">
        <strong><?= numeroBr($numeros['itens']) ?></strong>
        <span>Itens em estoque</span>
    </a>
    <a class="numero <?= $numeros['alertas'] > 0 ? 'numero-perigo' : 'numero-sucesso' ?>" href="estoque.php?filtro=baixo">
        <strong><?= numeroBr($numeros['alertas']) ?></strong>
        <span>Itens com estoque baixo</span>
    </a>
    <a class="numero numero-info" href="entregas.php">
        <strong><?= numeroBr($numeros['entregas']) ?></strong>
        <span>Entregas no mês</span>
    </a>
    <a class="numero numero-aviso" href="doacoesPendentes.php">
        <strong><?= numeroBr($numeros['pendentes']) ?></strong>
        <span>Doações pendentes</span>
    </a>
</section>

<section class="painel">
    <h2>Alertas</h2>
    <?php if ($totalAlertas === 0): ?>
        <p>Nenhum alerta. O estoque está acima do mínimo e nada está perto de vencer.</p>
    <?php else: ?>
        <ul class="lista">
            <?php foreach ($baixos as $item): ?>
                <li class="alerta-perigo">
                    <p><strong>Estoque baixo:</strong> <?= e($item['nome']) ?>, restam <?= numeroBr($item['quantidade_atual']) ?> (mínimo <?= numeroBr($item['estoque_minimo']) ?>).</p>
                    <a href="estoque_item.php?id=<?= (int) $item['id'] ?>#movimentar">Registrar entrada</a>
                </li>
            <?php endforeach; ?>
            <?php foreach ($vencendo as $item): ?>
                <li class="<?= (int) $item['dias_para_vencer'] < 0 ? 'alerta-perigo' : 'alerta-aviso' ?>">
                    <p><strong><?= (int) $item['dias_para_vencer'] < 0 ? 'Vencido' : 'Vence em ' . (int) $item['dias_para_vencer'] . ' dias' ?>:</strong> <?= e($item['nome']) ?>, validade <?= e(dataBr($item['validade'])) ?>.</p>
                    <a href="estoque_item.php?id=<?= (int) $item['id'] ?>">Ver item</a>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</section>

<section class="painel">
    <h2>Últimas entregas</h2>
    <?php if (empty($ultimasEntregas)): ?>
        <p>Nenhuma entrega registrada ainda.</p>
    <?php else: ?>
        <ul class="lista">
            <?php foreach ($ultimasEntregas as $ent): ?>
                <li>
                    <p><strong><?= e(dataBr($ent['data_entrega'])) ?>:</strong> <?= e($ent['nome']) ?>, <?= numeroBr($ent['total_itens']) ?> itens</p>
                    <a href="mae.php?id=<?= (int) $ent['mae_id'] ?>">Ver mãe</a>
                </li>
            <?php endforeach; ?>
        </ul>
        <p class="dica"><a href="entregas.php">Ver todas as entregas</a></p>
    <?php endif; ?>
</section>
<?php gestaoFim(); ?>
