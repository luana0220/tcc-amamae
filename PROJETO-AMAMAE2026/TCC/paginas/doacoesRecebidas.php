<?php
require_once '../includes/gestao.php';

$erroBanco = false;
$pendentes = [];
$semLancamento = [];
$itens = [];
$categorias = [];

try {
    $base = "SELECT d.id, d.itens_doacao, d.quantidade, d.observacoes, d.data_limite, d.criado_em,
                    pf.nome AS doador_nome
             FROM doacoes d
             LEFT JOIN perfis pf ON pf.usuario_id = d.doador_id
             WHERE d.ong_id = ? AND ";

    $stmt = $pdo->prepare($base . "d.status = 'pendente'
                                   ORDER BY d.data_limite IS NULL, d.data_limite, d.id");
    $stmt->execute([$ongId]);
    $pendentes = $stmt->fetchAll(PDO::FETCH_ASSOC);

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

// Sugere o item quando o nome dele aparece no texto da doação. A ONG sempre pode trocar.
function itemSugerido(array $itens, ?string $texto): ?int
{
    if (!$texto) {
        return null;
    }
    foreach ($itens as $item) {
        if (mb_stripos($texto, $item['nome']) !== false) {
            return (int) $item['id'];
        }
    }
    return null;
}

function formularioDoacao(array $d, array $itens, array $categorias, bool $pendente): void
{
    $sugerido = itemSugerido($itens, $d['itens_doacao']);
    // Sem nenhum item no estoque, a única opção é cadastrar um novo, então já vem marcada.
    $escolhaNovo = empty($itens);
    $qtd = (int) ($d['quantidade'] ?: 1);
    $id = (int) $d['id'];
    ?>
    <form method="post" action="../actions/confirmarRecebimentoDoacao.php" class="form-gestao">
        <?= campoCsrf() ?>
        <input type="hidden" name="doacao_id" value="<?= $id ?>">
        <div class="campos">
            <label for="item_<?= $id ?>">Entra em qual item do estoque? *
                <select id="item_<?= $id ?>" name="item_id" required>
                    <option value="">Escolha o item</option>
                    <?php foreach ($itens as $item): ?>
                        <option value="<?= (int) $item['id'] ?>" <?= $sugerido === (int) $item['id'] ? 'selected' : '' ?>>
                            <?= e($item['nome']) ?> (saldo: <?= numeroBr($item['quantidade_atual']) ?>)
                        </option>
                    <?php endforeach; ?>
                    <option value="novo" <?= $escolhaNovo ? 'selected' : '' ?>>+ Item novo (primeira vez que recebo)</option>
                </select>
            </label>
            <label for="qtd_<?= $id ?>">Quantidade recebida *
                <input type="number" id="qtd_<?= $id ?>" name="quantidade" min="1" step="1" required value="<?= $qtd ?>">
            </label>
        </div>
        <div class="campos campos-item-novo" id="novo_<?= $id ?>" <?= $escolhaNovo ? '' : 'hidden' ?>>
            <label for="novo_nome_<?= $id ?>">Nome do item novo *
                <input type="text" id="novo_nome_<?= $id ?>" name="novo_nome" maxlength="150" placeholder="Ex.: Fralda M">
            </label>
            <label for="novo_cat_<?= $id ?>">Categoria
                <select id="novo_cat_<?= $id ?>" name="novo_categoria_id">
                    <option value="">Sem categoria</option>
                    <?php foreach ($categorias as $c): ?>
                        <option value="<?= (int) $c['id'] ?>"><?= e($c['nome']) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
        </div>
        <div class="acoes">
            <button type="submit" name="acao" value="confirmar" class="btn btn-primary">
                <?= $pendente ? 'Recebi: confirmar e lançar no estoque' : 'Lançar no estoque' ?>
            </button>
            <?php if ($pendente): ?>
                <button type="submit" name="acao" value="negar" class="btn btn-outline" formnovalidate>Não recebi</button>
            <?php endif; ?>
        </div>
    </form>
    <?php
}

function cartaoDoacao(array $d, array $itens, array $categorias, bool $pendente): void
{
    $vencida = $pendente && $d['data_limite'] && $d['data_limite'] < date('Y-m-d');
    ?>
    <section class="painel">
        <h2><?= e($d['itens_doacao']) ?: 'Doação sem descrição' ?></h2>
        <p><strong>Doador:</strong> <?= e($d['doador_nome']) ?: '-' ?></p>
        <p><strong>Quantidade informada:</strong> <?= $d['quantidade'] !== null ? numeroBr($d['quantidade']) : '-' ?></p>
        <p><strong>Enviada em:</strong> <?= e(dataBr($d['criado_em'])) ?></p>
        <?php if ($d['data_limite']): ?>
            <p><strong>Prazo de entrega:</strong> <?= e(dataBr($d['data_limite'])) ?>
                <?php if ($vencida): ?><span class="badge badge-aviso">Prazo vencido</span><?php endif; ?>
            </p>
        <?php endif; ?>
        <?php if ($d['observacoes']): ?>
            <p><strong>Observações:</strong> <?= nl2br(e($d['observacoes'])) ?></p>
        <?php endif; ?>
        <?php formularioDoacao($d, $itens, $categorias, $pendente); ?>
    </section>
    <?php
}

gestaoInicio('Doações recebidas', 'doacoes');
?>
<h1>Doações recebidas</h1>
<p class="dica">Quando a doação chegar, confirme aqui. A quantidade entra no estoque na hora, sem precisar lançar de novo. Se for um item que a ONG nunca recebeu, escolha "Item novo" e ele é cadastrado junto.</p>

<?php if ($erroBanco): ?>
    <?php avisoBanco(); ?>
<?php else: ?>

    <h2>Aguardando confirmação (<?= count($pendentes) ?>)</h2>
    <?php if (empty($pendentes)): ?>
        <p class="vazio">Nenhuma doação aguardando confirmação.</p>
    <?php else: ?>
        <?php foreach ($pendentes as $d): ?>
            <?php cartaoDoacao($d, $itens, $categorias, true); ?>
        <?php endforeach; ?>
    <?php endif; ?>

    <?php if (!empty($semLancamento)): ?>
        <h2>Confirmadas que ainda não entraram no estoque (<?= count($semLancamento) ?>)</h2>
        <p class="dica">Estas doações foram confirmadas antes de a plataforma lançar no estoque automaticamente. Lance cada uma uma vez.</p>
        <?php foreach ($semLancamento as $d): ?>
            <?php cartaoDoacao($d, $itens, $categorias, false); ?>
        <?php endforeach; ?>
    <?php endif; ?>

<?php endif; ?>
<script>
    // Mostra o nome e a categoria só quando a ONG escolhe "Item novo".
    document.querySelectorAll('select[name="item_id"]').forEach(function (sel) {
        var id = sel.id.replace('item_', '');
        var bloco = document.getElementById('novo_' + id);
        var nome = document.getElementById('novo_nome_' + id);
        function atualizar() {
            var novo = sel.value === 'novo';
            bloco.hidden = !novo;
            nome.required = novo;
            if (novo) { nome.focus(); }
        }
        sel.addEventListener('change', atualizar);
        nome.required = sel.value === 'novo';
    });
</script>
<?php gestaoFim(); ?>