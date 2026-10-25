<?php
require_once __DIR__ . '/../../includes/csrf.php';
session_start();
session_unset();
session_destroy();
session_start();

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$erros_login = isset($_SESSION['erros_login']) ? $_SESSION['erros_login'] : [];
$cpf = isset($_SESSION['dados_login']['cpf']) ? $_SESSION['dados_login']['cpf'] : '';

unset($_SESSION['erros_login']);
unset($_SESSION['dados_login']);

$sucesso_cadastro = isset($_GET['sucesso']) && $_GET['sucesso'] == '1';

if (isset($_SESSION['usuario_logado']) && $_SESSION['usuario_logado'] === true) {
    header("Location: ../../paginas/selecao_doador.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Login do Doador</title>
    <link rel="icon" type="image/x-icon" href="../../image/heart.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="../../css/base.css" />
    <link rel="stylesheet" href="../../css/login.css" />
</head>

<body>
    <div class="voltar">
        <a href="../../home.html" class="btn-home" title="Voltar para home">
            <img src="../../image/home.png" width="60" height="60" />
        </a>
    </div>
    <div class="containerLogin">
        <div class="avisoCadastro">
            <h4>Seja Bem-Vindo!</h4>
            <p>Faça Login em sua conta para continuar seu trajeto.</p>
            <small>Ainda não possui uma conta cadastrada? <br>
                <a href="../cadastro_doador.php" class="btn btn-primary btnCad" title="Fazer cadastro">Faça se cadastro</a>
            </small>
        </div>
       
        <div class="login">
             <div class="tabContainer">
                <a href="login_mae.php" title="Login Mãe">
                    <div class="tab">Mamãe</div>
                </a>

                <a href="login_doador.php" title="Login Doador">
                    <div class="tab active">Doador</div>
                </a>

                <a href="../../login.php" title="Login ONG">
                    <div class="tab">ONG</div>
                </a>
            </div>
            <div class="login-box">
                <h4 class="text-center mb-4">Login do Doador</h4>

                <?php if (!empty($erros_login)): ?>
                    <div class="alert alert-danger erros">
                        <ul class="mb-0">
                            <?php foreach ($erros_login as $erro): ?>
                                <li><?php echo htmlspecialchars($erro); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <?php if ($sucesso_cadastro): ?>
                    <div class="alert alert-success">
                        Cadastro realizado com sucesso! <br /> Faça login para continuar.
                    </div>
                <?php endif; ?>

                <form action="../processarLogin_CPF.php" method="POST">
    <?= csrf_campo() ?>
                    <?= csrf_campo() ?>
                    <div class="mb-3">
                        <label for="cpf" class="form-label">CPF</label>
                        <input type="text" placeholder="CPF" class="form-control" id="cpf" name="cpf"
                            value="<?php echo htmlspecialchars($cpf); ?>" required />
                    </div>
                    <div class="mb-3">
                        <label for="senha" class="form-label">Senha</label>
                        <input type="password" placeholder="Senha" class="form-control" id="senha" name="senha"
                            required />
                    </div>
                    <input name="tipo" type="hidden" value="doador">
                    <button type="submit" class="btn w-100 text-white">ENTRAR</button>
                </form>
                <a href="../recuperarSenha.php">Esqueci minha senha</a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>