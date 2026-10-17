<?php
require_once '../includes/gestao.php';

$maeFiltro = filter_input(INPUT_GET, 'mae', FILTER_VALIDATE_INT) ?: null;
$erroBanco = false;
$maes = [];
$membros = [];
$atendimentos = [];
$form = ['mae_id' => $maeFiltro, 'data_atendimento' => date('Y-m-d'), 'tipo' => '', 'membro_id' => null, 'descricao' => ''];

if (!empty($_SESSION['gestao_form_atendimento'])) {
    $form = array_merge($form, $_SESSION['gestao_form_atendimento']);
    unset($_SESSION['gestao_form_atendimento']);
}

try {
    $stmt = $pdo->prepare("SELECT id, nome FROM maes_atendidas WHERE ong_id = ? AND ativa = 1 AND anonimizada_em IS NULL ORDER BY nome");
    $stmt->execute([$ongId]);
    $maes = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $stmt = $pdo->prepare("SELECT id, nome FROM ong_membros WHERE ong_id = ? AND ativo = 1 ORDER BY nome");
    $stmt->execute([$ongId]);
    $membros = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $sql = "SELECT a.id, a.data_atendimento, a.tipo, a.descricao, m.id AS mae_id, m.nome AS mae_nome, om.nome AS membro_nome
            FROM atendimentos a
            JOIN maes_atendidas m ON m.id = a.mae_id AND m.ong_id = a.ong_id
            LEFT JOIN ong_membros om ON om.id = a.membro_id AND om.ong_id = a.ong_id
            WHERE a.ong_id = :ong";
    $params = ['ong' => $ongId];
    if ($maeFiltro) {
        $sql .= " AND a.mae_id = :mae";
        $params['mae'] = $maeFiltro;
    }
    $sql .= " ORDER BY a.data_atendimento DESC, a.id DESC LIMIT 200";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $atendimentos = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $ex) {
    $erroBanco = true;
}

$nomeFiltro = null;
foreach ($maes as $m) {
    if ((int) $m['id'] === (int) $maeFiltro) {
        $nomeFiltro = $m['nome'];
    }
}

gestaoInicio('Atendimentos', 'atendimentos');
?>
<h1>Atendimentos<?= $nomeFiltro ? ': ' . e($nomeFiltro) : '' ?></h1>

<?php if ($erroBanco): ?>
    <?php avisoBanco(); ?>
<?php endif; ?>

<?php if (!$erroBanco && empty($maes)): ?>
    <div class="alert alert-warning"><div>Nenhuma mãe ativa cadastrada. <a href="mae_form.php">Cadastre uma mãe</a> para registrar atendimentos.</div></div>
<?php elseif (!$erroBanco): ?>
    <form class="painel form-gestao" id="novo" method="post" action="../actions/gestao_atendimento_salvar.php">
        <h2>Registrar atendimento</h2>
        <?= campoCsrf() ?>
        <div class="campos">
            <label for="mae_id">Mãe *
                <select id="mae_id" name="mae_id" required>
                    <option value="">Escolha a mãe</option>
                    <?php foreach ($maes as $m): ?>
                        <option value="<?= (int) $m['id'] ?>" <?= (int) $form['mae_id'] === (int) $m['id'] ? 'selected' : '' ?>><?= e($m['nome']) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label for="data_atendimento">Data *
                <input type="date" id="data_atendimento" name="data_atendimento" required max="<?= date('Y-m-d') ?>" value="<?= e($form['data_atendimento']) ?>">
            </label>
            <label for="tipo">Tipo *
                <select id="tipo" name="tipo" required>
                    <option value="">Escolha</option>
                    <?php foreach (GESTAO_TIPOS_ATENDIMENTO as $valor => $rotulo): ?>
                        <?php if ($valor === 'entrega') continue; ?>
                        <option value="<?= e($valor) ?>" <?= $form['tipo'] === $valor ? 'selected' : '' ?>><?= e($rotulo) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label for="membro_id">Quem atendeu
                <select id="membro_id" name="membro_id">
                    <option value="">Não informar</option>
                    <?php foreach ($membros as $mb): ?>
                        <option value="<?= (int) $mb['id'] ?>" <?= (int) $form['membro_id'] === (int) $mb['id'] ? 'selected' : '' ?>><?= e($mb['nome']) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
        </div>
        <label for="descricao">O que foi feito ou conversado
            <textarea id="descricao" name="descricao" maxlength="5000"><?= e($form['descricao']) ?></textarea>
        </label>
        <p class="dica">Entregas de itens são registradas em "Registrar entrega" e entram aqui sozinhas.</p>
        <div class="acoes">
            <button type="submit" class="btn btn-primary">Salvar atendimento</button>
            <?php if ($maeFiltro): ?>
                <a class="btn btn-outline" href="mae.php?id=<?= (int) $maeFiltro ?>">Cancelar</a>
            <?php endif; ?>
        </div>
    </form>
<?php endif; ?>

<section class="painel">
    <h2><?= $maeFiltro ? 'Histórico desta mãe' : 'Últimos atendimentos' ?></h2>
    <?php if (empty($atendimentos)): ?>
        <p class="vazio">Nenhum atendimento registrado.</p>
    <?php else: ?>
        <table class="tabela">
            <thead>
                <tr>
                    <th scope="col">Data</th>
                    <th scope="col">Mãe</th>
                    <th scope="col">Tipo</th>
                    <th scope="col">Descrição</th>
                    <th scope="col">Quem atendeu</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($atendimentos as $at): ?>
                    <tr>
                        <td data-rotulo="Data"><?= e(dataBr($at['data_atendimento'])) ?></td>
                        <td data-rotulo="Mãe"><a href="mae.php?id=<?= (int) $at['mae_id'] ?>"><?= e($at['mae_nome']) ?></a></td>
                        <td data-rotulo="Tipo"><span class="badge badge-info"><?= e(GESTAO_TIPOS_ATENDIMENTO[$at['tipo']] ?? $at['tipo']) ?></span></td>
                        <td data-rotulo="Descrição"><?= nl2br(e($at['descricao'])) ?: '-' ?></td>
                        <td data-rotulo="Quem atendeu"><?= e($at['membro_nome']) ?: '-' ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
    <?php if ($maeFiltro): ?>
        <p class="dica"><a href="atendimentos.php">Ver atendimentos de todas as mães</a></p>
    <?php endif; ?>
</section>
<?php gestaoFim(); ?>
