<?php
session_start();
require_once '../config/conexao.php';

if (!isset($_SESSION['usuario_logado']) || $_SESSION['usuario_logado'] !== true) {
    header('Location: ../login.php');
    exit;
}

$usuario_id = $_SESSION['usuario_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $telefone = trim($_POST['telefone'] ?? '');
    $cidade = trim($_POST['cidade'] ?? '');
    $estado = trim($_POST['estado'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');

    if (empty($nome)) {
        $_SESSION['erro'] = 'O nome é obrigatório.';
        header('Location: usuario.php');
        exit;
    }

    $stmt = $pdo->prepare("SELECT id FROM perfis WHERE usuario_id = :usuario_id");
    $stmt->execute(['usuario_id' => $usuario_id]);
    $existe = $stmt->fetchColumn();


    if ($existe) {
        $sql = "UPDATE perfis SET nome = :nome, telefone = :telefone, cidade = :cidade, estado = :estado, descricao = :descricao WHERE usuario_id = :usuario_id";
    } else {
        $sql = "INSERT INTO perfis (usuario_id, nome, telefone, cidade, estado, email, descricao) VALUES (:usuario_id, :nome, :telefone, :cidade, :estado, :descricao)";
    } 

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        'usuario_id' => $usuario_id,
        'nome' => $nome,
        'telefone' => $telefone,
        'cidade' => $cidade,
        'estado' => $estado,
        'descricao' => $descricao,
    ]);



    //Para atualizar a tabela usuarios também
        $sql_usuario = "UPDATE usuarios SET cidade = :cidade, estado = :estado, email = :email WHERE id = :usuario_id";
        $stmt_usuario = $pdo->prepare($sql_usuario);
        $stmt_usuario->execute([
            'cidade' => $cidade,
            'estado' => $estado,
            'email' => $email,
            'usuario_id' => $usuario_id
        ]);
    


    $_SESSION['sucesso'] = "Perfil atualizado com sucesso!";
    header('Location: usuario.php');
    exit;
}
header('Location: usuario.php');
exit;
