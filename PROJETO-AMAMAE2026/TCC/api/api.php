<?php
require '../config/conexao.php';
session_start();

$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$per_page = 6;
$offset = ($page - 1) * $per_page;
$categoria = $_GET['categoria'] ?? '';

$usuario_id = $_SESSION['usuario_id'] ?? null;

$tipo_usuario = null;
if ($usuario_id) {
    $stmtTipo = $pdo->prepare("SELECT tipo FROM usuarios WHERE id = ?");
    $stmtTipo->execute([$usuario_id]);
    $tipo_usuario = $stmtTipo->fetchColumn();
}

$params = [];
$param_types = [];

$restricao = "";
if ($tipo_usuario === 'mae' || $tipo_usuario === 'doador') {
    
    $restricao = " AND (u.tipo = 'ong' OR p.usuario_id = ?)";
    $params[] = $usuario_id;
    $param_types[] = PDO::PARAM_INT;
}

try {
    $sql_ids = "SELECT p.id 
                FROM posts p 
                JOIN usuarios u ON p.usuario_id = u.id
                WHERE 1=1";

    $sql_ids .= $restricao;

    if (!empty($categoria) && $categoria !== 'todas') {
        $sql_ids .= " AND p.categoria = ?";
        $params[] = $categoria;
        $param_types[] = PDO::PARAM_STR;
    }

    $sql_ids .= " ORDER BY p.criado_em DESC 
                LIMIT ? OFFSET ?";

    $params[] = $per_page;
    $param_types[] = PDO::PARAM_INT;
    $params[] = $offset;
    $param_types[] = PDO::PARAM_INT;

    $stmt_ids = $pdo->prepare($sql_ids);

    foreach ($params as $index => $value) {
        $stmt_ids->bindValue($index + 1, $value, $param_types[$index]);
    }

    $stmt_ids->execute();
    $post_ids = $stmt_ids->fetchAll(PDO::FETCH_COLUMN);

    if (empty($post_ids)) {
        echo json_encode([]);
        exit;
    }

    $placeholders = str_repeat('?,', count($post_ids) - 1) . '?';
    $sql = "SELECT 
                p.id, 
                p.descricao, 
                p.categoria, 
                p.quantidade, 
                p.tipo,
                CONCAT(p.cidade, ', ', p.estado) AS localizacao, 
                p.cidade, 
                p.estado, 
                p.data_limite, 
                p.observacoes, 
                p.criado_em,
                u.id AS usuario_id, 
                u.email, 
                u.tipo AS usuario_tipo,
                pf.telefone, 
                pf.nome, 
                pf.foto_perfil
            FROM posts p
            JOIN usuarios u ON p.usuario_id = u.id
            LEFT JOIN perfis pf ON u.id = pf.usuario_id
            WHERE p.id IN ($placeholders)
            ORDER BY p.criado_em DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($post_ids);
    $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($posts as &$post) {
        $sql_imagens = "SELECT caminho_imagem FROM postagem_imagens 
                        WHERE postagem_id = ? ORDER BY ordem";
        $stmt_img = $pdo->prepare($sql_imagens);
        $stmt_img->execute([$post['id']]);
        $imagens = $stmt_img->fetchAll(PDO::FETCH_COLUMN);

        $post['imagens'] = $imagens;
        $post['imagem'] = !empty($imagens) ? $imagens[0] : null;
        $post['tipo'] = $post['usuario_tipo'] ?? $post['tipo'];
        $post['data'] = date('Y-m-d', strtotime($post['criado_em']));
        $post['data_postagem'] = $post['criado_em'];
    }

    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($posts);

} catch (Exception $e) {
    error_log("Erro na API: " . $e->getMessage());
    header('Content-Type: application/json; charset=utf-8');
    http_response_code(500);
    echo json_encode(['error' => 'Não foi possível carregar os dados agora.']);
}
?>