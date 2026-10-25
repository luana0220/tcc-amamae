<?php
session_start();
require_once '../config/conexao.php';
require_once '../includes/csrf.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_exigir();

    $cnpj = preg_replace('/\D/', '', $_POST['cnpj']);
    $senha = $_POST['senha'];
    $erros = [];

    if (empty($cnpj) || empty($senha)) {
        $erros[] = "Todos os campos são obrigatórios.";
    } elseif (strlen($cnpj) !== 14) {
        $erros[] = "CNPJ inválido.";
    }

    if (empty($erros)) {
        try {
            $sql = "SELECT id, email, cnpj, senha FROM usuarios WHERE cnpj = :cnpj AND tipo = 'ong'";
            $stmt = $pdo->prepare($sql);
            $stmt->execute(['cnpj' => $cnpj]);
            $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($usuario && password_verify($senha, $usuario['senha'])) {
                session_regenerate_id(true);
                $_SESSION['usuario_logado'] = true;
                $_SESSION['usuario_id'] = $usuario['id'];
                $_SESSION['usuario_email'] = $usuario['email'];
                $_SESSION['usuario_cnpj'] = $usuario['cnpj'];
                $_SESSION['usuario_tipo'] = 'ong';
                header("Location: ../feed.php");
                exit;
            } else {
                $erros[] = "CNPJ ou senha incorretos.";
            }
        } catch (PDOException $e) {
            $erros[] = 'Não foi possível concluir o login agora. Tente novamente em instantes.';
        error_log('Erro de banco no login (' . basename(__FILE__) . '): ' . $e->getMessage());
        }
    }

    if (!empty($erros)) {
        $_SESSION['erros_login'] = $erros;
        $_SESSION['cnpj_login'] = $cnpj;
        header("Location: ../login.php");
        exit;
    }
} else {
    header("Location: ../login.php");
    exit;
}
?>
