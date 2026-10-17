<?php
require_once '../includes/gestao.php';

$editarId = filter_input(INPUT_GET, 'editar', FILTER_VALIDATE_INT) ?: null;
$erroBanco = false;
$membros = [];
$form = ['nome' => '', 'email' => '', 'telefone' => '', 'papel' => 'voluntario', 'ativo' => 1];

try {
    $stmt = $pdo->prepare("SELECT m.id, m.nome, m.email, m.telefone, m.papel, m.ativo,
                                  (SELECT COUNT(*) FROM atendimentos a WHERE a.membro_id = m.id AND a.ong_id = m.ong_id) AS atendimentos
                           FROM ong_membros m
                           WHERE m.ong_id = ?
                           ORDER BY m.ativo DESC, m.nome ASC");
    $stmt->execute([$ongId]);
    $membros = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $ex) {
    $erroBanco = true;
}

if ($editarId) {
    $achou = false;
    foreach ($membros as $mb) {
        if ((int) $mb['id'] === $editarId) {
            $form = $mb;
            $achou = true;
        }
    }
    if (!$achou && !$erroBanco) {
        avisar('erro', 'Pessoa não encontrada.');
        redirecionar('equipe.php');
    }
}

if (!empty($_SESSION['gestao_form_membro'])) {
    $form = array_merge($form, $_SESSION['gestao_form_membro']);
    unset($_SESSION['gestao_form_membro']);
}

gestaoInicio('Equipe', 'equipe');
?>
<h1>Equipe</h1>

<?php if ($erroBanco): ?>
    <?php avisoBanco(); ?>
<?php endif; ?>

<form class="painel form-gestao" id="formulario" method="post" action="../actions/gestao_membro_salvar.php">
    <h2><?= $editarId ? 'Editar pessoa' : 'Adicionar pessoa' ?></h2>
    <?= campoCsrf() ?>
    <?php if ($editarId): ?>
        <input type="hidden" name="id" value="<?= (int) $editarId ?>">
    <?php endif; ?>
    <div class="campos">
        <label for="nome">Nome *
            <input type="text" id="nome" name="nome" maxlength="150" required value="<?= e($form['nome']) ?>">
        </label>
        <label for="papel">Função *
            <select id="papel" name="papel" required>
                <?php foreach (GESTAO_PAPEIS as $valor => $rotulo): ?>
                    <option value="<?= e($valor) ?>" <?= $form['papel'] === $valor ? 'selected' : '' ?>><?= e($rotulo) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label for="email">E-mail
            <input type="email" id="email" name="email" maxlength="150" value="<?= e($form['email']) ?>">
        </label>
        <label for="telefone">Telefone
            <input type="tel" id="telefone" name="telefone" maxlength="20" value="<?= e($form['telefone']) ?>">
        </label>
    </div>
    <?php if ($editarId): ?>
        <label class="caixa">
            <input type="checkbox" name="ativo" value="1" <?= (int) $form['ativo'] ? 'checked' : '' ?>>
            Ainda faz parte da equipe
        </label>
    <?php endif; ?>
    <div class="acoes">
        <button type="submit" class="btn btn-primary">Salvar</button>
        <?php if ($editarId): ?>
            <a class="btn btn-outline" href="equipe.php">Cancelar</a>
        <?php endif; ?>
    </div>
</form>

<section class="painel">
    <h2>Pessoas cadastradas</h2>
    <?php if (empty($membros)): ?>
        <p class="vazio">Ninguém cadastrado ainda.</p>
    <?php else: ?>
        <table class="tabela">
            <thead>
                <tr>
                    <th scope="col">Nome</th>
                    <th scope="col">Função</th>
                    <th scope="col">Contato</th>
                    <th scope="col" class="num">Atendimentos</th>
                    <th scope="col">Situação</th>
                    <th scope="col"><span class="sr-only">Ações</span></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($membros as $mb): ?>
                    <tr>
                        <td data-rotulo="Nome"><?= e($mb['nome']) ?></td>
                        <td data-rotulo="Função"><span class="badge badge-info"><?= e(GESTAO_PAPEIS[$mb['papel']] ?? $mb['papel']) ?></span></td>
                        <td data-rotulo="Contato"><?= e(implode(', ', array_filter([$mb['email'], $mb['telefone']]))) ?: '-' ?></td>
                        <td data-rotulo="Atendimentos" class="num"><?= numeroBr($mb['atendimentos']) ?></td>
                        <td data-rotulo="Situação">
                            <?php if ((int) $mb['ativo']): ?>
                                <span class="badge badge-sucesso">Ativa</span>
                            <?php else: ?>
                                <span class="badge badge-aviso">Saiu da equipe</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="acoes">
                                <a class="btn btn-sm btn-outline" href="equipe.php?editar=<?= (int) $mb['id'] ?>#formulario">Editar</a>
                                <form method="post" action="../actions/gestao_membro_excluir.php" class="acoes">
                                    <?= campoCsrf() ?>
                                    <input type="hidden" name="id" value="<?= (int) $mb['id'] ?>">
                                    <label class="caixa">
                                        <input type="checkbox" name="confirmar" value="1" required>
                                        Confirmo
                                    </label>
                                    <button type="submit" class="btn btn-sm btn-outline">Excluir</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <p class="dica">Ao excluir, os atendimentos da pessoa continuam salvos, só sem o nome dela. Prefira desmarcar "Ainda faz parte da equipe".</p>
    <?php endif; ?>
</section>
<?php gestaoFim(); ?>
