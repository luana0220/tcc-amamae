<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/conexao.php';
require_once __DIR__ . '/autenticarUsuario.php';
exigirLogin(['ong']);

$ongId = (int) $_SESSION['usuario_id'];
$ongNome = $_SESSION['usuario_nome'] ?? 'ONG';

const GESTAO_PAPEIS = [
    'admin' => 'Administração',
    'atendimento' => 'Atendimento',
    'voluntario' => 'Voluntariado',
];

const GESTAO_TIPOS_ATENDIMENTO = [
    'triagem' => 'Triagem',
    'visita' => 'Visita',
    'encaminhamento' => 'Encaminhamento',
    'entrega' => 'Entrega',
    'outro' => 'Outro',
];

const GESTAO_ORIGENS = [
    'doacao_plataforma' => 'Doação pela plataforma',
    'doacao_direta' => 'Doação direta',
    'entrega' => 'Entrega a mãe',
    'ajuste' => 'Ajuste de estoque',
];

const GESTAO_MORADIAS = ['Própria', 'Alugada', 'Cedida', 'Ocupação', 'Abrigo', 'Situação de rua', 'Outra'];

const GESTAO_DIAS_VALIDADE = 30;

if (empty($_SESSION['gestao_csrf'])) {
    $_SESSION['gestao_csrf'] = bin2hex(random_bytes(32));
}

function e($valor): string
{
    return htmlspecialchars((string) ($valor ?? ''), ENT_QUOTES, 'UTF-8');
}

function campoCsrf(): string
{
    return '<input type="hidden" name="csrf" value="' . e($_SESSION['gestao_csrf']) . '">';
}

function validarPost(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        exit('Método não permitido.');
    }
    $token = $_POST['csrf'] ?? '';
    if (!is_string($token) || !hash_equals($_SESSION['gestao_csrf'], $token)) {
        http_response_code(400);
        exit('Formulário expirado. Volte, recarregue a página e tente de novo.');
    }
}

function avisar(string $tipo, string $mensagem): void
{
    $_SESSION['gestao_aviso'] = ['tipo' => $tipo, 'mensagem' => $mensagem];
}

function redirecionar(string $destino): void
{
    header('Location: ' . $destino);
    exit;
}

function mostrarAviso(): void
{
    if (empty($_SESSION['gestao_aviso'])) {
        return;
    }
    $aviso = $_SESSION['gestao_aviso'];
    unset($_SESSION['gestao_aviso']);
    $classe = $aviso['tipo'] === 'sucesso' ? 'alert-success' : ($aviso['tipo'] === 'atencao' ? 'alert-warning' : 'alert-danger');
    echo '<div class="alert ' . $classe . '" role="status">' . e($aviso['mensagem']) . '</div>';
}

function avisoBanco(): void
{
    echo '<div class="alert alert-warning" role="alert"><div><strong>Não foi possível carregar estes dados agora.</strong><br>O banco de dados ainda não tem as tabelas da gestão da ONG ou está fora do ar. Peça ajuda à equipe técnica.</div></div>';
}

function mensagemBanco(PDOException $ex, string $padrao): string
{
    if ($ex->getCode() !== '45000') {
        return $padrao;
    }
    $texto = $ex->errorInfo[2] ?? '';
    if ($texto === '' && preg_match('/1644\s+(.+)$/', $ex->getMessage(), $m)) {
        $texto = $m[1];
    }
    $traducoes = [
        'Estoque insuficiente' => 'Estoque insuficiente: não há unidades suficientes de um dos itens.',
        'Mae anonimizada nao se altera' => 'Este cadastro foi anonimizado e não pode mais ser alterado.',
        'Item nao pertence a ONG da entrega' => 'Um dos itens não pertence ao estoque da sua ONG.',
        'Item nao pertence a ONG da movimentacao' => 'Este item não pertence ao estoque da sua ONG.',
    ];
    return $traducoes[$texto] ?? ($texto !== '' ? $texto : $padrao);
}

function textoPost(string $campo, int $limite = 255): ?string
{
    $valor = trim((string) ($_POST[$campo] ?? ''));
    if ($valor === '') {
        return null;
    }
    return mb_substr($valor, 0, $limite);
}

function inteiroPost(string $campo): ?int
{
    $valor = trim((string) ($_POST[$campo] ?? ''));
    if ($valor === '' || filter_var($valor, FILTER_VALIDATE_INT) === false) {
        return null;
    }
    return (int) $valor;
}

function dataValida(?string $data): ?string
{
    if ($data === null || $data === '') {
        return null;
    }
    $d = DateTime::createFromFormat('Y-m-d', $data);
    return ($d && $d->format('Y-m-d') === $data) ? $data : null;
}

function dataBr(?string $data): string
{
    if (!$data) {
        return '';
    }
    $t = strtotime($data);
    return $t ? date('d/m/Y', $t) : '';
}

function dinheiroBr($valor): string
{
    if ($valor === null || $valor === '') {
        return '';
    }
    return 'R$ ' . number_format((float) $valor, 2, ',', '.');
}

function numeroBr($valor): string
{
    return number_format((int) $valor, 0, ',', '.');
}

