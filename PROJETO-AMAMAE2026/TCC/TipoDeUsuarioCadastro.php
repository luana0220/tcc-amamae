<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Tipo de Usuário</title>
    <script src="js/preferencias.js"></script>
    <link rel="icon" type="image/x-icon" href="image/heart.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/base.css">
    <link rel="stylesheet" href="css/TipoDeUsuario.css">
</head>

<body>
    <div class="voltar">
        <a href="home.html" class="btn-home" title="Voltar para home">
            <img src="image/home.png" width="60" height="60" />
        </a>
    </div>

    <div class="container">
        <div class="container-titulo">
            <h2 class="titulo">Nos diga quem você é.</h2>
            <p>Escolha a opção que melhor combina!</p>
        </div>

        <div class="container-selecao">
            <div class="card" style="width: 18rem;">
                <div class="card-header">
                    <a href="actions/cadastro_mae.php?tipo=mae" class="btn btnTipoUser" title="Ir para o cadastro da mamãe">Sou uma Mamãe!</a>
                </div>
                <img src="image/download.jpg" class="card-img-top" alt="imagem mamãe">
            </div>
            <div class="card" style="width: 18rem;">
                <div class="card-header">
                    <a href="actions/cadastro_doador.php?tipo=doador" class="btn btnTipoUser" title="Ir para o cadastro do doador">Sou um Doador!</a>
                </div>
                <img src="image/OIP (13).jpg" class="card-img-top" alt="imagem doador">
            </div>
            <div class="card" style="width: 18rem;">
                <div class="card-header">
                    <a href="cadastro.php?tipo=ong" class="btn btnTipoUser" title="Ir para o cadastro da ONG">Sou uma ONG!</a>
                </div>
                <img src="image/nomes-para-ongs.jpg" class="card-img-top" alt="imagem ong">
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>