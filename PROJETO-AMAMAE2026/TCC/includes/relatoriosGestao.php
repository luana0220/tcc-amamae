<?php
function periodoRelatorio(): array
{
    $inicio = dataValida($_GET['inicio'] ?? '') ?? date('Y-m-01');
    $fim = dataValida($_GET['fim'] ?? '') ?? date('Y-m-d');
    if ($inicio > $fim) {
        [$inicio, $fim] = [$fim, $inicio];
    }
    return [$inicio, $fim];
}

function relatorioRecebido(PDO $pdo, int $ongId, string $inicio, string $fim): array
{
    $stmt = $pdo->prepare("SELECT DATE_FORMAT(mv.criado_em, '%Y-%m') AS mes, mv.origem, SUM(mv.quantidade) AS recebido
                           FROM estoque_movimentacoes mv
                           WHERE mv.ong_id = ? AND mv.tipo = 'entrada' AND mv.origem IN ('doacao_plataforma', 'doacao_direta')
                             AND mv.criado_em >= ? AND mv.criado_em < DATE_ADD(?, INTERVAL 1 DAY)
                           GROUP BY mes, mv.origem
                           ORDER BY mes ASC, mv.origem ASC");
    $stmt->execute([$ongId, $inicio, $fim]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function relatorioPorFamilia(PDO $pdo, int $ongId, string $inicio, string $fim): array
{
    $stmt = $pdo->prepare("SELECT m.id, m.nome, COUNT(DISTINCT e.id) AS entregas, COALESCE(SUM(ei.quantidade), 0) AS total
                           FROM entregas e
                           JOIN maes_atendidas m ON m.id = e.mae_id AND m.ong_id = e.ong_id
                           JOIN entrega_itens ei ON ei.entrega_id = e.id
                           WHERE e.ong_id = ? AND e.data_entrega BETWEEN ? AND ?
                           GROUP BY m.id, m.nome
                           ORDER BY total DESC, m.nome ASC");
    $stmt->execute([$ongId, $inicio, $fim]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function relatorioMaisDoados(PDO $pdo, int $ongId, string $inicio, string $fim): array
{
    $stmt = $pdo->prepare("SELECT i.id, i.nome, c.nome AS categoria, SUM(mv.quantidade) AS total
                           FROM estoque_movimentacoes mv
                           JOIN estoque_itens i ON i.id = mv.item_id AND i.ong_id = mv.ong_id
                           LEFT JOIN categorias_doacoes c ON c.id = i.categoria_id
                           WHERE mv.ong_id = ? AND mv.tipo = 'entrada' AND mv.origem IN ('doacao_plataforma', 'doacao_direta')
                             AND mv.criado_em >= ? AND mv.criado_em < DATE_ADD(?, INTERVAL 1 DAY)
                           GROUP BY i.id, i.nome, c.nome
                           ORDER BY total DESC, i.nome ASC
                           LIMIT 10");
    $stmt->execute([$ongId, $inicio, $fim]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function mesBr(string $anoMes): string
{
    $meses = ['jan', 'fev', 'mar', 'abr', 'mai', 'jun', 'jul', 'ago', 'set', 'out', 'nov', 'dez'];
    [$ano, $mes] = array_map('intval', explode('-', $anoMes));
    return ($meses[$mes - 1] ?? $mes) . '/' . $ano;
}
