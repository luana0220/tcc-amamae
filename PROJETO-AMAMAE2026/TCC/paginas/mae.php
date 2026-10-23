<?php
require_once '../includes/gestao.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    redirecionar('maes.php');
}

$erroBanco = false;
$erroAtendimentos = false;
$mae = null;
$entregas = [];
$atendimentos = [];

try {
    $stmt = $pdo->prepare("SELECT * FROM maes_atendidas WHERE id = ? AND ong_id = ?");
    $stmt->execute([$id, $ongId]);
    $mae = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$mae) {
        avisar('erro', 'Cadastro não encontrado.');
        redirecionar('maes.php');
    }

    $stmt = $pdo->prepare("SELECT e.id, e.data_entrega, e.observacoes,
                                  GROUP_CONCAT(CONCAT(i.nome, ' (', ei.quantidade, ')') ORDER BY i.nome SEPARATOR ', ') AS itens,
                                  COALESCE(SUM(ei.quantidade), 0) AS total
                           FROM entregas e
                           LEFT JOIN entrega_itens ei ON ei.entrega_id = e.id
                           LEFT JOIN estoque_itens i ON i.id = ei.item_id AND i.ong_id = e.ong_id
                           WHERE e.ong_id = ? AND e.mae_id = ?
                           GROUP BY e.id, e.data_entrega, e.observacoes
                           ORDER BY e.data_entrega DESC, e.id DESC");
    $stmt->execute([$ongId, $id]);
    $entregas = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $ex) {
    $erroBanco = true;
}

