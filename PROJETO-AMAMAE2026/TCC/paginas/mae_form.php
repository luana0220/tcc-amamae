<?php
require_once '../includes/gestao.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: null;
$erroBanco = false;
$mae = [
    'nome' => '', 'telefone' => '', 'endereco' => '', 'cidade' => '', 'estado' => '',
    'renda_familiar' => '', 'num_dependentes' => '', 'tipo_moradia' => '', 'beneficio_social' => '',
    'situacao_vulnerabilidade' => '', 'consentimento' => 0, 'consentimento_em' => null, 'ativa' => 1,
];

if ($id) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM maes_atendidas WHERE id = ? AND ong_id = ?");
        $stmt->execute([$id, $ongId]);
        $encontrada = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$encontrada) {
            avisar('erro', 'Cadastro não encontrado.');
            redirecionar('maes.php');
        }
        if (!empty($encontrada['anonimizada_em'])) {
            avisar('atencao', 'Este cadastro foi anonimizado e não pode mais ser editado.');
            redirecionar('mae.php?id=' . (int) $id);
        }
        $mae = $encontrada;
    } catch (PDOException $ex) {
        $erroBanco = true;
    }
}

if (!empty($_SESSION['gestao_form_mae'])) {
    $mae = array_merge($mae, $_SESSION['gestao_form_mae']);
    unset($_SESSION['gestao_form_mae']);
}

$titulo = $id ? 'Editar cadastro' : 'Cadastrar mãe';
gestaoInicio($titulo, 'maes');
?>
<a href="maes.php" class="btn-voltar"><span class="btn-voltar__icone" aria-hidden="true">←</span> Voltar para mães atendidas</a>
<h1><?= e($titulo) ?></h1>

<?php if ($erroBanco): ?>
    <?php avisoBanco(); ?>
<?php endif; ?>

<form class="painel form-gestao" method="post" action="../actions/gestao_mae_salvar.php">
    <?= campoCsrf() ?>
    <?php if ($id): ?>
        <input type="hidden" name="id" value="<?= (int) $id ?>">
    <?php endif; ?>

    <p class="dica">Só o nome é obrigatório. A mãe não precisa ter e-mail, celular nem conta no site.</p>

    <div class="campos">
    <label for="nome">Nome completo *
        <input type="text" id="nome" name="nome" maxlength="150" required value="<?= e($mae['nome']) ?>">
    </label>
    <label for="telefone">Telefone
        <input type="tel" id="telefone" name="telefone" maxlength="20" value="<?= e($mae['telefone']) ?>">
    </label>
    <label for="endereco">Endereço
        <input type="text" id="endereco" name="endereco" maxlength="255" value="<?= e($mae['endereco']) ?>">
    </label>
    <label for="cidade">Cidade
        <input type="text" id="cidade" name="cidade" maxlength="100" value="<?= e($mae['cidade']) ?>">
    </label>
    <label for="estado">Estado
        <input type="text" id="estado" name="estado" maxlength="50" value="<?= e($mae['estado']) ?>">
    </label>
    </div>

    <h2>Situação da família</h2>
    <p class="dica">Dados sensíveis. Só a equipe da sua ONG vê estas informações.</p>

    <div class="campos">
    <label for="renda_familiar">Renda familiar (R$ por mês)
        <input type="number" id="renda_familiar" name="renda_familiar" min="0" step="0.01" value="<?= e($mae['renda_familiar']) ?>">
    </label>
    <label for="num_dependentes">Número de dependentes
        <input type="number" id="num_dependentes" name="num_dependentes" min="0" max="30" step="1" value="<?= e($mae['num_dependentes']) ?>">
    </label>
    <label for="tipo_moradia">Moradia
        <select id="tipo_moradia" name="tipo_moradia">
            <option value="">Não informado</option>
            <?php foreach (GESTAO_MORADIAS as $opcao): ?>
                <option value="<?= e($opcao) ?>" <?= $mae['tipo_moradia'] === $opcao ? 'selected' : '' ?>><?= e($opcao) ?></option>
            <?php endforeach; ?>
            <?php if ($mae['tipo_moradia'] && !in_array($mae['tipo_moradia'], GESTAO_MORADIAS, true)): ?>
                <option value="<?= e($mae['tipo_moradia']) ?>" selected><?= e($mae['tipo_moradia']) ?></option>
            <?php endif; ?>
        </select>
    </label>
    <label for="beneficio_social">Benefício social
        <input type="text" id="beneficio_social" name="beneficio_social" maxlength="150" value="<?= e($mae['beneficio_social']) ?>">
    </label>
    </div>
    <label for="situacao_vulnerabilidade">Situação de vulnerabilidade
        <textarea id="situacao_vulnerabilidade" name="situacao_vulnerabilidade" maxlength="5000"><?= e($mae['situacao_vulnerabilidade']) ?></textarea>
    </label>

    <label class="caixa">
        <input type="checkbox" name="consentimento" value="1" <?= (int) $mae['consentimento'] ? 'checked' : '' ?>>
        A mãe autorizou a ONG a guardar estes dados (LGPD).
    </label>
    <?php if ((int) $mae['consentimento'] && !empty($mae['consentimento_em'])): ?>
        <p class="dica">Autorização registrada em <?= e(dataBr($mae['consentimento_em'])) ?>.</p>
    <?php endif; ?>

    <div class="acoes">
        <button type="submit" class="btn btn-primary">Salvar</button>
        <a class="btn btn-outline" href="<?= $id ? 'mae.php?id=' . (int) $id : 'maes.php' ?>">Cancelar</a>
    </div>
</form>
<?php gestaoFim(); ?>
