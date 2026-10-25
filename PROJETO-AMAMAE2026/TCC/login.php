<?php
require_once __DIR__ . '/includes/csrf.php';


if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$erros_login = isset($_SESSION['erros_login']) ? $_SESSION['erros_login'] : [];
$documento_anterior = $_SESSION['dados_login']['documento'] ?? ''; //gurada o documento usado no login, seja CNPJ ou CPF

unset($_SESSION['erros_login']);
unset($_SESSION['dados_login']);

$sucesso_cadastro = isset($_GET['sucesso']) && $_GET['sucesso'] == '1';


if (isset($_SESSION['usuario_logado'])) {
    header("Location: feed.php");
    exit();
}

$tipoLogin = $_GET['tipo'] ?? 'mae';
if (!in_array($tipoLogin, ['mae', 'doador', 'ong'], true)) {
    $tipoLogin = 'mae';
}

//define os títulos para moldar de acordo com o tipo
$titulos = [
    'mae' => 'Login da Mamãe',
    'doador' => 'Login do Doador',
    'ong' => 'Login da ONG',
];

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Amamãe - Login</title>
    <script src="js/preferencias.js"></script>
    <link rel="icon" type="image/x-icon" href="image/heart.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/base.css" />
    <link rel="stylesheet" href="css/login.css" />
</head>

<body>
    <div class="voltar">
        <a href="home.html" class="btn-home" title="Voltar para home">
            <img src="image/home.png" width="60" height="60" />
        </a>
    </div>
    <div class="containerLogin">
        <div class="avisoCadastro">
            <h4>Seja Bem-Vindo!</h4>
            <p>Faça Login em sua conta para continuar seu trajeto.</p>
            <small>Ainda não possui uma conta cadastrada? <br>
                <?php if ($tipoLogin === 'doador'): ?>

                    <a href="actions/cadastro_doador.php" class="btn btn-primary btnCad">
                        Faça seu cadastro
                    </a>

                <?php elseif ($tipoLogin === 'mae'): ?>

                    <a href="actions/cadastro_mae.php" class="btn btn-primary btnCad">
                        Faça seu cadastro
                    </a>
                <?php elseif ($tipoLogin === 'ong'): ?>

                    <a href="cadastro.php" class="btn btn-primary btnCad">
                        Faça seu cadastro
                    </a>

                <?php endif; ?>
            </small>
        </div>

        <div class="login">
            <div class="tabContainer">
                <a href="login.php?tipo=mae" title="Login Mãe">
                    <div class="tab <?= $tipoLogin === 'mae' ? 'active' : '' ?>">Mamãe</div>
                </a>
                <a href="login.php?tipo=doador" title="Login Doador">
                    <div class="tab <?= $tipoLogin === 'doador' ? 'active' : '' ?>">Doador</div>
                </a>
                <a href="login.php?tipo=ong" title="Login ONG">
                    <div class="tab <?= $tipoLogin === 'ong' ? 'active' : '' ?>">ONG</div>
                </a>
            </div>
            <div class="login-box">
                <h4 class="text-center mb-4">
                    <?= htmlspecialchars($titulos[$tipoLogin]) ?>
                </h4>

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

                <form action="actions/processarLogin.php" method="POST">
    <?= csrf_campo() ?>
                    <input type="hidden" name="tipo" value="<?= htmlspecialchars($tipoLogin) ?>">
                    <div class="mb-3">
                        <label for="documento" class="form-label">
                            <?= $tipoLogin === 'ong' ? 'CNPJ' : 'CPF' ?>
                        </label>
                        <input type="text" placeholder="<?= $tipoLogin === 'ong' ? 'CNPJ' : 'CPF' ?>"
                            class="form-control" id="documento" name="documento"
                            value="<?php echo htmlspecialchars($documento_anterior); ?>" required />
                    </div>
                    <div class="mb-3">
                        <label for="senha" class="form-label">Senha</label>
                        <input type="password" placeholder="Senha" class="form-control" id="senha" name="senha"
                            required />
                    </div>
                    <button type="submit" class="btn w-100 text-white">ENTRAR</button>
                </form>
                <a href="actions/recuperarSenha.php">Esqueci minha senha</a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>



</html>