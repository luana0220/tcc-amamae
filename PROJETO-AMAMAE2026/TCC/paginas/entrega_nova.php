<?php
require_once '../includes/gestao.php';

$maeSelecionada = filter_input(INPUT_GET, 'mae', FILTER_VALIDATE_INT) ?: null;
$erroBanco = false;
$maes = [];
$itens = [];
$membros = [];
$form = ['mae_id' => $maeSelecionada, 'data_entrega' => date('Y-m-d'), 'observacoes' => '', 'membro_id' => null, 'qtd' => []];

if (!empty($_SESSION['gestao_form_entrega'])) {
    $form = array_merge($form, $_SESSION['gestao_form_entrega']);
    unset($_SESSION['gestao_form_entrega']);
}

try {
    $stmt = $pdo->prepare("SELECT id, nome, cidade FROM maes_atendidas WHERE ong_id = ? AND ativa = 1 AND anonimizada_em IS NULL ORDER BY nome");
    $stmt->execute([$ongId]);
    $maes = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $stmt = $pdo->prepare("SELECT i.id, i.nome, i.quantidade_atual, i.validade, c.nome AS categoria
                           FROM estoque_itens i
                           LEFT JOIN categorias_doacoes c ON c.id = i.categoria_id
                           WHERE i.ong_id = ? AND i.ativo = 1 AND i.quantidade_atual > 0
                           ORDER BY c.nome IS NULL, c.nome, i.nome");
    $stmt->execute([$ongId]);
    $itens = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $stmt = $pdo->prepare("SELECT id, nome FROM ong_membros WHERE ong_id = ? AND ativo = 1 ORDER BY nome");
    $stmt->execute([$ongId]);
    $membros = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $ex) {
    $erroBanco = true;
}

gestaoInicio('Registrar entrega', 'entregas');
?>
<a href="entregas.php" class="btn-voltar"><span class="btn-voltar__icone" aria-hidden="true">←</span> Voltar para entregas</a>
<h1>Registrar entrega</h1>

<?php if ($erroBanco): ?>
    <?php avisoBanco(); ?>
<?php endif; ?>

<?php if (!$erroBanco && empty($maes)): ?>
    <div class="alert alert-warning"><div>Nenhuma mãe ativa cadastrada. <a href="mae_form.php">Cadastre uma mãe</a> antes de registrar a entrega.</div></div>
<?php elseif (!$erroBanco && empty($itens)): ?>
    <div class="alert alert-warning"><div>Não há itens com saldo no estoque. <a href="estoque.php">Registre uma entrada no estoque</a> primeiro.</div></div>
<?php else: ?>
    <form class="painel form-gestao" method="post" action="../actions/gestao_entrega_salvar.php">
        <?= campoCsrf() ?>
        <div class="campos">
            <label for="mae_id">Para qual mãe? *
                <select id="mae_id" name="mae_id" required>
                    <option value="">Escolha a mãe</option>
                    <?php foreach ($maes as $m): ?>
                        <option value="<?= (int) $m['id'] ?>" <?= (int) $form['mae_id'] === (int) $m['id'] ? 'selected' : '' ?>><?= e($m['nome']) ?><?= $m['cidade'] ? ' (' . e($m['cidade']) . ')' : '' ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label for="data_entrega">Data da entrega *
                <input type="date" id="data_entrega" name="data_entrega" required max="<?= date('Y-m-d') ?>" value="<?= e($form['data_entrega']) ?>">
            </label>
            <label for="membro_id">Quem entregou
                <select id="membro_id" name="membro_id">
                    <option value="">Não informar</option>
                    <?php foreach ($membros as $mb): ?>
                        <option value="<?= (int) $mb['id'] ?>" <?= (int) $form['membro_id'] === (int) $mb['id'] ? 'selected' : '' ?>><?= e($mb['nome']) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
        </div>

        <h2>Itens entregues</h2>
        <p class="dica">Preencha a quantidade só dos itens que foram entregues. Deixe os outros em branco.</p>
        <table class="tabela">
            <thead>
                <tr>
                    <th scope="col">Item</th>
                    <th scope="col">Categoria</th>
                    <th scope="col" class="num">Disponível</th>
                    <th scope="col" class="num">Quantidade</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($itens as $item): ?>
                    <?php $sit = situacaoValidade($item['validade']); ?>
                    <tr<?= $sit === 'vencido' ? ' class="problema"' : '' ?>>
                        <td data-rotulo="Item">
                            <?= e($item['nome']) ?>
                            <?php if ($sit === 'vencido'): ?>
                                <span class="badge badge-perigo">Vencido</span>
                            <?php elseif ($sit === 'vencendo'): ?>
                                <span class="badge badge-aviso">Vence logo</span>
                            <?php endif; ?>
                        </td>
                        <td data-rotulo="Categoria"><?= e($item['categoria']) ?: '-' ?></td>
                        <td data-rotulo="Disponível" class="num"><?= numeroBr($item['quantidade_atual']) ?></td>
                        <td data-rotulo="Quantidade" class="num">
                            <?php if ($sit === 'vencido'): ?>
                                <input class="campo-qtd" type="number" id="qtd_<?= (int) $item['id'] ?>" disabled aria-label="Quantidade de <?= e($item['nome']) ?>" aria-describedby="vencido_<?= (int) $item['id'] ?>">
                                <span class="dica" id="vencido_<?= (int) $item['id'] ?>">Não pode ser entregue</span>
                            <?php else: ?>
                                <input class="campo-qtd" type="number" id="qtd_<?= (int) $item['id'] ?>" name="qtd[<?= (int) $item['id'] ?>]" min="0" max="<?= (int) $item['quantidade_atual'] ?>" step="1" value="<?= e($form['qtd'][$item['id']] ?? '') ?>" aria-label="Quantidade de <?= e($item['nome']) ?>">
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <label for="observacoes">Observações
            <textarea id="observacoes" name="observacoes" maxlength="2000"><?= e($form['observacoes']) ?></textarea>
        </label>

        <div class="acoes">
            <button type="submit" class="btn btn-primary">Registrar entrega</button>
            <a class="btn btn-outline" href="entregas.php">Cancelar</a>
        </div>
    </form>
<?php endif; ?>
<?php gestaoFim(); ?>
