<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../config/conexao.php';
require_once '../includes/csrf.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../login.php");
    exit;
}

csrf_exigir();

$tipoUsuario = $_POST['tipo'] ?? '';
$documento = preg_replace('/\D/', '', $_POST['documento'] ?? ''); //tira qualquer caractere que não seja número
$senha = $_POST['senha'] ?? '';
$erros = [];

//verifica se algum tipo de usuário foi selecionado
if (!in_array($tipoUsuario, ['mae', 'doador', 'ong'], true)) {
    $erros[] = "Selecione o tipo de conta.";
}

// verificação de preenchimento
if (empty($documento) || empty($senha)) {
    $erros[] = "Todos os campos são obrigatórios.";
} elseif ($tipoUsuario === 'ong' && strlen($documento) !== 14) { //verificação CNPJ
    $erros[] = "CNPJ inválido.";
} elseif (in_array($tipoUsuario, ['mae', 'doador'], true) && strlen($documento) !== 11) {
    $erros[] = "CPF inválido.";
}

if (empty($erros)) {
    try {
        $coluna = $tipoUsuario === 'ong' ? 'cnpj' : 'cpf';
        $sql = "SELECT id, email, senha, tipo FROM usuarios WHERE $coluna = :documento AND tipo = :tipo";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'documento' => $documento,
            'tipo' => $tipoUsuario
        ]);
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        //verifica se a senha é correta
        if ($usuario && password_verify($senha, $usuario['senha'])) {
            session_regenerate_id(true); // evita fixação de sessão

            $_SESSION['usuario_logado'] = true; // marac o usuario como logado
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['usuario_email'] = $usuario['email'];
            $_SESSION['usuario_tipo'] = $usuario['tipo'];

            if ($usuario['tipo'] === 'doador' && !isset($_SESSION['tipo_doador_selecionado'])) {
                header("Location: ../paginas/selecao_doador.php");
            } else {
                header("Location: ../feed.php");
            }
            exit;
        }
        $erros[] = ($tipoUsuario === 'ong' ? 'CNPJ' : 'CPF') . " ou senha incorretos.";
    } catch (PDOException $e) {
        $erros[] = 'Não foi possível concluir o login agora. Tente novamente em instantes.';
        error_log('Erro de banco no login (' . basename(__FILE__) . '): ' . $e->getMessage());
    }
}
$_SESSION['erros_login'] = $erros;
$_SESSION['dados_login'] = ['documento' => $documento, 'tipo' => $tipoUsuario];
header("Location: ../login.php?tipo=" . urlencode($tipoUsuario));
exit;
?>