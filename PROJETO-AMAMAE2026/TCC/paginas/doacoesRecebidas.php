<?php
require_once '../includes/gestao.php';
require_once '../includes/cartaoDoacao.php';

$erroBanco = false;
$confirmadas = [];
$semLancamento = [];
$itens = [];
$categorias = [];

try {
    $base = "SELECT d.id, d.origem, d.itens_doacao, d.quantidade, d.observacoes, d.data_limite, d.criado_em, d.data_confirmacao,
                    pf.nome AS doador_nome
             FROM doacoes d
             LEFT JOIN perfis pf ON pf.usuario_id = d.doador_id
             WHERE d.ong_id = ? AND ";

    $stmt = $pdo->prepare($base . "d.status = 'confirmada'
                                   ORDER BY d.data_confirmacao IS NULL, d.data_confirmacao DESC, d.id DESC");
    $stmt->execute([$ongId]);
    $confirmadas = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Doações confirmadas antes desta tela existir: foram aceitas, mas nunca entraram no estoque.
    $stmt = $pdo->prepare($base . "d.status = 'confirmada'
                                   AND NOT EXISTS (SELECT 1 FROM estoque_movimentacoes m WHERE m.doacao_id = d.id)
                                   ORDER BY d.id DESC");
    $stmt->execute([$ongId]);
    $semLancamento = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $stmt = $pdo->prepare("SELECT id, nome, quantidade_atual FROM estoque_itens
                           WHERE ong_id = ? AND ativo = 1 ORDER BY nome");
    $stmt->execute([$ongId]);
    $itens = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $categorias = $pdo->query("SELECT id, nome FROM categorias_doacoes ORDER BY nome")->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $ex) {
    $erroBanco = true;
}

gestaoInicio('Doações recebidas', 'doacoes');
?>
<h1>Doações recebidas</h1>
<p class="dica">Doações que já chegaram e foram confirmadas. As que ainda não chegaram ficam em <a href="doacoesPendentes.php">Doações pendentes</a>.</p>

<?php if ($erroBanco): ?>
    <?php avisoBanco(); ?>
<?php else: ?>

    <section class="painel">
        <?php if (empty($confirmadas)): ?>
            <p class="vazio">Nenhuma doação confirmada ainda.</p>
        <?php else: ?>
            <table class="tabela">
                <thead>
                    <tr>
                        <th scope="col">Item</th>
                        <th scope="col">Doador</th>
                        <th scope="col" class="num">Quantidade</th>
                        <th scope="col">Confirmada em</th>
                        <th scope="col">Origem</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($confirmadas as $d): ?>
                        <tr>
                            <td data-rotulo="Item"><?= e($d['itens_doacao']) ?: 'Doação sem descrição' ?></td>
                            <td data-rotulo="Doador"><?= e($d['doador_nome']) ?: '-' ?></td>
                            <td data-rotulo="Quantidade" class="num"><?= $d['quantidade'] !== null ? numeroBr($d['quantidade']) : '-' ?></td>
                            <td data-rotulo="Confirmada em"><?= $d['data_confirmacao'] ? e(date('d/m/Y H:i', strtotime($d['data_confirmacao']))) : '-' ?></td>
                            <td data-rotulo="Origem"><?= e(GESTAO_ORIGENS_DOACAO[$d['origem']] ?? '-') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <p class="dica"><?= count($confirmadas) ?> <?= count($confirmadas) === 1 ? 'doação' : 'doações' ?></p>
        <?php endif; ?>
    </section>

    <?php if (!empty($semLancamento)): ?>
        <h2>Confirmadas que ainda não entraram no estoque (<?= count($semLancamento) ?>)</h2>
        <p class="dica">Estas doações foram confirmadas antes de a plataforma lançar no estoque automaticamente. Lance cada uma uma vez.</p>
        <?php foreach ($semLancamento as $d): ?>
            <?php cartaoDoacao($d, $itens, $categorias, false, 'recebidas'); ?>
        <?php endforeach; ?>
    <?php endif; ?>

<?php endif; ?>
<?php scriptItemNovo(); ?>
<?php gestaoFim(); ?>
