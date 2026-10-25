<?php
require_once '../includes/gestao.php';

$busca = trim((string) ($_GET['busca'] ?? ''));
$situacao = $_GET['situacao'] ?? 'ativas';
if (!in_array($situacao, ['ativas', 'inativas', 'todas'], true)) {
    $situacao = 'ativas';
}

$erroBanco = false;
$maes = [];

try {
    $sql = "SELECT m.id, m.nome, m.telefone, m.cidade, m.estado, m.num_dependentes, m.ativa, m.consentimento, m.anonimizada_em,
                   (SELECT MAX(e.data_entrega) FROM entregas e WHERE e.mae_id = m.id AND e.ong_id = m.ong_id) AS ultima_entrega
            FROM maes_atendidas m
            WHERE m.ong_id = :ong";
    $params = ['ong' => $ongId];
    if ($situacao === 'ativas') {
        $sql .= " AND m.ativa = 1";
    } elseif ($situacao === 'inativas') {
        $sql .= " AND m.ativa = 0";
    }
    if ($busca !== '') {
        $sql .= " AND (m.nome LIKE :busca OR m.telefone LIKE :busca2 OR m.cidade LIKE :busca3)";
        $params['busca'] = '%' . $busca . '%';
        $params['busca2'] = '%' . $busca . '%';
        $params['busca3'] = '%' . $busca . '%';
    }
    $sql .= " ORDER BY m.nome ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $maes = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $ex) {
    $erroBanco = true;
}

gestaoInicio('Mães cadastradas', 'maes');
?>
<div class="topo">
    <h1>Mães cadastradas</h1>
    <a class="btn btn-primary" href="mae_form.php">Cadastrar mãe</a>
</div>

<?php if ($erroBanco): ?>
    <?php avisoBanco(); ?>
<?php endif; ?>

<form class="painel filtros" method="get" action="maes.php" role="search">
    <label for="busca">Buscar por nome, telefone ou cidade
        <input type="search" id="busca" name="busca" value="<?= e($busca) ?>">
    </label>
    <label for="situacao">Mostrar
        <select id="situacao" name="situacao">
            <option value="ativas" <?= $situacao === 'ativas' ? 'selected' : '' ?>>Ativas</option>
            <option value="inativas" <?= $situacao === 'inativas' ? 'selected' : '' ?>>Desativadas</option>
            <option value="todas" <?= $situacao === 'todas' ? 'selected' : '' ?>>Todas</option>
        </select>
    </label>
    <button type="submit" class="btn btn-primary">Buscar</button>
</form>

<section class="painel">
    <?php if (empty($maes)): ?>
        <p class="vazio"><?= $busca !== '' ? 'Nenhuma mãe encontrada com essa busca.' : 'Nenhuma mãe cadastrada ainda.' ?></p>
    <?php else: ?>
        <table class="tabela">
            <thead>
                <tr>
                    <th scope="col">Nome</th>
                    <th scope="col">Telefone</th>
                    <th scope="col">Cidade</th>
                    <th scope="col">Última entrega</th>
                    <th scope="col">Situação</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($maes as $m): ?>
                    <tr>
                        <td data-rotulo="Nome"><a href="mae.php?id=<?= (int) $m['id'] ?>"><?= e($m['nome']) ?></a></td>
                        <td data-rotulo="Telefone"><?= e($m['telefone']) ?: '-' ?></td>
                        <td data-rotulo="Cidade"><?= e(trim(($m['cidade'] ?? '') . ($m['estado'] ? ', ' . $m['estado'] : ''), ', ')) ?: '-' ?></td>
                        <td data-rotulo="Última entrega"><?= $m['ultima_entrega'] ? e(dataBr($m['ultima_entrega'])) : '-' ?></td>
                        <td data-rotulo="Situação">
                            <?php if ($m['anonimizada_em']): ?>
                                <span class="badge badge-perigo">Anonimizada</span>
                            <?php elseif ((int) $m['ativa']): ?>
                                <span class="badge badge-sucesso">Ativa</span>
                            <?php else: ?>
                                <span class="badge badge-perigo">Desativada</span>
                            <?php endif; ?>
                            <?php if (!$m['anonimizada_em'] && !(int) $m['consentimento']): ?>
                                <span class="badge badge-aviso">Sem consentimento</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <p class="dica"><?= count($maes) ?> <?= count($maes) === 1 ? 'mãe' : 'mães' ?></p>
    <?php endif; ?>
</section>
<?php gestaoFim(); ?>
