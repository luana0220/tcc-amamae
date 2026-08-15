<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once '../config/conexao.php';
require_once 'geocode.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $cnpj = preg_replace('/\D/', '', $_POST['cnpj']);
    $senha = $_POST['senha'];
    $responsavel = $_POST['responsavel'];
    $cidade = $_POST['cidade'];
    $estado = $_POST['estado'];
    $confirmar_senha = $_POST['confirmar_senha'];
    $tipo = 'ong';
    $erros = [];

    if (empty($email) || empty($cnpj) || empty($senha) || empty($responsavel) || empty($cidade) || empty($estado) || empty($confirmar_senha)) {
        $erros[] = "Todos os campos são obrigatórios.";
    }

    if (strlen($senha) < 6) {
        $erros[] = "A senha deve ter pelo menos 6 caracteres.";
    }

    if ($senha !== $confirmar_senha) {
        $erros[] = "As senhas não coincidem.";
    }

    if (strlen($cnpj) !== 14) {
        $erros[] = "CNPJ inválido.";
    }

    if (empty($erros)) {
        $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE email = :email OR cnpj = :cnpj");
        $stmt->execute(['email' => $email, 'cnpj' => $cnpj]);
        if ($stmt->rowCount() > 0) {
            $erros[] = "E-mail ou CNPJ já cadastrado.";
        }
    }

    if (!empty($erros)) {
        session_start();
        $_SESSION['erros_cadastro'] = $erros;
        $_SESSION['dados_cadastro'] = ['email' => $email, 'cnpj' => $cnpj];
        header("Location: ../cadastro.php");
        exit;
    }

    $senha_hash = password_hash($senha, PASSWORD_DEFAULT);
    $sql = "INSERT INTO usuarios (email, cnpj, senha, tipo, responsavel, cidade, estado) VALUES (:email, :cnpj, :senha, :tipo, :responsavel, :cidade, :estado)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['email' => $email, 'cnpj' => $cnpj, 'senha' => $senha_hash, 'tipo' => $tipo, 'responsavel' => $responsavel, 'cidade' => $cidade, 'estado' => $estado]);

    $usuario_id = $pdo->lastInsertId();

    $latitude = null;
    $longitude = null;

    if ($cidade && $estado) {
        $coords = geocode_nominatim($cidade . ', ' . $estado . ', Brasil');
        if ($coords) {
            $latitude = $coords['lat'];
            $longitude = $coords['lon'];
        }
    }

    $foto_perfil = 'image/semPerfil.png';

    $sql = "INSERT INTO perfis (usuario_id, nome, cidade, estado, foto_perfil, latitude, longitude)
            VALUES (:usuario_id, :nome, :cidade, :estado, :foto_perfil, :latitude, :longitude)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        'usuario_id' => $usuario_id,
        'nome' => $responsavel,
        'cidade' => $cidade,
        'estado' => $estado,
        'foto_perfil' => $foto_perfil,
        'latitude' => $latitude,
        'longitude' => $longitude
    ]);

    header("Location: ../login.php?sucesso=1");
    exit;
}
?>