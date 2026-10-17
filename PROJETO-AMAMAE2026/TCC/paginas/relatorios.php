<?php
require_once '../includes/gestao.php';
require_once '../includes/relatoriosGestao.php';

[$inicio, $fim] = periodoRelatorio();
$erroBanco = false;
$recebido = [];
$familias = [];
$maisDoados = [];

try {
    $recebido = relatorioRecebido($pdo, $ongId, $inicio, $fim);
    $familias = relatorioPorFamilia($pdo, $ongId, $inicio, $fim);
    $maisDoados = relatorioMaisDoados($pdo, $ongId, $inicio, $fim);
} catch (PDOException $ex) {
    $erroBanco = true;
}

$totalRecebido = array_sum(array_column($recebido, 'recebido'));
$totalEntregue = array_sum(array_column($familias, 'total'));
$query = http_build_query(['inicio' => $inicio, 'fim' => $fim]);

gestaoInicio('Relatórios', 'relatorios');
?>
<div class="topo">
    <h1>Relatórios</h1>
    <button type="button" class="btn btn-outline nao-imprimir" onclick="window.print()">Imprimir</button>
</div>
<p class="so-impressao"><?= e($ongNome) ?>. Período de <?= e(dataBr($inicio)) ?> a <?= e(dataBr($fim)) ?>.</p>

<?php if ($erroBanco): ?>
    <?php avisoBanco(); ?>
<?php endif; ?>

<form class="painel filtros nao-imprimir" method="get" action="relatorios.php">
    <label for="inicio">Data de início
        <input type="date" id="inicio" name="inicio" value="<?= e($inicio) ?>" required>
    </label>
    <label for="fim">Data de fim
        <input type="date" id="fim" name="fim" value="<?= e($fim) ?>" required>
    </label>
    <button type="submit" class="btn btn-primary">Ver relatório</button>
</form>

<section class="painel">
    <h2>Resumo do período</h2>
    <p><strong>Itens recebidos em doação:</strong> <?= numeroBr($totalRecebido) ?></p>
    <p><strong>Itens entregues às mães:</strong> <?= numeroBr($totalEntregue) ?></p>
    <p><strong>Famílias atendidas com entrega:</strong> <?= numeroBr(count($familias)) ?></p>
</section>

<section class="painel">
    <div class="topo">
        <h2>Recebido no período</h2>
        <a class="btn btn-sm btn-outline nao-imprimir" href="../actions/gestao_relatorio_csv.php?tipo=recebido&amp;<?= e($query) ?>">Exportar CSV</a>
    </div>
    <p class="dica">Doações que entraram no estoque, por mês e origem. Correções de estoque não contam.</p>
    <?php if (empty($recebido)): ?>
        <p class="vazio">Nenhuma doação registrada neste período.</p>
    <?php else: ?>
        <table class="tabela">
            <thead>
                <tr>
                    <th scope="col">Mês</th>
                    <th scope="col">Origem</th>
                    <th scope="col" class="num">Quantidade</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($recebido as $linha): ?>
                    <tr>
                        <td data-rotulo="Mês"><?= e(mesBr($linha['mes'])) ?></td>
                        <td data-rotulo="Origem"><?= e(GESTAO_ORIGENS[$linha['origem']] ?? $linha['origem']) ?></td>
                        <td data-rotulo="Quantidade" class="num"><?= numeroBr($linha['recebido']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <th scope="row" colspan="2">Total</th>
                    <th class="num"><?= numeroBr($totalRecebido) ?></th>
                </tr>
            </tfoot>
        </table>
    <?php endif; ?>
</section>

<section class="painel">
    <div class="topo">
        <h2>Entregue por família</h2>
        <a class="btn btn-sm btn-outline nao-imprimir" href="../actions/gestao_relatorio_csv.php?tipo=familias&amp;<?= e($query) ?>">Exportar CSV</a>
    </div>
    <?php if (empty($familias)): ?>
        <p class="vazio">Nenhuma entrega neste período.</p>
    <?php else: ?>
        <table class="tabela">
            <thead>
                <tr>
                    <th scope="col">Mãe</th>
                    <th scope="col" class="num">Entregas</th>
                    <th scope="col" class="num">Itens</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($familias as $linha): ?>
                    <tr>
                        <td data-rotulo="Mãe"><?= e($linha['nome']) ?></td>
                        <td data-rotulo="Entregas" class="num"><?= numeroBr($linha['entregas']) ?></td>
                        <td data-rotulo="Itens" class="num"><?= numeroBr($linha['total']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <th scope="row">Total</th>
                    <th class="num"><?= numeroBr(array_sum(array_column($familias, 'entregas'))) ?></th>
                    <th class="num"><?= numeroBr($totalEntregue) ?></th>
                </tr>
            </tfoot>
        </table>
    <?php endif; ?>
</section>

<section class="painel">
    <div class="topo">
        <h2>Itens mais doados</h2>
        <a class="btn btn-sm btn-outline nao-imprimir" href="../actions/gestao_relatorio_csv.php?tipo=itens&amp;<?= e($query) ?>">Exportar CSV</a>
    </div>
    <p class="dica">Os 10 itens que mais chegaram no período.</p>
    <?php if (empty($maisDoados)): ?>
        <p class="vazio">Nenhuma doação registrada neste período.</p>
    <?php else: ?>
        <table class="tabela">
            <thead>
                <tr>
                    <th scope="col">Item</th>
                    <th scope="col">Categoria</th>
                    <th scope="col" class="num">Recebido</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($maisDoados as $linha): ?>
                    <tr>
                        <td data-rotulo="Item"><?= e($linha['nome']) ?></td>
                        <td data-rotulo="Categoria"><?= e($linha['categoria']) ?: '-' ?></td>
                        <td data-rotulo="Recebido" class="num"><?= numeroBr($linha['total']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</section>
<?php gestaoFim(); ?>
