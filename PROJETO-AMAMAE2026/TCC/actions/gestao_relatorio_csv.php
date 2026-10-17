<?php
require_once __DIR__ . '/../includes/gestao.php';
require_once __DIR__ . '/../includes/relatoriosGestao.php';

[$inicio, $fim] = periodoRelatorio();
$tipo = $_GET['tipo'] ?? '';

try {
    switch ($tipo) {
        case 'recebido':
            $cabecalho = ['Mês', 'Origem', 'Quantidade'];
            $linhas = array_map(fn($l) => [mesBr($l['mes']), GESTAO_ORIGENS[$l['origem']] ?? $l['origem'], (int) $l['recebido']],
                relatorioRecebido($pdo, $ongId, $inicio, $fim));
            $nome = 'recebido';
            break;
        case 'familias':
            $cabecalho = ['Mãe', 'Entregas', 'Itens'];
            $linhas = array_map(fn($l) => [$l['nome'], (int) $l['entregas'], (int) $l['total']],
                relatorioPorFamilia($pdo, $ongId, $inicio, $fim));
            $nome = 'entregue-por-familia';
            break;
        case 'itens':
            $cabecalho = ['Item', 'Categoria', 'Quantidade recebida'];
            $linhas = array_map(fn($l) => [$l['nome'], $l['categoria'] ?? '', (int) $l['total']],
                relatorioMaisDoados($pdo, $ongId, $inicio, $fim));
            $nome = 'itens-mais-doados';
            break;
        default:
            avisar('erro', 'Relatório desconhecido.');
            redirecionar('../paginas/relatorios.php');
    }
} catch (PDOException $ex) {
    avisar('erro', 'Não foi possível gerar o arquivo agora. Tente de novo.');
    redirecionar('../paginas/relatorios.php?' . http_build_query(['inicio' => $inicio, 'fim' => $fim]));
}

$arquivo = 'amamae-' . $nome . '-' . $inicio . '-a-' . $fim . '.csv';
header('Content-Type: text/csv; charset=UTF-8');
header('Content-Disposition: attachment; filename="' . $arquivo . '"');
header('Cache-Control: no-store');

$saida = fopen('php://output', 'w');
fwrite($saida, "\xEF\xBB\xBF");
$seguro = fn($v) => is_string($v) && preg_match('/^[=+\-@\t\r]/', $v) ? "'" . $v : $v;
fputcsv($saida, $cabecalho, ';', '"', '\\');
foreach ($linhas as $linha) {
    fputcsv($saida, array_map($seguro, $linha), ';', '"', '\\');
}
fclose($saida);
exit;