if ($mae) {
    try {
        $stmt = $pdo->prepare("SELECT a.id, a.data_atendimento, a.tipo, a.descricao, a.entrega_id, om.nome AS membro_nome
                               FROM atendimentos a
                               LEFT JOIN ong_membros om ON om.id = a.membro_id AND om.ong_id = a.ong_id
                               WHERE a.ong_id = ? AND a.mae_id = ?
                               ORDER BY a.data_atendimento DESC, a.id DESC");
        $stmt->execute([$ongId, $id]);
        $atendimentos = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $ex) {
        $erroAtendimentos = true;
    }
}

$anonimizada = !empty($mae['anonimizada_em']);
gestaoInicio($mae['nome'] ?? 'Mãe atendida', 'maes');
?>
<?php if (!$mae): ?>
    <?php avisoBanco(); ?>
<?php else: ?>
    <a href="maes.php" class="btn-voltar"><span class="btn-voltar__icone" aria-hidden="true">←</span> Voltar para mães atendidas</a>
    <h1><?= e($mae['nome']) ?></h1>

    <?php if ($erroBanco): ?>
        <?php avisoBanco(); ?>
    <?php endif; ?>

    <section class="painel">
        <p><strong>Situação:</strong>
            <?php if ($anonimizada): ?>
                <span class="badge badge-perigo">Anonimizada em <?= e(dataBr($mae['anonimizada_em'])) ?></span>
            <?php elseif ((int) $mae['ativa']): ?>
                <span class="badge badge-sucesso">Ativa</span>
            <?php else: ?>
                <span class="badge badge-perigo">Desativada</span>
            <?php endif; ?>
        </p>
        <?php if (!$anonimizada): ?>
            <p><strong>Consentimento:</strong>
                <?php if ((int) ($mae['consentimento'] ?? 0)): ?>
                    <span class="badge badge-sucesso">Sim</span> em <?= e(dataBr($mae['consentimento_em'])) ?>
                <?php else: ?>
                    <span class="badge badge-aviso">Não registrado</span>
                <?php endif; ?>
            </p>
        <?php endif; ?>
        <p><strong>Telefone:</strong> <?= e($mae['telefone']) ?: '-' ?></p>
        <p><strong>Endereço:</strong> <?= e($mae['endereco']) ?: '-' ?></p>
        <p><strong>Cidade:</strong> <?= e(trim(($mae['cidade'] ?? '') . ($mae['estado'] ? ', ' . $mae['estado'] : ''), ', ')) ?: '-' ?></p>
        <p><strong>Renda familiar:</strong> <?= e(dinheiroBr($mae['renda_familiar'])) ?: '-' ?></p>
        <p><strong>Dependentes:</strong> <?= $mae['num_dependentes'] !== null ? (int) $mae['num_dependentes'] : '-' ?></p>
        <p><strong>Moradia:</strong> <?= e($mae['tipo_moradia']) ?: '-' ?></p>
        <p><strong>Benefício social:</strong> <?= e($mae['beneficio_social']) ?: '-' ?></p>
        <p><strong>Situação de vulnerabilidade:</strong> <?= nl2br(e($mae['situacao_vulnerabilidade'])) ?: '-' ?></p>
        <p><strong>Cadastrada em:</strong> <?= e(dataBr($mae['criado_em'])) ?></p>

        <?php if (!$anonimizada): ?>
            <div class="acoes">
                <?php if ((int) $mae['ativa']): ?>
                    <a class="btn btn-primary" href="entrega_nova.php?mae=<?= (int) $id ?>">Nova entrega</a>
                    <a class="btn btn-outline" href="atendimentos.php?mae=<?= (int) $id ?>#novo">Registrar atendimento</a>
                <?php endif; ?>
                <a class="btn btn-outline" href="mae_form.php?id=<?= (int) $id ?>">Editar</a>
            </div>
        <?php endif; ?>
    </section>

    <section class="painel">
        <h2>Entregas (<?= count($entregas) ?>)</h2>
        <?php if (empty($entregas)): ?>
            <p class="vazio">Nenhuma entrega para esta mãe ainda.</p>
        <?php else: ?>
            <ul class="lista">
                <?php foreach ($entregas as $ent): ?>
                    <li>
                        <p><strong><?= e(dataBr($ent['data_entrega'])) ?>:</strong> <?= e($ent['itens']) ?><?= $ent['observacoes'] ? '. ' . e($ent['observacoes']) : '' ?></p>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>

    <section class="painel">
        <h2>Atendimentos (<?= count($atendimentos) ?>)</h2>
        <?php if ($erroAtendimentos): ?>
            <p class="vazio">O histórico de atendimentos ainda não está disponível.</p>
        <?php elseif (empty($atendimentos)): ?>
            <p class="vazio">Nenhum atendimento registrado ainda.</p>
        <?php else: ?>
            <ul class="lista">
                <?php foreach ($atendimentos as $at): ?>
                    <li>
                        <p><strong><?= e(dataBr($at['data_atendimento'])) ?>:</strong> <span class="badge badge-info"><?= e(GESTAO_TIPOS_ATENDIMENTO[$at['tipo']] ?? $at['tipo']) ?></span><?= $at['descricao'] ? '. ' . e($at['descricao']) : '' ?><?= $at['membro_nome'] ? ' (' . e($at['membro_nome']) . ')' : '' ?></p>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>

    <?php if (!$anonimizada): ?>
        <section class="painel">
            <h2>Cadastro</h2>
            <?php if ((int) $mae['ativa']): ?>
                <p>Desative quando a mãe não for mais atendida. Nada é apagado.</p>
                <form method="post" action="../actions/gestao_mae_status.php">
                    <?= campoCsrf() ?>
                    <input type="hidden" name="id" value="<?= (int) $id ?>">
                    <input type="hidden" name="ativa" value="0">
                    <button type="submit" class="btn btn-outline">Desativar</button>
                </form>
            <?php else: ?>
                <p>Reative para voltar a registrar entregas e atendimentos.</p>
                <form method="post" action="../actions/gestao_mae_status.php">
                    <?= campoCsrf() ?>
                    <input type="hidden" name="id" value="<?= (int) $id ?>">
                    <input type="hidden" name="ativa" value="1">
                    <button type="submit" class="btn btn-primary">Reativar</button>
                </form>
            <?php endif; ?>

            <h2>Anonimizar dados (LGPD)</h2>
            <p>Apaga nome, telefone, endereço, renda, benefício e descrições dos atendimentos. As entregas continuam nos relatórios sem identificar a mãe. Não dá para desfazer.</p>
            <form method="post" action="../actions/gestao_mae_anonimizar.php">
                <?= campoCsrf() ?>
                <input type="hidden" name="id" value="<?= (int) $id ?>">
                <label class="caixa">
                    <input type="checkbox" name="confirmar" value="1" required>
                    Entendi que não dá para desfazer
                </label>
                <button type="submit" class="btn btn-danger">Anonimizar dados (LGPD)</button>
            </form>
        </section>
    <?php endif; ?>
<?php endif; ?>
<?php gestaoFim(); ?>
