<?php
require_once '../includes/gestao.php';

$busca = trim((string) ($_GET['busca'] ?? ''));
$filtro = $_GET['filtro'] ?? 'ativos';
if (!in_array($filtro, ['ativos', 'baixo', 'validade', 'inativos'], true)) {
    $filtro = 'ativos';
}
$categoria = (string) ($_GET['categoria'] ?? 'todas');
if ($categoria !== 'sem' && !ctype_digit($categoria)) {
    $categoria = 'todas';
}

$erroBanco = false;
$itens = [];
$categorias = [];

try {
    $categorias = $pdo->query("SELECT id, nome FROM categorias_doacoes ORDER BY id")->fetchAll(PDO::FETCH_ASSOC);
    $sql = "SELECT i.id, i.nome, i.quantidade_atual, i.estoque_minimo, i.validade, i.ativo, c.nome AS categoria
            FROM estoque_itens i
            LEFT JOIN categorias_doacoes c ON c.id = i.categoria_id
            WHERE i.ong_id = :ong";
    $params = ['ong' => $ongId];
    if ($filtro === 'inativos') {
        $sql .= " AND i.ativo = 0";
    } else {
        $sql .= " AND i.ativo = 1";
    }
    if ($filtro === 'baixo') {
        $sql .= " AND i.quantidade_atual < i.estoque_minimo";
    } elseif ($filtro === 'validade') {
        $sql .= " AND i.validade IS NOT NULL AND i.validade <= DATE_ADD(CURDATE(), INTERVAL " . GESTAO_DIAS_VALIDADE . " DAY)";
    }
    if ($categoria === 'sem') {
        $sql .= " AND i.categoria_id IS NULL";
    } elseif ($categoria !== 'todas') {
        $sql .= " AND i.categoria_id = :cat";
        $params['cat'] = (int) $categoria;
    }
    if ($busca !== '') {
        $sql .= " AND i.nome LIKE :busca";
        $params['busca'] = '%' . $busca . '%';
    }
    $sql .= " ORDER BY (i.quantidade_atual < i.estoque_minimo) DESC, i.nome ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $itens = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $ex) {
    $erroBanco = true;
}

$opcoesCategoria = ['todas' => 'Todas'];
foreach ($categorias as $cat) {
    $opcoesCategoria[(string) $cat['id']] = $cat['nome'];
}
$opcoesCategoria['sem'] = 'Sem categoria';

gestaoInicio('Estoque', 'estoque');
?>
<div class="topo">
    <h1>Estoque</h1>
    <a class="btn btn-primary" href="estoque_form.php">Cadastrar item</a>
</div>

<?php if ($erroBanco): ?>
    <?php avisoBanco(); ?>
<?php endif; ?>

<form class="painel filtros" method="get" action="estoque.php" role="search">
    <label for="busca">Buscar item
        <input type="search" id="busca" name="busca" value="<?= e($busca) ?>">
    </label>
    <label for="filtro">Mostrar
        <select id="filtro" name="filtro">
            <option value="ativos" <?= $filtro === 'ativos' ? 'selected' : '' ?>>Todos os itens</option>
            <option value="baixo" <?= $filtro === 'baixo' ? 'selected' : '' ?>>Só estoque baixo</option>
            <option value="validade" <?= $filtro === 'validade' ? 'selected' : '' ?>>Vencidos ou vencendo</option>
            <option value="inativos" <?= $filtro === 'inativos' ? 'selected' : '' ?>>Desativados</option>
        </select>
    </label>
    <input type="hidden" name="categoria" value="<?= e($categoria) ?>">
    <button type="submit" class="btn btn-primary">Filtrar</button>
</form>

<nav class="filtro-categorias" aria-label="Filtrar por categoria">
    <?php foreach ($opcoesCategoria as $valor => $rotulo): ?>
        <?php $link = 'estoque.php?' . http_build_query(['categoria' => $valor, 'filtro' => $filtro, 'busca' => $busca]); ?>
        <a href="<?= e($link) ?>" class="btn btn-outline<?= $categoria === (string) $valor ? ' ativo' : '' ?>"<?= $categoria === (string) $valor ? ' aria-current="true"' : '' ?>><?= e($rotulo) ?></a>
    <?php endforeach; ?>
</nav>

<section class="painel">
    <?php if (empty($itens)): ?>
        <p class="vazio">Nenhum item encontrado.</p>
    <?php else: ?>
        <table class="tabela">
            <thead>
                <tr>
                    <th scope="col">Item</th>
                    <th scope="col">Categoria</th>
                    <th scope="col" class="num">Saldo</th>
                    <th scope="col" class="num">Mínimo</th>
                    <th scope="col">Validade</th>
                    <th scope="col">Situação</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($itens as $item): ?>
                    <?php
                    $baixo = (int) $item['quantidade_atual'] < (int) $item['estoque_minimo'];
                    $sitValidade = situacaoValidade($item['validade']);
                    ?>
                    <tr<?= ((int) $item['ativo'] && $baixo) || $sitValidade === 'vencido' ? ' class="problema"' : '' ?>>
                        <td data-rotulo="Item"><a href="estoque_item.php?id=<?= (int) $item['id'] ?>"><?= e($item['nome']) ?></a></td>
                        <td data-rotulo="Categoria"><?= e($item['categoria']) ?: '-' ?></td>
                        <td data-rotulo="Saldo" class="num"><?= numeroBr($item['quantidade_atual']) ?></td>
                        <td data-rotulo="Mínimo" class="num"><?= numeroBr($item['estoque_minimo']) ?></td>
                        <td data-rotulo="Validade"><?= $item['validade'] ? e(dataBr($item['validade'])) : '-' ?></td>
                        <td data-rotulo="Situação">
                            <?php if (!(int) $item['ativo']): ?>
                                <span class="badge badge-perigo">Desativado</span>
                            <?php elseif ($baixo): ?>
                                <span class="badge badge-perigo">Estoque baixo</span>
                            <?php else: ?>
                                <span class="badge badge-sucesso">Ok</span>
                            <?php endif; ?>
                            <?php if ($sitValidade === 'vencido'): ?>
                                <span class="badge badge-perigo">Vencido</span>
                            <?php elseif ($sitValidade === 'vencendo'): ?>
                                <span class="badge badge-aviso">Vence logo</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <p class="dica"><?= count($itens) ?> <?= count($itens) === 1 ? 'item' : 'itens' ?></p>
    <?php endif; ?>
</section>
<?php gestaoFim(); ?>
