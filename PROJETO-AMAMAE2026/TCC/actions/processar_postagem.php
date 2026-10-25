<?php
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Método não permitido.']);
    exit;
}

if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../config/conexao.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/upload_imagem.php';
require_once __DIR__ . '/geocode.php';
csrf_exigir('json');

if (!isset($_SESSION['usuario_id']) || ($_SESSION['usuario_logado'] ?? false) !== true) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Usuário não logado']);
    exit;
}
if (!in_array($_SESSION['usuario_tipo'] ?? '', ['doador', 'ong'], true)) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Apenas ONGs e doadores podem publicar.']);
    exit;
}

$usuario_id = (int) $_SESSION['usuario_id'];
$descricao = trim($_POST['descricao'] ?? '');
$tipo = $_SESSION['usuario_tipo']; // nunca confiar no tipo enviado pelo navegador
if ($tipo === 'doador') {
    $subtipo = 'oferta';
} else {
    $subtipo = $_POST['subtipo'] ?? 'oferta';
    if (!in_array($subtipo, ['oferta', 'necessidade'], true)) $subtipo = 'oferta';
}
$categoria = trim($_POST['categoria'] ?? '');
$quantidade = $_POST['quantidade'] ?? null;
$cidade = trim($_POST['cidade'] ?? '');
$estado = trim($_POST['estado'] ?? '');
$bairro = trim($_POST['bairro'] ?? '');
$data_limite = $_POST['data_limite'] ?? null;
$observacoes = trim($_POST['observacoes'] ?? '');
if ($categoria !== 'Alimentos' || $data_limite === '') $data_limite = null;

if ($descricao === '' || $categoria === '') {
    echo json_encode(['success' => false, 'message' => 'Preencha todos os campos obrigatórios']); exit;
}
if ($estado === '' || $cidade === '' || $bairro === '') {
    echo json_encode(['success' => false, 'message' => 'Preencha estado, cidade e bairro.']); exit;
}
if ($quantidade !== null && $quantidade !== '' && (!ctype_digit((string)$quantidade) || (int)$quantidade < 1)) {
    echo json_encode(['success' => false, 'message' => 'Quantidade inválida.']); exit;
}

$entrega = null;
if ($tipo === 'doador') {
    $entrega = $_POST['entrega'] ?? '';
    if (!in_array($entrega, ['consigo_entregar', 'preciso_que_busquem'], true)) {
        echo json_encode(['success' => false, 'message' => 'Escolha se consegue entregar ou precisa que busquem.']); exit;
    }
}

$arquivos = upload_imagem_lista('imagens');
if (count($arquivos) > UPLOAD_IMAGEM_MAX_ARQUIVOS) {
    echo json_encode(['success' => false, 'message' => 'Envie no máximo ' . UPLOAD_IMAGEM_MAX_ARQUIVOS . ' imagens por postagem.']); exit;
}
$validadas = [];
foreach ($arquivos as $i => $arquivo) {
    $r = upload_imagem_validar($arquivo);
    if (!$r['ok']) { echo json_encode(['success'=>false,'message'=>'Imagem '.($i+1).': '.$r['erro']]); exit; }
    $validadas[] = ['tmp'=>$arquivo['tmp_name'], 'ext'=>$r['ext']];
}

$uploadDir = __DIR__ . '/../uploads/posts/';
if ($validadas && !upload_pasta_segura($uploadDir)) {
    error_log('Pasta de uploads indisponível: '.$uploadDir);
    http_response_code(500); echo json_encode(['success'=>false,'message'=>'Não foi possível salvar as imagens agora.']); exit;
}

$coordenadas = geocode_nominatim("$bairro, $cidade, $estado, Brasil");
if ($coordenadas === null) $coordenadas = geocode_nominatim("$cidade, $estado, Brasil");
$latitude = $coordenadas['lat'] ?? null;
$longitude = $coordenadas['lon'] ?? null;
$gravados = [];

try {
    $pdo->beginTransaction();
    $sql = "INSERT INTO posts (usuario_id, descricao, tipo, subtipo, categoria, quantidade, entrega, cidade, bairro, estado, latitude, longitude, data_limite, observacoes) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$usuario_id,$descricao,$tipo,$subtipo,$categoria,$quantidade ?: null,$entrega,$cidade,$bairro,$estado,$latitude,$longitude,$data_limite,$observacoes ?: null]);
    $postagem_id = $pdo->lastInsertId();
    $stmtImagem = $pdo->prepare("INSERT INTO postagem_imagens(postagem_id, caminho_imagem, ordem) VALUES (?, ?, ?)");
    $imagens_salvas = [];
    foreach ($validadas as $i => $imagem) {
        $nome = upload_nome_aleatorio($imagem['ext']);
        $destino = $uploadDir.$nome;
        if (!move_uploaded_file($imagem['tmp'], $destino)) throw new RuntimeException('Falha ao salvar imagem.');
        $gravados[] = $destino;
        $caminhoBanco = 'uploads/posts/'.$nome;
        $stmtImagem->execute([$postagem_id,$caminhoBanco,$i]);
        $imagens_salvas[] = $nome;
    }
    $pdo->commit();
    echo json_encode(['success'=>true,'message'=>'Postagem criada com sucesso!','post_id'=>$postagem_id,'imagens_salvas'=>$imagens_salvas]);
} catch (Throwable $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    foreach ($gravados as $f) if (is_file($f)) @unlink($f);
    error_log('Erro em processar_postagem.php: '.$e->getMessage());
    http_response_code(500);
    echo json_encode(['success'=>false,'message'=>'Não foi possível criar a postagem. Tente novamente.']);
}
