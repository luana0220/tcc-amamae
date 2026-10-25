<?php
$itensMenu = [
    'dashboard' => ['dashboard.php', 'Visão geral'],
    'maes' => ['maes.php', 'Mães cadastradas'],
    'estoque' => ['estoque.php', 'Estoque'],
    'pendentes' => ['doacoesPendentes.php', 'Doações pendentes'],
    'doacoes' => ['doacoesRecebidas.php', 'Doações recebidas'],
    'entregas' => ['entregas.php', 'Entregas'],
    'atendimentos' => ['atendimentos.php', 'Atendimentos'],
    'relatorios' => ['relatorios.php', 'Relatórios'],
    'equipe' => ['equipe.php', 'Equipe'],
];
?>
<nav class="gestao-menu" aria-label="Menu da gestão da ONG">
    <ul>
        <?php foreach ($itensMenu as $chave => [$link, $rotulo]): ?>
            <li><a href="<?= e($link) ?>" class="<?= $secao === $chave ? 'ativo' : '' ?>" <?= $secao === $chave ? 'aria-current="page"' : '' ?>><?= e($rotulo) ?></a></li>
        <?php endforeach; ?>
        <li><a href="../feed.php">Voltar ao feed</a></li>
    </ul>
</nav>
