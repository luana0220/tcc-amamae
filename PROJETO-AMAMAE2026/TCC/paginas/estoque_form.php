<?php
require_once '../includes/gestao.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: null;
$erroBanco = false;
$categorias = [];
$item = ['nome' => '', 'categoria_id' => '', 'estoque_minimo' => 5, 'validade' => '', 'ativo' => 1, 'quantidade_inicial' => ''];

try {
    $categorias = $pdo->query("SELECT id, nome FROM categorias_doacoes ORDER BY nome")->fetchAll(PDO::FETCH_ASSOC);
    if ($id) {
        $stmt = $pdo->prepare("SELECT id, nome, categoria_id, estoque_minimo, validade, ativo FROM estoque_itens WHERE id = ? AND ong_id = ?");
        $stmt->execute([$id, $ongId]);
        $encontrado = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$encontrado) {
            avisar('erro', 'Item não encontrado.');
            redirecionar('estoque.php');
        }
        $item = array_merge($item, $encontrado);
    }
} catch (PDOException $ex) {
    $erroBanco = true;
}

if (!empty($_SESSION['gestao_form_item'])) {
    $item = array_merge($item, $_SESSION['gestao_form_item']);
    unset($_SESSION['gestao_form_item']);
}

$titulo = $id ? 'Editar item' : 'Cadastrar item';
gestaoInicio($titulo, 'estoque');
?>
<a href="estoque.php" class="btn-voltar"><span class="btn-voltar__icone" aria-hidden="true">←</span> Voltar para estoque</a>
<h1><?= e($titulo) ?></h1>

<?php if ($erroBanco): ?>
    <?php avisoBanco(); ?>
<?php endif; ?>

<form class="painel form-gestao" method="post" action="../actions/gestao_item_salvar.php">
    <?= campoCsrf() ?>
    <?php if ($id): ?>
        <input type="hidden" name="id" value="<?= (int) $id ?>">
    <?php endif; ?>

    <div class="campos">
        <label for="nome">Nome do item *
            <input type="text" id="nome" name="nome" maxlength="150" required value="<?= e($item['nome']) ?>" placeholder="Ex.: Fralda tamanho P">
        </label>
        <label for="categoria_id">Categoria
            <select id="categoria_id" name="categoria_id">
                <option value="">Sem categoria</option>
                <?php foreach ($categorias as $cat): ?>
                    <option value="<?= (int) $cat['id'] ?>" <?= (string) $item['categoria_id'] === (string) $cat['id'] ? 'selected' : '' ?>><?= e($cat['nome']) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label for="estoque_minimo">Avisar quando tiver menos de
            <input type="number" id="estoque_minimo" name="estoque_minimo" min="0" step="1" required value="<?= e($item['estoque_minimo']) ?>">
        </label>
        <label for="validade">Validade (em branco se não vence)
            <input type="date" id="validade" name="validade" value="<?= e($item['validade']) ?>">
        </label>
        <?php if (!$id): ?>
            <label for="quantidade_inicial">Quantidade que já existe hoje
                <input type="number" id="quantidade_inicial" name="quantidade_inicial" min="0" step="1" value="<?= e($item['quantidade_inicial']) ?>">
            </label>
        <?php endif; ?>
    </div>

    <?php if ($id): ?>
        <label class="caixa">
            <input type="checkbox" name="ativo" value="1" <?= (int) $item['ativo'] ? 'checked' : '' ?>>
            Item em uso (desmarque para esconder das listas sem perder o histórico)
        </label>
        <p class="dica">Para mudar a quantidade, use "Registrar entrada ou saída" na página do item.</p>
    <?php else: ?>
        <p class="dica">A quantidade inicial fica registrada no histórico como saldo inicial.</p>
    <?php endif; ?>

    <div class="acoes">
        <button type="submit" class="btn btn-primary">Salvar</button>
        <a class="btn btn-outline" href="<?= $id ? 'estoque_item.php?id=' . (int) $id : 'estoque.php' ?>">Cancelar</a>
    </div>
</form>
<?php gestaoFim(); ?>
