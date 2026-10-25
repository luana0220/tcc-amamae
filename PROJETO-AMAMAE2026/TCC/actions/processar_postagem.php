<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    require '../config/conexao.php';
    require 'geocode.php';

    if (!isset($_SESSION['usuario_id'])) {
        echo json_encode(['success' => false, 'message' => 'Usuário não logado']);
        exit;
    }

    //verificação do tipo de usuário
    if (!in_array($_SESSION['usuario_tipo'] ?? '', ['doador', 'ong'], true)) {
        echo json_encode(['success' => false, 'message' => 'Apenas ONGs e doadores podem publicar.']);
        exit;
    }

    $usuario_id = $_SESSION['usuario_id'];
    $descricao = trim($_POST['descricao'] ?? '');
    $tipo = $_SESSION['usuario_tipo'];
    if ($tipo === 'doador') {
        $subtipo = 'oferta'; //doadores só podem fazer ofertas de doações
    } else {
        $subtipo = $_POST['subtipo'] ?? 'oferta';
        if (!in_array($subtipo, ['oferta', 'necessidade'], true)) {
            $subtipo = 'oferta';
        }
    }
    $categoria = $_POST['categoria'] ?? '';
    $quantidade = $_POST['quantidade'] ?? null;
    $cidade = trim($_POST['cidade'] ?? '');
    $estado = trim($_POST['estado'] ?? '');
    $bairro = trim($_POST['bairro'] ?? '');
    $data_limite = $_POST['data_limite'] ?? null;
    $observacoes = $_POST['observacoes'] ?? null;

    if ($categoria !== 'Alimentos' || $data_limite === '') {
        $data_limite = null;
    }

    if (empty($descricao) || empty($tipo) || empty($categoria)) {
        echo json_encode(['success' => false, 'message' => 'Preencha todos os campos obrigatórios']);
        exit;
    }

    if (empty($estado) || empty($cidade) || empty($bairro)) {
        echo json_encode(['success' => false, 'message' => 'Preencha estado, cidade e bairro.']);
        exit;
    }

    $entrega = null;
    if ($tipo === 'doador') {
        $entrega = $_POST['entrega'] ?? '';
        if (!in_array($entrega, ['consigo_entregar', 'preciso_que_busquem'], true)) {
            echo json_encode(['success' => false, 'message' => 'Escolha se consegue entregar ou precisa que busquem.']);
            exit;
        }
    }

    //pega as coordenadas para exibir no feed os posts masi próximos ao usuário
    $coordenadas = geocode_nominatim("$bairro, $cidade, $estado, Brasil");
    if ($coordenadas === null) {
        $coordenadas = geocode_nominatim("$cidade, $estado, Brasil");
    }
    $latitude = $coordenadas['lat'] ?? null;
    $longitude = $coordenadas['lon'] ?? null;

    try {
        $sql = "INSERT INTO posts (usuario_id, descricao, tipo, subtipo, categoria, quantidade, entrega, cidade, bairro, estado, latitude, longitude, data_limite, observacoes) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $usuario_id,
            $descricao,
            $tipo,
            $subtipo,
            $categoria,
            $quantidade,
            $entrega,
            $cidade,
            $bairro,
            $estado,
            $latitude,
            $longitude,
            $data_limite,
            $observacoes
        ]);

        $postagem_id = $pdo->lastInsertId();
        $imagens_salvas = [];

        if (!empty($_FILES['imagens']['name'][0])) {
            $uploadDir = __DIR__ . '/../uploads/posts/';
            if (!is_dir($uploadDir)) {

                if (!mkdir($uploadDir, 0755, true)) {

                    echo json_encode(['success' => false, 'message' => 'Não foi possível criar a pasta de uploads.']);
                    exit;
                }
            }

            if (!is_writable($uploadDir)) {

                echo json_encode(['success' => false, 'message' => 'A pasta de uploads não possui permissão de escrita.']);
                exit;
            }

            for ($i = 0; $i < count($_FILES['imagens']['name']); $i++) {

                if ($_FILES['imagens']['error'][$i] === UPLOAD_ERR_OK) {

                    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];

                    $fileType = $_FILES['imagens']['type'][$i];

                    if (!in_array($fileType, $allowedTypes, true)) {

                        continue;
                    }
                    $extensao = strtolower(pathinfo($_FILES['imagens']['name'][$i], PATHINFO_EXTENSION));

                    $nomeArquivo = uniqid() . '_' . $postagem_id . '.' . $extensao;
                    $caminhoCompleto = $uploadDir . $nomeArquivo;
                    $caminhoBanco = 'uploads/posts/' . $nomeArquivo;
                    
                    if (move_uploaded_file($_FILES['imagens']['tmp_name'][$i], $caminhoCompleto)) {
                        
                        $sqlImagem = "INSERT INTO postagem_imagens(postagem_id, caminho_imagem, ordem) VALUES (?, ?, ?)";
                        $stmtImagem = $pdo->prepare($sqlImagem);
                        $stmtImagem->execute([$postagem_id, $caminhoBanco, $i]);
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
