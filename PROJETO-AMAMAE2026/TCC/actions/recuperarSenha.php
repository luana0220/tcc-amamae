<?php


if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$digitos = $_POST['codigo'] ?? [];

if (!empty($digitos)) {
    $codigoDigitado = implode('', $digitos);
    $codigoCorreto = $_SESSION['codigo_recuperacao'] ?? '';

    if ($codigoDigitado === $codigoCorreto) {
        header('Location: redefinirSenha.php');
        $_SESSION['codigo_verificado'] = true;
    } else {
         $_SESSION['codigo_verificado'] = false;
        echo "Código inválido!";
    }
}


?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../css/recuperacaoSenha.css">
    <title>Recuperação de senha</title>
</head>

<body>
    <div class="container mt-5" style="max-width: 600px;">
        <div class="card shadow-sm p-4">
            <h3>Insira o email vinculado a conta</h3>
            <form id="formulario" action="enviarEmail_senha.php" method="POST">
                <div class="mb-3">
                    <label for="nome" class="form-label">Email cadastrado: </label>
                    <input id="nome" type="email" name="email" placeholder="Ex: josesilva@gmail.com"
                        class="form-control" required>
                </div>
                <button type="submit" class="btn btn-success">Enviar código</button>
            </form>
            <br><br>
            <!-- <h3>Insira o código enviado</h3>
            <form id="formularioCod" method="POST">
                <div class="codigo-container">
                    <input type="text" maxlength="1" class="codigo-input" name="codigo[]" inputmode="numeric" required>
                    <input type="text" maxlength="1" class="codigo-input" name="codigo[]" inputmode="numeric" required>
                    <input type="text" maxlength="1" class="codigo-input" name="codigo[]" inputmode="numeric" required>
                    <input type="text" maxlength="1" class="codigo-input" name="codigo[]" inputmode="numeric" required>
                    <input type="text" maxlength="1" class="codigo-input" name="codigo[]" inputmode="numeric" required>
                    <input type="text" maxlength="1" class="codigo-input" name="codigo[]" inputmode="numeric" required>
                </div>
                <button type="submit" class="btn btn-primary mt-3">Verificar código</button>
            </form> -->
        </div>
    </div>
</body>

</html>