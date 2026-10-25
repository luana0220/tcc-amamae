<?php
session_start();
require_once '../config/conexao.php';
require_once '../includes/csrf.php';
require_once '../includes/upload_imagem.php';

if (!isset($_SESSION['usuario_id']))
    exit;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['fotoPerfil'])) {
    csrf_exigir();

    $arquivo = $_FILES['fotoPerfil'];

    // confere o CONTEÚDO do arquivo (e o tamanho), não só o nome que o navegador mandou
    $validacao = upload_imagem_validar($arquivo);
    if (!$validacao['ok'])
        die($validacao['erro']);
    if ($validacao['mime'] !== 'image/jpeg')
        die("Apenas JPG permitido.");

    $tamanho = 150;

    $imagem = imagecreatefromjpeg($arquivo['tmp_name']);
    if ($imagem === false)
        die("Não foi possível processar a imagem.");
    $largura = imagesx($imagem);
    $altura = imagesy($imagem);
    $min = min($largura, $altura);
    $x = ($largura - $min) / 2;
    $y = ($altura - $min) / 2;

    $nova = imagecreatetruecolor($tamanho, $tamanho);
    imagecopyresampled($nova, $imagem, 0, 0, $x, $y, $tamanho, $tamanho, $min, $min);

    $pastaFisica = __DIR__ . '/../uploads/perfis/';

    if (!is_dir($pastaFisica)) {
        if (!mkdir($pastaFisica, 0755, true)) {
            die('Não foi possível criar a pasta.');
        }
    }

    $novoNome = 'perfil_' . $_SESSION['usuario_id'] . '_' . uniqid() . '.jpg';
    $caminhoCompleto = $pastaFisica . $novoNome;

    if (!imagejpeg($nova, $caminhoCompleto, 90)) {
        die('Não foi possível salvar a imagem.');
    }

    $caminhoBanco = 'uploads/perfis/' . $novoNome;

    $sql = "UPDATE perfis SET foto_perfil = :foto WHERE usuario_id = :id";
    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        'foto' => $caminhoBanco,
        'id' => $_SESSION['usuario_id']
    ]);

    header("Location: ../paginas/usuario.php?upload=sucesso");
    exit;
}