function iniciais(string $nome): string
{
    $partes = preg_split('/\s+/', trim($nome));
    $ini = mb_substr($partes[0] ?? '', 0, 1);
    if (count($partes) > 1) {
        $ini .= mb_substr(end($partes), 0, 1);
    }
    return mb_strtoupper($ini);
}

function situacaoValidade(?string $validade): ?string
{
    if (!$validade) {
        return null;
    }
    $hoje = new DateTime('today');
    $data = new DateTime($validade);
    if ($data < $hoje) {
        return 'vencido';
    }
    if ($hoje->diff($data)->days <= GESTAO_DIAS_VALIDADE) {
        return 'vencendo';
    }
    return null;
}

function gestaoInicio(string $titulo, string $secao): void
{
    global $pdo, $ongNome;
    $paginaAtual = 'gestao';
    ?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <script src="js/preferencias.js"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($titulo) ?> | Amamãe</title>
    <link rel="icon" type="image/x-icon" href="../image/heart.png">
    <link rel="stylesheet" href="../css/base.css">
    <link rel="stylesheet" href="../css/header.css">
    <link rel="stylesheet" href="../css/dashboard.css">
    <link rel="stylesheet" href="../css/gestao.css">
</head>

<body class="gestao">
    <?php require __DIR__ . '/headers/headerPagina.php'; ?>
    <div class="gestao-shell">
        <?php require __DIR__ . '/menuGestao.php'; ?>
        <main class="gestao-conteudo" id="conteudo">
            <?php mostrarAviso(); ?>
    <?php
}

function solicitacoesMaes(): ?array
{
    global $pdo, $ongId;
    try {
        $stmt = $pdo->prepare("SELECT s.usuario_id, s.dados, s.data_solicitacao, p.descricao, pf.nome
                               FROM solicitacoes s
                               JOIN posts p ON p.id = s.post_id AND p.usuario_id = :ong
                               JOIN usuarios u ON u.id = s.usuario_id AND u.tipo = 'mae'
                               JOIN perfis pf ON pf.usuario_id = s.usuario_id
                               WHERE s.tipo = 'mae' AND s.status = 'pendente'
                               ORDER BY s.data_solicitacao DESC
                               LIMIT 20");
        $stmt->execute(['ong' => $ongId]);
        $linhas = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $stmt = $pdo->prepare("SELECT nome, quantidade_atual FROM estoque_itens WHERE ong_id = ? AND ativo = 1 ORDER BY nome");
        $stmt->execute([$ongId]);
        $estoque = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $ex) {
        return null;
    }

    $lista = [];
    foreach ($linhas as $linha) {
        $dados = json_decode((string) $linha['dados'], true);
        $quantidade = is_array($dados) && isset($dados['quantidade']) && $dados['quantidade'] !== '' ? $dados['quantidade'] : null;
        $descricao = (string) $linha['descricao'];
        $emEstoque = null;
        foreach ($estoque as $item) {
            $nome = (string) $item['nome'];
            if ($nome !== '' && $descricao !== '' && (mb_stripos($descricao, $nome) !== false || mb_stripos($nome, $descricao) !== false)) {
                $emEstoque = (int) $item['quantidade_atual'];
                break;
            }
        }
        $lista[] = [
            'usuario_id' => (int) $linha['usuario_id'],
            'nome' => $linha['nome'],
            'descricao' => $descricao,
            'quantidade' => $quantidade,
            'em_estoque' => $emEstoque,
            'data' => $linha['data_solicitacao'],
        ];
    }
    return $lista;
}

function gestaoLateral(): void
{
    $solicitacoes = solicitacoesMaes();
    ?>
        <aside class="gestao-lateral" aria-label="Solicitações de mães pendentes">
            <h2>Solicitações de mães <?php if ($solicitacoes !== null): ?><span class="badge badge-info"><?= count($solicitacoes) ?></span><?php endif; ?></h2>
            <?php if ($solicitacoes === null): ?>
                <p class="vazio">Não foi possível carregar.</p>
            <?php elseif (empty($solicitacoes)): ?>
                <p class="vazio">Nenhuma solicitação pendente.</p>
            <?php else: ?>
                <ul class="lateral-lista">
                    <?php foreach ($solicitacoes as $sol): ?>
                        <li>
                            <p class="lateral-nome"><?= e($sol['nome']) ?></p>
                            <p>Pediu: <?= e($sol['descricao']) ?></p>
                            <p>Quantidade pedida: <?= $sol['quantidade'] !== null ? e($sol['quantidade']) : '-' ?></p>
                            <p>Em estoque: <?= $sol['em_estoque'] !== null ? numeroBr($sol['em_estoque']) : 'sem item no estoque' ?></p>
                            <p class="dica"><?= e(dataBr($sol['data'])) ?></p>
                            <a class="btn btn-outline lateral-chat" href="mensagens.php?id=<?= $sol['usuario_id'] ?>">Chat</a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </aside>
    <?php
}

function gestaoFim(): void
{
    ?>
        </main>
        <?php gestaoLateral(); ?>
    </div>
    <script src="../js/preferencias.js"></script>
</body>

</html>
    <?php
}
