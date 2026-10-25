<?php

session_start();

require_once '../config/conexao.php';
require_once '../includes/csrf.php';


csrf_exigir();

//verifica se o código foi validado
if (
    !isset($_SESSION['codigo_verificado']) ||
    $_SESSION['codigo_verificado'] !== true
) {
    header('Location: recuperarSenha.php');
    exit;
}


//verifica se existe um usuário associado à recuperação
if (!isset($_SESSION['usuario_recuperacao_id'])) {
    header('Location: recuperarSenha.php');
    exit;
}


$senha = $_POST['senha'] ?? '';
$confirmarSenha = $_POST['confirmarSenha'] ?? '';


//verifica se os campos foram preenchidos
if (empty($senha) || empty($confirmarSenha)) {
    echo "Preencha todos os campos.";
    exit;
}


//verifica se as senhas são iguais
if ($senha !== $confirmarSenha) {
    echo "As senhas não são iguais.";
    exit;
}


//cria o hash da senha
$senhaHash = password_hash(
    $senha,
    PASSWORD_DEFAULT
);


//recupera o ID do usuário
$usuarioId = $_SESSION['usuario_recuperacao_id'];


//atualiza a senha
$sql = "UPDATE usuarios
        SET senha = :senha
        WHERE id = :id";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':senha' => $senhaHash,
    ':id' => $usuarioId
]);


//remove os dados da recuperação
unset(
    $_SESSION['codigo_recuperacao'],
    $_SESSION['codigo_verificado'],
    $_SESSION['usuario_recuperacao_id']
);


//redireciona para o login
if ($_SESSION['tipo_usuario'] === 'doador') {
    header('Location: logins/login_doador.php?status=senha_alterada');
} else if ($_SESSION['tipo_usuario'] === 'mae') {
    header('Location: logins/login_mae.php?status=senha_alterada');
} else {
    header('Location: ../login.php?status=senha_alterada');
}
exit;

?>