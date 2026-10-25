<?php
session_start();
require '../config/conexao.php';

header('Content-Type: application/json');

if (!isset($_SESSION['usuario_id'])) {
    echo json_encode(['error' => 'Usuário não logado']);
    exit;
}

$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$per_page = 3;
$offset = ($page - 1) * $per_page;

$profile_user_id = isset($_GET['user_id']) ? intval($_GET['user_id']) : $_SESSION['usuario_id'];

try {
    $sql = "SELECT p.id, p.descricao, p.categoria, p.quantidade, 
                    p.cidade, p.estado, p.data_limite, p.observacoes, p.tipo,
                    DATE_FORMAT(p.criado_em, '%d/%m/%Y') AS data,
                    u.id AS usuario_id, u.email, u.tipo AS user_tipo, 
                    pf.telefone, pf.nome, pf.foto_perfil
            FROM posts p
            JOIN usuarios u ON p.usuario_id = u.id
            LEFT JOIN perfis pf ON u.id = pf.usuario_id
            WHERE p.usuario_id = :profile_user_id
            ORDER BY p.criado_em DESC
            LIMIT :per_page OFFSET :offset";

    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':profile_user_id', $profile_user_id, PDO::PARAM_INT);
    $stmt->bindValue(':per_page', $per_page, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();

    $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($posts as &$post) {
        $sql_imagens = "SELECT caminho_imagem, ordem 
                    FROM postagem_imagens 
                    WHERE postagem_id = :post_id 
                    ORDER BY ordem ASC";
        
        $stmt_imagens = $pdo->prepare($sql_imagens);
        $stmt_imagens->bindValue(':post_id', $post['id'], PDO::PARAM_INT);
        $stmt_imagens->execute();
        
        $post['imagens'] = $stmt_imagens->fetchAll(PDO::FETCH_ASSOC);
    }
    
    echo json_encode($posts);

} catch (Exception $e) {
    error_log('Erro em api_perfil.php: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Não foi possível carregar os dados agora.']);
}
?>