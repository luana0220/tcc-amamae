<?php
session_start();
require '../config/conexao.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: application/json');

if (!isset($_SESSION['usuario_logado']) || $_SESSION['usuario_logado'] !== true) {
    echo json_encode(['success' => false, 'message' => 'Usuário não logado']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Método não permitido']);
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
$observacoes = $_POST['observacoes'] ?? '';

if (empty($descricao) || empty($tipo) || empty($categoria) || empty($cidade) || empty($estado)) {
    echo json_encode(['success' => false, 'message' => 'Preencha todos os campos obrigatórios']);
    exit;
}

try {

    $uploadDir = 'uploads/posts/';
    if (!is_dir($uploadDir)) {
        if (!mkdir($uploadDir, 0755, true)) {
            throw new Exception('Não foi possível criar a pasta de uploads');
        }
    }

    if (!is_writable($uploadDir)) {
        throw new Exception('A pasta de uploads não tem permissão de escrita');
    }

    $imagens_salvas = [];

    if (isset($_FILES['imagens']) && is_array($_FILES['imagens']['name'])) {
        for ($i = 0; $i < count($_FILES['imagens']['name']); $i++) {
            // Pula se não há arquivo ou se há erro
            if ($_FILES['imagens']['name'][$i] == '' || $_FILES['imagens']['error'][$i] !== UPLOAD_ERR_OK) {
                continue;
            }
            
            $arquivo_tmp = $_FILES['imagens']['tmp_name'][$i];
            $nome_arquivo = $_FILES['imagens']['name'][$i];

            if (!is_uploaded_file($arquivo_tmp)) {
                continue;
            }
            
            $extensao = strtolower(pathinfo($nome_arquivo, PATHINFO_EXTENSION));
            $extensoes_permitidas = ['jpg', 'jpeg', 'png', 'gif'];
            
            if (in_array($extensao, $extensoes_permitidas)) {

                $imagem_nome = uniqid() . '_' . time() . '.' . $extensao;
                $caminho_destino = $uploadDir . $imagem_nome;

                if (move_uploaded_file($arquivo_tmp, $caminho_destino)) {
                    $imagens_salvas[] = $imagem_nome;
                } else {
                    error_log("Erro ao mover arquivo: " . $nome_arquivo);
                }
            }
        }
    }

    $latitude = null;
    $longitude = null;
    
    if (file_exists('geocode.php')) {
        require 'geocode.php';
        $address = $cidade . ', ' . $estado . ', Brasil';
        $coords = geocode_nominatim($address);
        if ($coords){
            $latitude = $coords['lat'];
            $longitude = $coords['lon'];
        }
    }

    $sql = "INSERT INTO posts (usuario_id, descricao, tipo, categoria, quantidade, cidade, estado, latitude, longitude, data_limite, observacoes, criado_em) 
            VALUES (:usuario_id, :descricao, :tipo, :categoria, :quantidade, :cidade, :estado, :latitude, :longitude, :data_limite, :observacoes, NOW())";

    $stmt = $pdo->prepare($sql);
    $result = $stmt->execute([
        'usuario_id' => $usuario_id,
        'descricao' => $descricao,
        'tipo' => $tipo,
        'categoria' => $categoria,
        'quantidade' => $quantidade,
        'cidade' => $cidade,
        'estado' => $estado,
        'latitude' => $latitude,
        'longitude' => $longitude,
        'data_limite' => $data_limite,
        'observacoes' => $observacoes
    ]);

    if (!$result) {
        throw new Exception('Erro ao inserir post no banco de dados');
    }

    $post_id = $pdo->lastInsertId();

    if (!$post_id || $post_id == 0) {
        throw new Exception('Não foi possível obter o ID da postagem');
    }

    if (!empty($imagens_salvas)) {
        foreach ($imagens_salvas as $ordem => $imagem_nome) {
            $sql_imagem = "INSERT INTO postagem_imagens (postagem_id, caminho_imagem, ordem) 
                            VALUES (:post_id, :imagem_nome, :ordem)";
            $stmt_img = $pdo->prepare($sql_imagem);
            $stmt_img->execute([
                'post_id' => $post_id,
                'imagem_nome' => $imagem_nome,
                'ordem' => $ordem
            ]);
        }
    }

    echo json_encode([
        'success' => true, 
        'message' => 'Postagem publicada com sucesso!',
        'post_id' => $post_id,
        'imagens_salvas' => $imagens_salvas
    ]);

} catch (Exception $e) {
    error_log("Erro em salvar_post.php: " . $e->getMessage());
    
    echo json_encode([
        'success' => false, 
        'message' => 'Erro ao salvar postagem: ' . $e->getMessage()
    ]);
}
?>