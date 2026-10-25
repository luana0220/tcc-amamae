<?php
const GESTAO_ORIGENS_DOACAO = [
    'doador' => 'Oferecida pelo doador',
    'ong' => 'Solicitada por você ao doador',
];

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

function formularioDoacao(array $d, array $itens, array $categorias, bool $pendente, string $voltar): void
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
        <input type="hidden" name="voltar" value="<?= e($voltar) ?>">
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

function cartaoDoacao(array $d, array $itens, array $categorias, bool $pendente, string $voltar): void
{
    $vencida = $pendente && $d['data_limite'] && $d['data_limite'] < date('Y-m-d');
    ?>
    <section class="painel">
        <h2><?= e($d['itens_doacao']) ?: 'Doação sem descrição' ?></h2>
        <?php if (isset(GESTAO_ORIGENS_DOACAO[$d['origem'] ?? ''])): ?>
            <p><span class="badge badge-info"><?= e(GESTAO_ORIGENS_DOACAO[$d['origem']]) ?></span></p>
        <?php endif; ?>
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
        <?php formularioDoacao($d, $itens, $categorias, $pendente, $voltar); ?>
    </section>
    <?php
}

function scriptItemNovo(): void
{
    ?>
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
    <?php
}
