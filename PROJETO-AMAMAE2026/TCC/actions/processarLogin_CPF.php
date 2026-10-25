<?php
session_start();
require_once '../config/conexao.php';
require_once '../includes/csrf.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_exigir();

    $cpf = preg_replace('/\D/', '', $_POST['cpf']); //remove qualquer caracter que não seja número
    $senha = $_POST['senha']; 
    $erros = [];
    $tipoUsuario = $_POST['tipo'] ?? "";

    if (empty($cpf) || empty($senha)) {
        $erros[] = "Todos os campos são obrigatórios.";
    } elseif (strlen($cpf) !== 11) {
        $erros[] = "CPF inválido.";
    }

    if (empty($erros)) {
        try {
            $sql = "SELECT id, email, cpf, senha, tipo FROM usuarios WHERE cpf = :cpf AND tipo = :tipo";
            $stmt = $pdo->prepare($sql);
            $stmt->execute(['cpf' => $cpf, 'tipo' => $tipoUsuario]);
            $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($usuario && password_verify($senha, $usuario['senha'])) {
                session_regenerate_id(true); //regenera o id para evitar ataques
                $_SESSION['usuario_logado'] = true;
                $_SESSION['usuario_id'] = $usuario['id'];
                $_SESSION['usuario_email'] = $usuario['email'];
                $_SESSION['usuario_cpf'] = $usuario['cpf'];
                $_SESSION['usuario_tipo'] = $usuario['tipo']; // já pega se é 'mae' ou 'doador'

                if ($usuario['tipo'] === 'doador') {
                    header("Location: ../paginas/selecao_doador.php");
                } else {
                    header("Location: ../feed.php");
                }
                exit;
            } else {
                $erros[] = "CPF ou senha incorretos.";
            }
        } catch (PDOException $e) {
            $erros[] = 'Não foi possível concluir o login agora. Tente novamente em instantes.';
        error_log('Erro de banco no login (' . basename(__FILE__) . '): ' . $e->getMessage());
        }
    }

    if (!empty($erros)) {
        $_SESSION['erros_login'] = $erros;
        $_SESSION['cpf_login'] = $cpf;

        if ($tipoUsuario === 'doador') {
            header("Location: logins/login_doador.php");
            exit;
        } else if($tipoUsuario === 'mae') {
             header("Location: logins/login_mae.php");
            exit;
        } else {
             header("Location: ../login.php");
            exit;
        }

    }
} else {
    header("Location: logins/login_doador.php");
    exit;
}
?>