<?php
require_once '../config/conexao.php';
require_once '../includes/csrf.php';
require_once 'geocode.php';

function validarCPF($cpf)
{
    $cpf = preg_replace('/[^0-9]/', '', $cpf);

    if (strlen($cpf) != 11) {
        return false;
    }

    if (preg_match('/(\d)\1{10}/', $cpf)) {
        return false;
    }

    for ($t = 9; $t < 11; $t++) {
        for ($d = 0, $c = 0; $c < $t; $c++) {
            $d += $cpf[$c] * (($t + 1) - $c);
        }
        $d = ((10 * $d) % 11) % 10;
        if ($cpf[$c] != $d) {
            return false;
        }
    }
    return true;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_exigir();

    $email = trim($_POST['email']);
    $cpf = preg_replace('/\D/', '', $_POST['cpf']);
    $senha = $_POST['senha'];
    $confirmar_senha = $_POST['confirmar_senha'];
    $cidade = $_POST['cidade'];
    $estado = $_POST['estado'];
    $tipo = $_POST['tipo'];
    $nome = $_POST['nome'] ?? 'Nome não informado';
    $erros = [];

    if (!in_array($tipo, ['mae', 'doador'], true)) {
        $erros[] = 'Tipo de usuário inválido.';
    }

    if (empty($email) || empty($cpf) || empty($senha) || empty($confirmar_senha) || empty($tipo) || empty($cidade) || empty($estado)) {
        $erros[] = "Todos os campos são obrigatórios.";
    }

    if (strlen($senha) < 6) {
        $erros[] = "A senha deve ter pelo menos 6 caracteres.";
    }

    if ($senha !== $confirmar_senha) {
        $erros[] = "As senhas não coincidem.";
    }

    if (strlen($cpf) !== 11) {
        $erros[] = "CPF inválido.";
    }

    if (empty($erros)) {
        $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE email = :email OR cpf = :cpf");
        $stmt->execute(['email' => $email, 'cpf' => $cpf]);
        if ($stmt->rowCount() > 0) {
            $erros[] = "E-mail ou CPF já cadastrado.";
        }
    }

    if (!validarCPF($cpf)) {
        $erros[] = "CPF inválido.";
    }

    if (!empty($erros)) {
        session_start();
        $_SESSION['erros_cadastro'] = $erros;
        $_SESSION['dados_cadastro'] = ['email' => $email, 'cpf' => $cpf, 'tipo' => $tipo];
        if($tipo === 'mae') {
            header("Location: cadastro_mae.php");
        } else if($tipo === 'doador') {
            header('Location: cadastro_doador.php');
        } else if($tipo == 'ong'){
            header('Location: ../cadastro.php');
        }
        
        exit;
    }


    $senha_hash = password_hash($senha, PASSWORD_DEFAULT);
    $sql = "INSERT INTO usuarios (email, cpf, senha, tipo, cidade, estado) VALUES (:email, :cpf, :senha, :tipo, :cidade, :estado)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['email' => $email, 'cpf' => $cpf, 'senha' => $senha_hash, 'tipo' => $tipo, 'cidade' => $cidade, 'estado' => $estado]);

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

    if ($tipo === 'mae') {
        header("Location: logins/login_mae.php?sucesso=1");
    } elseif ($tipo === 'doador') {
        header("Location: logins/login_doador.php?sucesso=1");
    } else {
        header("Location: ../home.html");
    }
    exit;

}
?>