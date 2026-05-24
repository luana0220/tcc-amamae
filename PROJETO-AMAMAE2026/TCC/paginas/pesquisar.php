<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&icon_names=search" />
    <title>Área de pesquisa</title>
    <link rel="icon" type="../image/x-icon" href="../image/heart.png">
    <link rel="stylesheet" href="../css/pesquisar.css">
    <script src="../js/preferencias.js"></script>
</head>

<body>
    <div class="navbar">
        <a href="feed.php">
            <img src="../image/Logo.png" alt="Logo do site" class="Logo">
        </a>
    </div>
    <div class="barra-esquerda">
        <ul class="menu-lista">
            <li><strong>
                    <a href="../feed.php">
                        <img src="../image/homeWhite.png" style="color: white;" alt="Página Inicial" class="menu-icon">
                        Página Inicial
                    </a>
            </li></strong>
            <li><strong>
                    <a href="explorar.php">
                        <img src="../image/lupa.png" style="height: 30px; width: 30px;" alt="Explorar" class="menu-icon">
                        Explorar
                    </a>
            </li></strong>
            <li><strong>
                    <a href="notificacoes.php">
                        <img src="../image/notificacoes.png" alt="Notificações" class="menu-icon">
                        Notificações
                    </a>
            </li></strong>
            <li><strong>
                    <a href="mensagens.php">
                        <img src="../image/mensagens.png" alt="Mensagens" class="menu-icon">
                        Mensagens
                    </a>
            </li></strong>
        </ul>
    </div>

    <div class="conteudo">
            <div class="search">
                <label for="">
                    <span class="material-symbols-outlined">search</span>
                </label>
                <input type="text" id="searchInput" placeholder="Pesquisar...">
        </div>
    </div>


    <div id="searchresult"></div>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>


    <script>
        $(document).ready(function() {

            $("#searchInput").keyup(function() {
                var input = $(this).val();
                if (input != "") {
                    $.ajax({
                        url: "pesquisar_config.php",
                        method: "POST",
                        data: {
                            input: input
                        },
                        success: function(data) {
                            $("#searchresult").html(data).show();
                        }
                    });
                } else {
                    $("#searchresult").css("display", "none");
                }
            });

            /* $.ajax({
                url: "perfis_proximos.php",
                method: "GET",
                success: function (data) {
                    $("#PerfisProximos").html(data);
                }
            });
            //Parte do CSS
                /* <div class="lateral">
        <h3>Perfis próximos de você: </h3>
        <div id="PerfisProximos"></div>
    </div>
            */
        });
    </script>

</body>

</html>