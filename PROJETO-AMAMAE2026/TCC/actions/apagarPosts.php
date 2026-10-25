<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../config/conexao.php';
require_once '../includes/autenticarUsuario.php';
require_once '../includes/csrf.php';

exigirLogin();
csrf_exigir('json');

$usuario_id = $_SESSION['usuario_id'];

header('Content-Type: application/json; charset=utf-8'); //php ira responder em JSON
try {

    // Recebe o ID enviado pelo JavaScript
    $dados = json_decode(file_get_contents('php://input'), true);

    //pega o id do posts que será apagado
    $post_id = isset($dados['post_id'])
        ? intval($dados['post_id'])
        : 0;

    if ($post_id <= 0) {
        echo json_encode([
            'sucesso' => false,
            'mensagem' => 'Postagem inválida.'
        ]);
        exit;
    }


    // Busca o post SOMENTE se pertencer ao usuário logado
    $sql = "
        SELECT id
        FROM posts
        WHERE id = ?
          AND usuario_id = ?
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $post_id,
        $usuario_id
    ]);

    $post = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$post) {
        echo json_encode([
            'sucesso' => false,
            'mensagem' => 'Você não pode apagar esta postagem.'
        ]);
        exit;
    }


    // Busca as imagens antes de apagar os registros
    $sqlImagens = "
        SELECT caminho_imagem
        FROM postagem_imagens
        WHERE postagem_id = ?
    ";

    $stmtImagens = $pdo->prepare($sqlImagens);
    $stmtImagens->execute([$post_id]);

    $imagens = $stmtImagens->fetchAll(PDO::FETCH_COLUMN);


    // Inicia transação
    //se uma operação der errado todas as açteraçõe são desfeitas
    $pdo->beginTransaction();


    // Apaga os registros das imagens
    $sqlDeleteImagens = "
        DELETE FROM postagem_imagens
        WHERE postagem_id = ?
    ";

    $stmtDeleteImagens = $pdo->prepare($sqlDeleteImagens);
    $stmtDeleteImagens->execute([$post_id]);


    // Apaga o post
    $sqlDeletePost = "
        DELETE FROM posts
        WHERE id = ?
          AND usuario_id = ?
    ";

    $stmtDeletePost = $pdo->prepare($sqlDeletePost);
    $stmtDeletePost->execute([
        $post_id,
        $usuario_id
    ]);


    $pdo->commit();


    // Apaga os arquivos físicos das imagens
    foreach ($imagens as $caminho) {

        $nomeArquivo = basename($caminho);

        $arquivo = dirname(__DIR__) . '/uploads/posts/' . $nomeArquivo;
       
        
        if (file_exists($arquivo)) {
            unlink($arquivo);
        }
    }


    echo json_encode([
        'sucesso' => true,
        'mensagem' => 'Postagem apagada com sucesso.'
    ]);

} catch (Exception $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    echo json_encode([
        'sucesso' => false,
        'mensagem' => 'Erro ao apagar a postagem.'
    ]);
}
?>