<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    session_start();
    require '../config/conexao.php';
    
    if (!isset($_SESSION['usuario_id'])) {
        echo json_encode(['success' => false, 'message' => 'Usuário não logado']);
        exit;
    }
    
    $usuario_id = $_SESSION['usuario_id'];
    $descricao = $_POST['descricao'] ?? '';
    $tipo = $_POST['tipo'] ?? '';
    $categoria = $_POST['categoria'] ?? '';
    $quantidade = $_POST['quantidade'] ?? null;
    $cidade = $_POST['cidade'] ?? '';
    $estado = $_POST['estado'] ?? '';
    $data_limite = $_POST['data_limite'] ?? null;
    $observacoes = $_POST['observacoes'] ?? null;

    if (empty($descricao) || empty($tipo) || empty($categoria) || empty($cidade) || empty($estado)) {
        echo json_encode(['success' => false, 'message' => 'Preencha todos os campos obrigatórios']);
        exit;
    }

    try {
        $sql = "INSERT INTO posts (usuario_id, descricao, tipo, categoria, quantidade, cidade, estado, data_limite, observacoes) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $usuario_id, 
            $descricao, 
            $tipo, 
            $categoria, 
            $quantidade, 
            $cidade, 
            $estado, 
            $data_limite, 
            $observacoes
        ]);
        
        $postagem_id = $pdo->lastInsertId();
        $imagens_salvas = [];
        
        if (!empty($_FILES['imagens']['name'][0])) {
            $uploadDir = '../uploads/posts/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            
            for ($i = 0; $i < count($_FILES['imagens']['name']); $i++) {
                if ($_FILES['imagens']['error'][$i] === UPLOAD_ERR_OK) {
                    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
                    $fileType = $_FILES['imagens']['type'][$i];
                    
                    if (!in_array($fileType, $allowedTypes)) {
                        continue;
                    }
                    
                    $extensao = pathinfo($_FILES['imagens']['name'][$i], PATHINFO_EXTENSION);
                    $nomeArquivo = uniqid() . '_' . $postagem_id . '.' . $extensao;
                    $caminhoCompleto = $uploadDir . $nomeArquivo;
                    
                    if (move_uploaded_file($_FILES['imagens']['tmp_name'][$i], $caminhoCompleto)) {
                        $sqlImagem = "INSERT INTO postagem_imagens (postagem_id, caminho_imagem, ordem) VALUES (?, ?, ?)";
                        $stmtImagem = $pdo->prepare($sqlImagem);
                        $stmtImagem->execute([$postagem_id, $nomeArquivo, $i]);
                        
                        $imagens_salvas[] = $nomeArquivo;
                    }
                }
            }
        }
        
        echo json_encode([
            'success' => true, 
            'message' => 'Postagem criada com sucesso!',
            'post_id' => $postagem_id,
            'imagens_salvas' => $imagens_salvas
        ]);
        
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Erro: ' . $e->getMessage()]);
    }
    exit;
}
?>