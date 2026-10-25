<?php
require_once '../includes/gestao.php';
require_once '../includes/cartaoDoacao.php';

$erroBanco = false;
$pendentes = [];
$itens = [];
$categorias = [];

try {
    $stmt = $pdo->prepare("SELECT d.id, d.origem, d.itens_doacao, d.quantidade, d.observacoes, d.data_limite, d.criado_em,
                                  pf.nome AS doador_nome
                           FROM doacoes d
                           LEFT JOIN perfis pf ON pf.usuario_id = d.doador_id
                           WHERE d.ong_id = ? AND d.status = 'pendente'
                           ORDER BY d.criado_em DESC, d.id DESC");
    $stmt->execute([$ongId]);
    $pendentes = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $stmt = $pdo->prepare("SELECT id, nome, quantidade_atual FROM estoque_itens
                           WHERE ong_id = ? AND ativo = 1 ORDER BY nome");
    $stmt->execute([$ongId]);
    $itens = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $categorias = $pdo->query("SELECT id, nome FROM categorias_doacoes ORDER BY nome")->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $ex) {
    $erroBanco = true;
}

gestaoInicio('Doações pendentes', 'pendentes');
?>
<h1>Doações pendentes</h1>
<p class="dica">Doações que ainda não chegaram. Quando a doação chegar, confirme aqui e ela entra no estoque.</p>

<?php if ($erroBanco): ?>
    <?php avisoBanco(); ?>
<?php elseif (empty($pendentes)): ?>
    <p class="vazio">Nenhuma doação pendente.</p>
<?php else: ?>
    <?php foreach ($pendentes as $d): ?>
        <?php cartaoDoacao($d, $itens, $categorias, true, 'pendentes'); ?>
    <?php endforeach; ?>
<?php endif; ?>
<?php scriptItemNovo(); ?>
<?php gestaoFim(); ?>
